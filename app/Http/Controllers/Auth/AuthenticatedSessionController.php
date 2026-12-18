<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Cart;
use App\Services\GuestCartMerger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request,GuestCartMerger $cartMerger): RedirectResponse 
    {

        $guestSessionId = $request->session()->getId();

        $request->authenticate();

        $request->session()->regenerate();

        $cartMerger->merge($guestSessionId, (int) auth()->id());

        // Check admin permission.
        if (auth()->user()->can('access_admin_panel')) {
            return redirect()->intended('/admin');
        }

        // Customer goes to storefront.
        return redirect()->intended(
            route('storefront.account', absolute: false)
        );
    }

    /**
     * Merge guest cart items into the customer's active cart.
     */
    private function mergeGuestCart(string $guestSessionId): void
    {
        DB::transaction(function () use ($guestSessionId) {

            // Find the guest's active cart using the old session ID.
            $guestCart = Cart::query()
                ->whereNull('user_id')
                ->where('session_id', $guestSessionId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->latest()
                ->first();

            if (! $guestCart) {
                return;
            }

            // Find or create the authenticated customer's active cart.
            $customerCart = Cart::query()
                ->where('user_id', auth()->id())
                ->where('status', 'active')
                ->lockForUpdate()
                ->latest()
                ->first();

            if (! $customerCart) {
                $customerCart = Cart::create([
                    'user_id' => auth()->id(),
                    'session_id' => null,
                    'status' => 'active',
                ]);
            }

            // Load guest cart products.
            $guestItems = $guestCart->items()
                ->with('product')
                ->get();

            foreach ($guestItems as $guestItem) {
                $product = $guestItem->product;

                // Skip unavailable products.
                if (
                    ! $product ||
                    ! $product->is_active ||
                    $product->stock < 1
                ) {
                    continue;
                }

                // Check whether the customer already has this product.
                $customerItem = $customerCart->items()
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                $existingQuantity = $customerItem
                    ? (int) $customerItem->quantity
                    : 0;

                // Combine quantities without exceeding available stock.
                $mergedQuantity = min(
                    (int) $product->stock,
                    $existingQuantity + (int) $guestItem->quantity
                );

                if ($customerItem) {
                    $customerItem->update([
                        'quantity' => $mergedQuantity,
                    ]);
                } else {
                    $customerCart->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $mergedQuantity,
                        'unit_price' => $product->discount_price
                            ?? $product->price,
                    ]);
                }
            }

            // Mark the guest cart as completed after merging.
            $guestCart->update([
                'status' => 'completed',
            ]);
        });
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
