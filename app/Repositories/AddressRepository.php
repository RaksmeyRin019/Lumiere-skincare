<?php

namespace App\Repositories;

use App\Interfaces\AddressRepositoryInterface;
use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AddressRepository implements AddressRepositoryInterface
{
    public function getAllForUser(User $user): Collection
    {
        return Address::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->latest()
            ->get();
    }

    public function findForUser(User $user, int $addressId): ?Address
    {
        return Address::where('user_id', $user->id)
            ->whereKey($addressId)
            ->first();
    }

    public function createForUser(User $user, array $data): Address
    {
        return DB::transaction(function () use ($user, $data) {

            if ($data['is_default'] ?? false) {
                Address::where('user_id', $user->id)
                    ->update(['is_default' => false]);
            }

            return Address::create([
                ...$data,
                'user_id' => $user->id,
            ]);
        });
    }

    public function update(Address $address, array $data): Address
    {
        return DB::transaction(function () use ($address, $data) {

            if ($data['is_default'] ?? false) {
                Address::where('user_id', $address->user_id)
                    ->whereKeyNot($address->id)
                    ->update(['is_default' => false]);
            }

            $address->update($data);

            return $address->refresh();
        });
    }

    public function delete(Address $address): void
    {
        DB::transaction(function () use ($address) {
            $wasDefault = $address->is_default;
            $userId = $address->user_id;

            $address->delete();

            if ($wasDefault) {
                $nextAddress = Address::where('user_id', $userId)
                    ->oldest()
                    ->first();

                $nextAddress?->update(['is_default' => true]);
            }
        });
    }

    public function setDefault(Address $address): Address
    {
        return DB::transaction(function () use ($address) {

            Address::where('user_id', $address->user_id)
                ->update(['is_default' => false]);

            $address->update(['is_default' => true]);

            return $address->refresh();
        });
    }
}
