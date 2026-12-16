<?php

namespace App\Services;

use App\Interfaces\AddressRepositoryInterface;
use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Collection;

class AddressService implements AddressServiceInterface
{
    public function __construct(
        protected AddressRepositoryInterface $addressRepository
    ) {}

    public function getAllAddresses(User $user): Collection
    {
        return $this->addressRepository->getAllForUser($user);
    }

    public function getAddress(User $user, int $addressId): ?Address
    {
        return $this->addressRepository->findForUser($user, $addressId);
    }

    public function createAddress(User $user, array $data): Address
    {
        return $this->addressRepository->createForUser($user, $data);
    }

    public function updateAddress(Address $address, array $data): Address
    {
        return $this->addressRepository->update($address, $data);
    }

    public function deleteAddress(Address $address): void
    {
        $this->addressRepository->delete($address);
    }

    public function setDefaultAddress(Address $address): Address
    {
        return $this->addressRepository->setDefault($address);
    }
}
