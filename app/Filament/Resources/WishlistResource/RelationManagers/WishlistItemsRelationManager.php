<?php

namespace App\Filament\Resources\WishlistResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WishlistItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Saved Products';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\TextInput::make('product_id')
                //     ->required()
                //     ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // ->recordTitleAttribute('product_id')
            ->modifyQueryUsing(
                fn (Builder $query) => $query->with('product')
            )
            ->columns([
                ImageColumn::make('product.thumbnail')
                    ->label('Product Image')
                    ->disk('public')
                    ->square(),

                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->placeholder('Product unavailable'),

                TextColumn::make('product.brand.name')
                    ->label('Brand')
                    ->placeholder('No brand'),

                TextColumn::make('product.price')
                    ->label('Regular Price')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('product.discount_price')
                    ->label('Discount Price')
                    ->money('USD')
                    ->placeholder('No discount'),

                TextColumn::make('product.stock')
                    ->label('Stock')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Added Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
