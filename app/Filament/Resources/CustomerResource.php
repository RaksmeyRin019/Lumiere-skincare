<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Filament\Resources\CustomerResource\RelationManagers\AddressesRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\CouponUsagesRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\OrdersRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\ReviewsRelationManager;
use App\Models\Customer;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Sales Management';

    protected static ?string $navigationLabel = 'Customers';

    protected static ?string $modelLabel = 'Customer';

    protected static ?string $pluralModelLabel = 'Customers';

    protected static ?int $navigationSort = 8;

    public static function getEloquentQuery(): Builder
    {
        $excludedAdminIds = config(
            'customer-management.excluded_admin_ids',
            []
        );

        return parent::getEloquentQuery()
            ->whereHas('orders')
            ->when(
                ! empty($excludedAdminIds),
                fn (Builder $query) => $query->whereNotIn(
                    'id',
                    $excludedAdminIds
                )
            )
            ->withCount('orders')
            ->withSum('orders', 'total');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            InfolistSection::make('Customer Information')
                ->schema([
                    TextEntry::make('name')
                        ->label('Customer Name'),

                    TextEntry::make('email')
                        ->label('Email Address'),

                    TextEntry::make('email_verified_at')
                        ->label('Email Verified')
                        ->dateTime()
                        ->placeholder('Not verified'),

                    TextEntry::make('created_at')
                        ->label('Registered Date')
                        ->dateTime(),
                ])
                ->columns(2),

            InfolistSection::make('Order Summary')
                ->schema([
                    TextEntry::make('orders_count')
                        ->label('Total Orders')
                        ->numeric(),

                    TextEntry::make('orders_sum_total')
                        ->label('Total Order Value')
                        ->money('USD')
                        ->placeholder('$0.00'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('orders_count')
                    ->label('Total Orders')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('orders_sum_total')
                    ->label('Total Order Value')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Registered Date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            OrdersRelationManager::class,
            CouponUsagesRelationManager::class,
            AddressesRelationManager::class,
            ReviewsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'View' => Pages\ViewCustomer::route('/{record}')
            // 'create' => Pages\CreateCustomer::route('/create'),
            // 'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
