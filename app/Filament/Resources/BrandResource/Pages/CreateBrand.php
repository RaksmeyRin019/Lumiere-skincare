<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\Filament\Resources\BrandResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Alignment;
use Override;

class CreateBrand extends CreateRecord
{
    protected static string $resource = BrandResource::class;

    #[Override]
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['is_active'] = $data['is_active'] ?? true;
        $data['country'] = $data['country'] ?: null;
        $data['description'] = $data['description'] ?: null;
        $data['logo'] = $data['logo'] ?? null;

        return $data;
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('Brand created successfully')
            ->body("{$this->record->name} has been added.")
            ->success()
            ->send();
    }

    #[Override]
    protected function getRedirectUrl(): string
    {
        return BrandResource::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCancelFormAction(),
            $this->getSubmitFormAction(),
        ];
    }

    public function getFormActionsAlignment(): string|Alignment
    {
        return Alignment::End;
    }
}
