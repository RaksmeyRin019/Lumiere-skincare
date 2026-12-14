<?php

namespace App\Filament\Resources\BannerResource\Pages;

use App\Filament\Resources\BannerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditBanner extends EditRecord
{
    protected static string $resource = BannerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (
            ! empty($data['starts_at']) &&
            ! empty($data['ends_at']) &&
            strtotime($data['ends_at']) < strtotime($data['starts_at'])
        ) {
            throw ValidationException::withMessages([
                'data.ends_at' => 'End date must be after the start date.',
            ]);
        }

        $data['title'] = isset($data['title'])
            ? trim($data['title'])
            : null;

        $data['button_text'] = isset($data['button_text'])
            ? trim($data['button_text'])
            : null;

        $data['button_url'] = isset($data['button_url'])
            ? trim($data['button_url'])
            : null;

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Banner updated successfully';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
