<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Filament\Resources\ReviewResource\RelationManagers;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Sales Management';

    protected static ?string $navigationLabel = 'Product Reviews';

    protected static ?string $modelLabel = 'Review';

    protected static ?string $pluralModelLabel = 'Product Reviews';

    protected static ?int $navigationSort = 9;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        Select::make('product_id')
                            ->label('Product')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('order_id')
                            ->label('Order')
                            ->relationship('order', 'order_number')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->helperText('Optionally link this review to a customer order.'),

                        TextInput::make('rating')
                            ->label('Rating')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(5)
                            ->required()
                            ->suffix('/ 5'),

                        TextInput::make('title')
                            ->label('Review Title')
                            ->maxLength(191)
                            ->placeholder('Enter review title'),

                        Textarea::make('comment')
                            ->label('Customer Comment')
                            ->rows(5)
                            ->maxLength(5000)
                            ->columnSpanFull(),

                        Select::make('status')
                            ->label('Review Status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->default('pending')
                            ->required()
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set): void {
                                if ($state === 'approved') {
                                    $set('approved_at', now());
                                } else {
                                    $set('approved_at', null);
                                }
                            }),

                        DateTimePicker::make('approved_at')
                            ->label('Approved Date')
                            ->seconds(false)
                            ->visible(fn (Get $get): bool => $get('status') === 'approved')
                            ->helperText('Automatically filled when the review is approved.')
                            ->nullable(),
                    ])->columns(2),
                
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            InfolistSection::make('Review Information')
                ->schema([
                    TextEntry::make('product.name')
                        ->label('Product'),

                    TextEntry::make('user.name')
                        ->label('Customer'),

                    TextEntry::make('order.order_number')
                        ->label('Order Number')
                        ->placeholder('Not linked to an order'),

                    TextEntry::make('rating')
                        ->label('Rating')
                        ->formatStateUsing(fn ($state) => $state . ' / 5'),

                    TextEntry::make('title')
                        ->label('Review Title'),

                    TextEntry::make('comment')
                        ->label('Customer Comment')
                        ->columnSpanFull(),

                    TextEntry::make('status')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'approved' => 'success',
                            'pending' => 'warning',
                            'rejected' => 'danger',
                            default => 'gray',
                        }),

                    TextEntry::make('approved_at')
                        ->label('Approved Date')
                        ->dateTime()
                        ->placeholder('Not approved'),
                    
                    TextEntry::make('created_at')
                        ->label('Submitted Date')
                        ->dateTime(),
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
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn ($state) => $state . ' / 5')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Review Title')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Submitted Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),

                SelectFilter::make('rating')
                    ->options([
                        5 => '5 Stars',
                        4 => '4 Stars',
                        3 => '3 Stars',
                        2 => '2 Stars',
                        1 => '1 Star',
                    ]),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Review $record) => $record->status !== 'approved')
                ->action(function (Review $record) {
                    $record->update([
                        'status' => 'approved',
                        'approved_at' => now(),
                    ]);

                    Notification::make()
                        ->title('Review approved successfully')
                        ->success()
                        ->send();
                }),

                Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (Review $record) => $record->status !== 'rejected')
                ->action(function (Review $record) {
                    $record->update([
                        'status' => 'rejected',
                        'approved_at' => null,
                    ]);

                    Notification::make()
                        ->title('Review rejected successfully')
                        ->success()
                        ->send();
                }),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
            'view' => Pages\ViewReview::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->with(['product', 'user', 'order'])
        ->orderByRaw("
            CASE
                WHEN status = 'pending' THEN 0
                WHEN status = 'approved' THEN 1
                WHEN status = 'rejected' THEN 2
                ELSE 3
            END
        ")
        ->latest();
}
}
