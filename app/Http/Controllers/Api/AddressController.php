<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AddressServiceInterface;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function __construct(
        protected AddressServiceInterface $addressService
    ) {}

    /**
     * Get all addresses belonging to the authenticated user.
     */
    public function index(Request $request)
    {
        $addresses = $this->addressService->getAllAddresses(
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Addresses retrieved successfully.',
            'data' => $addresses,
        ]);
    }

    /**
     * Create a new address.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:255'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'country' => ['sometimes', 'required', 'string', 'max:255'],
            'is_default' => ['sometimes', 'boolean'],
        ]);

        $validated['country'] ??= 'Cambodia';

        $address = $this->addressService->createAddress(
            $request->user(),
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Address created successfully.',
            'data' => $address,
        ], 201);
    }

    /**
     * Get one address belonging to the authenticated user.
     */
    public function show(Request $request, int $id)
    {
        $address = $this->addressService->getAddress(
            $request->user(),
            $id
        );

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Address retrieved successfully.',
            'data' => $address,
        ]);
    }

    /**
     * Update an address.
     */
    public function update(Request $request, int $id)
    {
        $address = $this->addressService->getAddress(
            $request->user(),
            $id
        );

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found.',
            ], 404);
        }

        $validated = $request->validate([
            'label' => ['sometimes', 'nullable', 'string', 'max:255'],
            'recipient_name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:30'],
            'address_line_1' => ['sometimes', 'required', 'string', 'max:255'],
            'address_line_2' => ['sometimes', 'nullable', 'string', 'max:255'],
            'city' => ['sometimes', 'required', 'string', 'max:255'],
            'province' => ['sometimes', 'nullable', 'string', 'max:255'],
            'postal_code' => ['sometimes', 'nullable', 'string', 'max:30'],
            'country' => ['sometimes', 'required', 'string', 'max:255'],
            'is_default' => ['sometimes', 'boolean'],
        ]);

        $address = $this->addressService->updateAddress(
            $address,
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully.',
            'data' => $address,
        ]);
    }

    /**
     * Delete an address.
     */
    public function destroy(Request $request, int $id)
    {
        $address = $this->addressService->getAddress(
            $request->user(),
            $id
        );

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found.',
            ], 404);
        }

        $this->addressService->deleteAddress($address);

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully.',
        ]);
    }

    /**
     * Set an address as the default address.
     */
    public function setDefault(Request $request, int $id)
    {
        $address = $this->addressService->getAddress(
            $request->user(),
            $id
        );

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found.',
            ], 404);
        }

        $address = $this->addressService->setDefaultAddress($address);

        return response()->json([
            'success' => true,
            'message' => 'Default address updated successfully.',
            'data' => $address,
        ]);
    }
}
