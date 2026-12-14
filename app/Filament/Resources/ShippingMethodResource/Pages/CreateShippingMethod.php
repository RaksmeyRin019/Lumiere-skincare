<?php

namespace App\Filament\Resources\ShippingMethodResource\Pages;

use App\Filament\Resources\ShippingMethodResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateShippingMethod extends CreateRecord
{
    protected static string $resource = ShippingMethodResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['name'] = trim($data['name']);

        if ((float) $data['price'] < 0) {
            throw ValidationException::withMessages([
                'data.price' => 'Shipping price cannot be negative.',
            ]);
        }

        if ((int) $data['estimated_days'] < 1) {
            throw ValidationException::withMessages([
                'data.estimated_days' => 'Estimated delivery must be at least 1 day.',
            ]);
        }

        $data['is_active'] = $data['is_active'] ?? true;

        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Shipping method created successfully';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
