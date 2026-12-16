<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\Pages\OrderApproval;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Filament\Resources\OrderResource\RelationManagers\PaymentsRelationManager;
use App\Models\Order;
use App\Models\Product;
use Filament\Tables\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section as FormSection;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Sales Management';

    protected static ?string $navigationLabel = 'Orders';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

            FormSection::make()
                ->schema([
                    // 1. Order Information
                    FormSection::make('Order Information')
                        ->schema([
                            Select::make('user_id')
                                ->relationship('user', 'name')
                                ->searchable()
                                ->preload(),

                            Select::make('address_id')
                                ->relationship('address', 'recipient_name')
                                ->searchable()
                                ->preload(),

                            TextInput::make('order_number')
                                ->required()
                                ->maxLength(191),

                            DateTimePicker::make('placed_at'),
                        ])
                        ->columns(2),

                    // 2. Customer Information
                    FormSection::make('Customer Information')
                        ->schema([
                            TextInput::make('customer_name')
                                ->required()
                                ->maxLength(191),

                            TextInput::make('customer_email')
                                ->email()
                                ->maxLength(191),

                            TextInput::make('customer_phone')
                                ->tel()
                                ->required()
                                ->maxLength(30),

                            Textarea::make('customer_note')
                                ->rows(3)
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

                    // 3. Shipping Information
                    FormSection::make('Shipping Information')
                        ->schema([
                            Textarea::make('shipping_address')
                                ->required()
                                ->rows(3)
                                ->columnSpanFull(),

                            TextInput::make('shipping_city')
                                ->maxLength(191),

                            TextInput::make('shipping_province')
                                ->maxLength(191),

                            TextInput::make('shipping_postal_code')
                                ->maxLength(30),

                            TextInput::make('shipping_country')
                                ->required()
                                ->maxLength(191)
                                ->default('Cambodia'),
                        ])
                        ->columns(2),

                    // 4. Order Amount
                    FormSection::make('Order Amount')
                        ->schema([
                            TextInput::make('subtotal')
                                ->required()
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01),

                            TextInput::make('discount_total')
                                ->required()
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01)
                                ->default(0.00),

                            TextInput::make('shipping_fee')
                                ->required()
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01)
                                ->default(0.00),

                            TextInput::make('tax_total')
                                ->required()
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01)
                                ->default(0.00),

                            TextInput::make('total')
                                ->required()
                                ->numeric()
                                ->minValue(0)
                                ->step(0.01),

                            TextInput::make('currency')
                                ->required()
                                ->maxLength(3)
                                ->default('USD'),
                        ])
                        ->columns(3),

                    // 5. Order & Payment Status
                    FormSection::make('Order & Payment Status')
                        ->schema([
                            Select::make('status')
                                ->required()
                                ->label('Order Status')
                                ->options([
                                    'pending' => 'Pending',
                                    'processing' => 'Processing',
                                    'shipped' => 'Shipped',
                                    'delivered' => 'Delivered',
                                    'cancelled' => 'Cancelled',
                                ])
                                ->default('pending')
                                ->live()
                                ->afterStateUpdated(function (Set $set, ?string $state) {
                                    if ($state === 'delivered') {
                                        $set('delivered_at', now());
                                    }
                                }),

                            Select::make('payment_status')
                                ->required()
                                ->label('Payment Status')
                                ->options([
                                    'unpaid' => 'Unpaid',
                                    'pending' => 'Pending',
                                    'paid' => 'Paid',
                                    'failed' => 'Failed',
                                    'refunded' => 'Refunded',
                                ])
                                ->default('unpaid'),

                            TextInput::make('payment_method')
                                ->maxLength(191),

                            DateTimePicker::make('delivered_at')
                                ->label('Delivered At')
                                ->seconds(false)
                                ->visible(fn (Get $get) => $get('status') === 'delivered'),
                        ])
                        ->columns(2),
                ])

        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            InfolistSection::make()
                ->schema([
                    InfolistSection::make('Order Information')
                        ->schema([
                            TextEntry::make('order_number')
                                ->label('Order Number'),

                            TextEntry::make('customer_name')
                                ->label('Customer Name'),

                            TextEntry::make('customer_email')
                                ->label('Email')
                                ->placeholder('Not provided'),

                            TextEntry::make('customer_phone')
                                ->label('Phone'),

                            TextEntry::make('subtotal')
                                ->label('Subtotal')
                                ->money('USD'),

                            TextEntry::make('discount_total')
                                ->label('Discount')
                                ->money('USD'),

                            TextEntry::make('shipping_fee')
                                ->label('Shipping Fee')
                                ->money('USD'),

                            TextEntry::make('tax_total')
                                ->label('Tax')
                                ->money('USD'),
                        ])
                        ->columns(2),

                    InfolistSection::make('Shipping Information')
                        ->schema([
                            TextEntry::make('shipping_address')
                                ->label('Address'),

                            TextEntry::make('shipping_city')
                                ->label('City'),

                            TextEntry::make('shipping_province')
                                ->label('Province'),

                            TextEntry::make('shipping_postal_code')
                                ->label('Postal Code'),

                            TextEntry::make('shipping_country')
                                ->label('Country'),
                        ])
                        ->columns(2),

                    InfolistSection::make('Purchased Products')
                        ->schema([
                            RepeatableEntry::make('items')
                                ->hiddenLabel()
                                ->schema([
                                    TextEntry::make('product_name')
                                        ->label('Product'),

                                    TextEntry::make('product_sku')
                                        ->label('SKU')
                                        ->placeholder('N/A'),

                                    TextEntry::make('quantity')
                                        ->label('Quantity'),

                                    TextEntry::make('unit_price')
                                        ->label('Unit Price')
                                        ->money('USD'),

                                    TextEntry::make('line_total')
                                        ->label('Line Total')
                                        ->money('USD'),
                                ])
                                ->columns(5),
                        ]),

                    InfolistSection::make('Payment History')
                        ->schema([
                            RepeatableEntry::make('payments')
                                ->hiddenLabel()
                                ->schema([
                                    TextEntry::make('payment_reference')
                                        ->label('Payment Reference')
                                        ->placeholder('N/A'),

                                    TextEntry::make('provider')
                                        ->label('Provider')
                                        ->placeholder('N/A'),

                                    TextEntry::make('method')
                                        ->label('Method'),

                                    TextEntry::make('amount')
                                        ->label('Amount')
                                        ->money('USD'),

                                    TextEntry::make('status')
                                        ->badge()
                                        ->color(fn (string $state): string => match ($state) {
                                            'pending' => 'warning',
                                            'processing' => 'info',
                                            'shipped' => 'info',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger',
                                            default => 'gray',
                                        }),

                                    TextEntry::make('payment_status')
                                        ->label('Payment Status')
                                        ->badge()
                                        ->color(fn (string $state): string => match ($state) {
                                            'paid' => 'success',
                                            'pending' => 'warning',
                                            'unpaid' => 'gray',
                                            'failed' => 'danger',
                                            'refunded' => 'info',
                                            default => 'gray',
                                        }),

                                    TextEntry::make('transaction_id')
                                        ->label('Transaction ID')
                                        ->placeholder('N/A'),

                                    TextEntry::make('paid_at')
                                        ->label('Paid At')
                                        ->dateTime()
                                        ->placeholder('Not paid'),
                                ])
                                ->columns(3),
                                ]),
                        ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('address.id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('order_number')
                    ->label('Order Number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->searchable()
                    ->label('Customer')
                    ->sortable(),
                TextColumn::make('customer_email')
                    ->searchable()
                    ->label('Email')
                    ->toggleable(),
                TextColumn::make('customer_phone')
                    ->searchable()
                    ->label('Phone'),
                TextColumn::make('shipping_city')
                    ->searchable(),
                TextColumn::make('shipping_province')
                    ->searchable(),
                TextColumn::make('shipping_postal_code')
                    ->searchable(),
                TextColumn::make('shipping_country')
                    ->searchable(),
                TextColumn::make('subtotal')
                    ->numeric()
                    ->label('Subtotal')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('discount_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('shipping_fee')
                    ->numeric()
                    ->label('Shipping')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('tax_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('currency')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('payment_status')
                    ->searchable(),
                TextColumn::make('payment_method')
                    ->searchable(),
                TextColumn::make('placed_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('delivered_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
            ])
            ->actions([
                EditAction::make()
                    ->visible(fn (Order $record) => $record->status !== 'cancelled'),
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->url(fn (Order $record): string => static::getUrl('view', ['record' => $record])),
                DeleteAction::make(),
                Action::make('cancel')
                    ->label('Cancel Order')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Cancel Order')
                    ->modalDescription(
                        'Are you sure you want to cancel this order? Product stock will be restored.'
                    )
                    ->modalSubmitActionLabel('Yes, Cancel Order')
                    ->visible(fn (Order $record) => $record->status !== 'cancelled')
                    ->action(function (Order $record) {

                        DB::transaction(function () use ($record) {

                            $order = Order::whereKey($record->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($order->status === 'cancelled') {
                                return;
                            }

                            $items = $order->items()->get();
                            $productIds = $items
                                ->pluck('product_id')
                                ->filter()
                                ->unique()
                                ->sort()
                                ->values();

                            $products = Product::withTrashed()
                                ->whereIn('id', $productIds)
                                ->orderBy('id')
                                ->lockForUpdate()
                                ->get()
                                ->keyBy('id');

                            // Restore stock.
                            foreach ($items as $item) {

                                if (! $item->product_id) {
                                    continue;
                                }

                                $product = $products->get($item->product_id);

                                if (! $product) {
                                    throw ValidationException::withMessages([
                                        'order' => "Product for order item {$item->id} was not found.",
                                    ]);
                                }

                                $product->increment('stock', $item->quantity);
                            }

                            $order->update([
                                'status' => 'cancelled',
                            ]);
                        });
                    }),
                Action::make('orderApproval')
                    ->label('Order Approval')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('success')
                    ->url(fn (Order $record): string => OrderResource::getUrl('approval', [
                        'record' => $record,
                    ])),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'approval' => Pages\OrderApproval::route('/{record}/approval'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
