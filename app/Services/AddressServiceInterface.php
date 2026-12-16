<?php

namespace App\Services;

use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Collection;

interface AddressServiceInterface
{
    public function getAllAddresses(User $user): Collection;

    public function getAddress(User $user, int $addressId): ?Address;

    public function createAddress(User $user, array $data): Address;

    public function updateAddress(Address $address, array $data): Address;

    public function deleteAddress(Address $address): void;

    public function setDefaultAddress(Address $address): Address;
}
