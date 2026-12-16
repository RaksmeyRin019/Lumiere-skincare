<?php

namespace App\Interfaces;

use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Collection;

interface AddressRepositoryInterface
{
    public function getAllForUser(User $user): Collection;

    public function findForUser(User $user, int $addressId): ?Address;

    public function createForUser(User $user, array $data): Address;

    public function update(Address $address, array $data): Address;

    public function delete(Address $address): void;

    public function setDefault(Address $address): Address;
}
