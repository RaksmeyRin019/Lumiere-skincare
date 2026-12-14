<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Alignment;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {

        $this->ingredientItems = $data['ingredient_items'] ?? [];

        unset($data['ingredient_items']);

        $data['is_active'] = $data['is_active'] ?? true;
        $data['is_featured'] = $data['is_featured'] ?? false;
        $data['stock'] = $data['stock'] ?? 0;
        $data['view_count'] = 0;

        return $data;
    }

    protected function afterCreate(): void
    {

        $this->record->ingredients()->sync(
                $this->formatIngredientItems($this->ingredientItems)
            );

        Notification::make()
            ->title('Product created successfully!')
            ->body("{$this->record->name} has been added.")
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
