<?php

namespace App\Filament\Resources\BannerResource\Pages;

use App\Filament\Resources\BannerResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateBanner extends CreateRecord
{
    protected static string $resource = BannerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['title'] = isset($data['title'])
            ? trim($data['title'])
            : null;

        $data['button_text'] = isset($data['button_text'])
            ? trim($data['button_text'])
            : null;

        $data['button_url'] = isset($data['button_url'])
            ? trim($data['button_url'])
            : null;

        if (
            ! empty($data['starts_at']) &&
            ! empty($data['ends_at']) &&
            strtotime($data['ends_at']) < strtotime($data['starts_at'])
        ) {
            throw ValidationException::withMessages([
                'data.ends_at' => 'End date must be after the start date.',
            ]);
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['placement'] = $data['placement'] ?? 'homepage';
        $data['is_active'] = $data['is_active'] ?? true;

        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Banner created successfully';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
