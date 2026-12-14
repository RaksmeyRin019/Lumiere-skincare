<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['ingredient_items'] = $this->record
            ->ingredients()
            ->get()
            ->map(fn ($ingredient) => [
                'ingredient_id' => $ingredient->id,
                'concentration' => $ingredient->pivot->concentration,
            ])
            ->toArray();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->ingredientItems = $data['ingredient_items'] ?? [];

        unset($data['ingredient_items']);

        return $data;
    }

    protected function afterSave(): void
    {
        Notification::make()
            ->title('Product updated successfully!')
            ->body("{$this->record->name} has been updated.")
            ->success()
            ->send();
    }

    protected function formatIngredientItems(array $items): array
    {
        $ingredients = [];

        foreach ($items as $item) {
            if (empty($item['ingredient_id'])) {
                continue;
            }

            $id = $item['ingredient_id'];

            if (isset($ingredients[$id])) {
                continue;
            }

            $ingredients[$id] = [
                'concentration' => $item['concentration'] ?? null,
            ];
        }

        return $ingredients;
    }

    protected function getRedirectUrl(): string
    {
        return ProductResource::getUrl('index');
    }
}
