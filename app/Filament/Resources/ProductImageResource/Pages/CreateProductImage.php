<?php

namespace App\Filament\Resources\ProductImageResource\Pages;

use App\Filament\Resources\ProductImageResource;
use App\Models\ProductImage;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProductImage extends CreateRecord
{
    protected static string $resource = ProductImageResource::class;

    protected function afterCreate(): void
    {
        $image = $this->record;

        if ($image->is_primary) {
            ProductImage::query()
                ->where('product_id', $image->product_id)
                ->where('id', '!=', $image->id)
                ->update(['is_primary' => false]);
        } elseif (! ProductImage::query()
            ->where('product_id', $image->product_id)
            ->where('is_primary', true)
            ->exists()) {
            $image->update(['is_primary' => true]);
        }
    }
}
