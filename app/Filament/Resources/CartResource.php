<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CartResource\Pages;
use App\Filament\Resources\CartResource\RelationManagers;
use App\Filament\Resources\CartResource\RelationManagers\ItemsRelationManager;
use App\Models\Cart;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Forms\Components\Section;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Hamcrest\Core\Set;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CartResource extends Resource
{
    protected static ?string $model = Cart::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'E-commerce Management';

    protected static ?string $navigationLabel = 'Cart Management';

    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Cart Information')
                    ->schema([
                        Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        TextInput::make('session_id')
                            ->label('Session ID')
                            ->maxLength(255)
                            ->nullable(),

                        Select::make('status')
                            ->label('Cart Status')
                            ->options([
                                'active' => 'Active',
                                'abandoned' => 'Abandoned',
                                'converted' => 'Converted',
                            ])
                            ->default('active')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make()
                    ->schema([
                        InfolistSection::make('Cart Information')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('id')
                                    ->label('Cart ID'),

                                TextEntry::make('status')
                                    ->badge(),

                                TextEntry::make('user.name')
                                    ->label('Customer Name')
                                    ->placeholder('Guest Customer'),

                                TextEntry::make('user.email')
                                    ->label('Customer Email')
                                    ->placeholder('No customer account'),

                                TextEntry::make('session_id')
                                    ->label('Session ID')
                                    ->placeholder('N/A')
                                    ->columnSpanFull(),

                                TextEntry::make('items_count')
                                    ->label('Total Items'),
                            ]),

                        InfolistSection::make('Cart Summary')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('cart_total')
                                    ->label('Cart Total')
                                    ->state(
                                        fn (Cart $record): string => '$' . number_format(
                                            $record->items->sum(
                                                fn ($item) => (float) $item->unit_price * $item->quantity
                                            ),
                                            2
                                        )
                                    ),

                                TextEntry::make('created_at')
                                    ->label('Created At')
                                    ->dateTime(),
                            ]),

                        InfolistSection::make('Cart Products')
                            ->schema([
                                RepeatableEntry::make('items')
                                    ->label('')
                                    ->schema([
                                        TextEntry::make('product.name')
                                            ->label('Product')
                                            ->placeholder('Product unavailable'),

                                        TextEntry::make('quantity')
                                            ->label('Quantity'),

                                        TextEntry::make('unit_price')
                                            ->label('Unit Price')
                                            ->money('USD'),

                                        TextEntry::make('subtotal')
                                            ->label('Subtotal')
                                            ->state(
                                                fn ($record): string => '$' . number_format(
                                                    (float) $record->unit_price * $record->quantity,
                                                    2
                                                )
                                            ),
                                    ])
                                    ->columns(4),
                            ])
                
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Cart ID')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable()
                    ->placeholder('Guest Customer'),

                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->placeholder('N/A'),

                TextColumn::make('session_id')
                    ->label('Session ID')
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('items_count')
                    ->label('Items')
                    ->sortable(),

                TextColumn::make('cart_total')
                    ->label('Cart Total')
                    ->state(
                        fn (Cart $record): float => (float) $record->items->sum(
                            fn ($item) => (float) $item->unit_price * $item->quantity
                        )
                    )
                    ->money('USD'),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(
                        fn () => Cart::query()
                            ->whereNotNull('status')
                            ->distinct()
                            ->pluck('status', 'status')
                            ->toArray()
                    ),
            ])
            ->actions([
                EditAction::make(),
                ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCarts::route('/'),
            'create' => Pages\CreateCart::route('/create'),
            'edit' => Pages\EditCart::route('/{record}/edit'),
            'view' => Pages\ViewCart::route('/{record}')
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'user',
                'items.product',
            ])
            ->withCount('items');
    }
}
