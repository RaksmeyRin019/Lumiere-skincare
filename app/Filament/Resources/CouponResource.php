<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Filament\Resources\CouponResource\RelationManagers;
use App\Filament\Resources\CouponResource\RelationManagers\UsagesRelationManager;
use App\Models\Coupon;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\RestoreAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Sales Management';

    protected static ?string $navigationLabel = 'Coupons';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        Section::make('Coupon Information')
                            ->schema([
                                TextInput::make('code')
                                    ->required()
                                    ->label('Coupon Code')
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->dehydrateStateUsing(fn ($state) => strtoupper(trim($state)))
                                    ->placeholder('e.g. LUMIERE20'),

                                Select::make('type')
                                    ->required()
                                    ->label('Discount Type')
                                    ->options([
                                        'percentage' => 'Percentage (%)',
                                        'fixed' => 'Fixed Amount ($)'
                                    ])
                                    ->live(),

                                TextInput::make('value')
                                    ->required()
                                    ->label('Discount Value')
                                    ->numeric()
                                    ->minValue(0.01)
                                    ->maxValue(fn (Get $get) => $get('type') === 'percentage' ? 100 : 999999999)
                                    ->step(0.01)
                                    ->helperText('For percentage, enter 20 for 20%. For fixed, enter an amount.'),

                                Toggle::make('is_active')
                                    ->default(true)
                                    ->label('Active'),
                            ])->columns(2),
                        
                        Section::make('Discount Conditions')
                            ->schema([
                                TextInput::make('minimum_order_amount')
                                    ->required()
                                    ->label('Minimum Order Amount ($)')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->step(0.01),

                                TextInput::make('maximum_discount')
                                    ->label('Maximum Discount ($)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->visible(fn (Get $get) => $get('type') === 'percentage')
                                    ->helperText('Optional. Limits the maxmum discount for percentage coupons.'),
                            ])->columns(2),

                        Section::make('Usage Limits')
                            ->schema([
                                TextInput::make('usage_limit')
                                    ->label('Total Usage Limit')
                                    ->integer()
                                    ->minValue(1)
                                    ->helperText('Leave empty for unlimited total usage.')
                                    ->numeric(),

                                TextInput::make('usage_per_user')
                                    ->numeric()
                                    ->label('Usage Per Customer')
                                    ->integer()
                                    ->minValue(1)
                                    ->helperText('Leave empty for unlimited usage per customer.'),

                                TextInput::make('used_count')
                                    ->label('Times Used')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->default(0)
                                    ->helperText('Managed automatically when coupon usage is recorded.'),
                            ])->columns(3),

                        Section::make('Validity Period')
                            ->schema([
                                DateTimePicker::make('starts_at')
                                    ->label('Start Date'),

                                DateTimePicker::make('expires_at')
                                    ->label('Expiration Date')
                                    ->after('start_at'),
                            ])->columns(2)
                        ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Coupon Code')
                    ->sortable()
                    ->copyable()
                    ->searchable(),
                TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->color(fn ($state) => $state === 'percentage' ? 'info' : 'success'),
                TextColumn::make('value')
                    ->label('Discount')
                    ->formatStateUsing(fn ($state, Coupon $record) => $record->type === 'percentage' ? number_format($state, 2) . '%' : '$' . number_format($state, 2)),
                TextColumn::make('minimum_order_amount')
                    ->label('Minimum Order')
                    ->money('USD'),
                TextColumn::make('maximum_discount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('usage_limit')
                    ->label('Usage Limit')
                    ->formatStateUsing(fn ($state) => $state ?? 'Unlimited'),
                TextColumn::make('expires_at')
                    ->label('Expires')
                    ->placeholder('No expiration')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'percentage' => 'Percentage',
                        'fixed' => 'Fixed Amount'
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),

                TrashedFilter::make()
            ])
            ->actions([
                EditAction::make()
                    ->visible(fn (Coupon $record) => ! $record->trashed()),

                DeleteAction::make()
                    ->visible(fn (Coupon $record) => ! $record->trashed()),

                RestoreAction::make()
                    ->visible(fn (Coupon $record) =>
                        $record->trashed()
                    ),

                ForceDeleteAction::make()
                    ->visible(fn (Coupon $record) =>
                        $record->trashed()
                    ),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            UsagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes();
    }
}
