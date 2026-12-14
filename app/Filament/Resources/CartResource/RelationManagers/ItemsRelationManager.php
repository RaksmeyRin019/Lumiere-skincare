<?php

namespace App\Filament\Resources\CartResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Cart Products';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('cart_id')
            ->columns([
                ImageColumn::make('product.thumbnail')
                    ->label('Image')
                    ->disk('public')
                    ->square(),

                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->placeholder('Product unavailable'),

                TextColumn::make('quantity')
                    ->label('Quantity')
                    ->numeric(),

                TextColumn::make('unit_price')
                    ->label('Unit Price')
                    ->money('USD'),

                TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->state(
                        fn ($record): float =>
                            (float) $record->unit_price * $record->quantity
                    )
                    ->money('USD'),

                TextColumn::make('product.stock')
                    ->label('Current Stock')
                    ->numeric()
                    ->placeholder('N/A'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
