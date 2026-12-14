<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\Filament\Resources\BrandResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Override;

class EditBrand extends EditRecord
{
    protected static string $resource = BrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        Notification::make()
            ->title('Brand update successfully')
            ->body("{$this->record->name} has been update.")
            ->success()
            ->send();
    }

    #[Override]
    protected function getRedirectUrl(): ?string
    {
        return BrandResource::getUrl('index');
    }
}
