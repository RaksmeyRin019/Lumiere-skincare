<?php

namespace App\Filament\Resources\SkinTypeResource\Pages;

use App\Filament\Resources\SkinTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSkinType extends CreateRecord
{
    protected static string $resource = SkinTypeResource::class;

    protected function getRedirectUrl(): string
    {
        return SkinTypeResource::getUrl('index');
    }
}
