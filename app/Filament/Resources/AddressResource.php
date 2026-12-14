<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AddressResource\Pages;
use App\Filament\Resources\AddressResource\RelationManagers;
use App\Models\Address;
use Filament\Forms;
use Filament\Forms\Components\Section as FormSection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AddressResource extends Resource
{
    protected static ?string $model = Address::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'E-commerce Management';

    protected static ?string $navigationLabel = 'Address Management';

    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FormSection::make('Customer Information')
                    ->schema([
                        Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('label')
                            ->label('Address Type')
                            ->options([
                                'Home' => 'Home',
                                'Work' => 'Work',
                                'Other' => 'Other',
                            ])
                            ->required(),

                        TextInput::make('recipient_name')
                            ->label('Recipient Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->required()
                            ->maxLength(30),
                    ])
                    ->columns(2),

                FormSection::make('Address Details')
                    ->schema([
                        TextInput::make('address_line_1')
                            ->label('Address Line 1')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('address_line_2')
                            ->label('Address Line 2')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('city')
                            ->label('City')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('province')
                            ->label('Province')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('postal_code')
                            ->label('Postal Code')
                            ->maxLength(30),

                        TextInput::make('country')
                            ->label('Country')
                            ->required()
                            ->default('Cambodia')
                            ->maxLength(100),
                    ])
                    ->columns(2),

                FormSection::make('Address Settings')
                    ->schema([
                        Toggle::make('is_default')
                            ->label('Default Address')
                            ->default(false),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make()
                    ->schema([
                        InfolistSection::make('Customer Information')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Customer Name'),

                                TextEntry::make('user.email')
                                    ->label('Customer Email'),

                                TextEntry::make('recipient_name')
                                    ->label('Recipient Name'),

                                TextEntry::make('phone')
                                    ->label('Phone Number'),

                                TextEntry::make('label')
                                    ->label('Address Type'),

                                TextEntry::make('is_default')
                                    ->label('Default Address')
                                    ->badge()
                                    ->formatStateUsing(
                                        fn ($state) => $state ? 'Default' : 'Not Default'
                                    )
                                    ->color(
                                        fn ($state) => $state ? 'success' : 'gray'
                                    ),
                            ]),

                        InfolistSection::make('Address Details')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('address_line_1')
                                    ->label('Address Line 1')
                                    ->columnSpanFull(),

                                TextEntry::make('address_line_2')
                                    ->label('Address Line 2')
                                    ->placeholder('N/A')
                                    ->columnSpanFull(),

                                TextEntry::make('city')
                                    ->label('City'),

                                TextEntry::make('province')
                                    ->label('Province'),

                                TextEntry::make('postal_code')
                                    ->label('Postal Code')
                                    ->placeholder('N/A'),

                                TextEntry::make('country')
                                    ->label('Country'),
                            ]),

                        InfolistSection::make('Record Information')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Created At')
                                    ->dateTime(),

                                TextEntry::make('updated_at')
                                    ->label('Updated At')
                                    ->dateTime(),
                            ])
                
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('recipient_name')
                    ->label('Recipient')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone'),

                TextColumn::make('city')
                    ->label('City')
                    ->searchable(),

                TextColumn::make('province')
                    ->label('Province')
                    ->searchable(),

                TextColumn::make('country')
                    ->label('Country'),

                IconColumn::make('is_default')
                    ->label('Default')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->label('Customer')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('is_default')
                    ->label('Default Address'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAddresses::route('/'),
            'create' => Pages\CreateAddress::route('/create'),
            'edit' => Pages\EditAddress::route('/{record}/edit'),
            'view' => Pages\ViewAddress::route('/{record}'),
        ];
    }
}
