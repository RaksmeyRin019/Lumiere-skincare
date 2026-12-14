<?php

namespace App\Filament\Resources\WebsiteSettingResource\Pages;

use App\Filament\Resources\WebsiteSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateWebsiteSetting extends CreateRecord
{
    protected static string $resource = WebsiteSettingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['key'] = strtolower(trim($data['key']));
        $data['group'] = strtolower(trim($data['group']));

        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Website setting created successfully';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
