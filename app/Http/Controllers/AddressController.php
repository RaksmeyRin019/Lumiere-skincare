<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(): View
    {
        $addresses = Address::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('storefront.addresses.index', compact('addresses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $isDefault = (bool) ($validated['is_default'] ?? false);

            if ($isDefault) {
                Address::where('user_id', auth()->id())
                    ->update(['is_default' => false]);
            }

            Address::create([
                ...$validated,
                'user_id' => auth()->id(),
                'is_default' => $isDefault,
            ]);
        });

        return back()->with('success', 'Address added successfully.');
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        abort_unless(
            (int) $address->user_id === (int) auth()->id(),
            404
        );

        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $address) {
            $isDefault = (bool) ($validated['is_default'] ?? false);

            if ($isDefault) {
                Address::where('user_id', auth()->id())
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update([
                ...$validated,
                'is_default' => $isDefault,
            ]);
        });

        return back()->with('success', 'Address updated successfully.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        abort_unless(
            (int) $address->user_id === (int) auth()->id(),
            404
        );

        $address->delete();

        return back()->with('success', 'Address deleted successfully.');
    }

    public function setDefault(Address $address): RedirectResponse
    {
        abort_unless(
            (int) $address->user_id === (int) auth()->id(),
            404
        );

        DB::transaction(function () use ($address) {
            Address::where('user_id', auth()->id())
                ->update(['is_default' => false]);

            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Default address updated.');
    }
}
