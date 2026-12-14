<?php

namespace App\Filament\Resources\CouponResource\Pages;

use App\Filament\Resources\CouponResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateCoupon extends CreateRecord
{
    protected static string $resource = CouponResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['code'] = strtoupper(trim($data['code']));

        if (! in_array($data['type'], ['fixed', 'percentage'], true)) {
            throw ValidationException::withMessages([
                'data.type' => 'Invalid coupon discount type.',
            ]);
        }
        if (
            $data['type'] === 'percentage'
            && (float) $data['value'] > 100
        ) {
            throw ValidationException::withMessages([
                'data.value' => 'Percentage discount cannot exceed 100%.',
            ]);
        }

        if ($data['type'] === 'fixed') {
            $data['maximum_discount'] = null;
        }

        $data['used_count'] = 0;

        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Coupon created successfully';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
