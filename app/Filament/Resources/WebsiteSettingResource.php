<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebsiteSettingResource\Pages;
use App\Filament\Resources\WebsiteSettingResource\RelationManagers;
use App\Models\WebsiteSetting;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WebsiteSettingResource extends Resource
{
    protected static ?string $model = WebsiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Website Management';

    protected static ?string $navigationLabel = 'Website Settings';

    protected static ?string $modelLabel = 'Website Setting';

    protected static ?string $pluralModelLabel = 'Website Settings';

    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Setting Information')
                ->schema([
                    TextInput::make('key')
                        ->label('Setting Key')
                        ->required()
                        ->maxLength(191)
                        ->unique(ignoreRecord: true)
                        ->placeholder('Example: store_name')
                        ->helperText('Use lowercase letters and underscores, e.g. store_name.'),

                    Select::make('group')
                        ->label('Setting Group')
                        ->options([
                            'general' => 'General',
                            'contact' => 'Contact',
                            'social' => 'Social Media',
                            'store' => 'Store Configuration',
                            'appearance' => 'Appearance',
                            'shipping' => 'Shipping',
                        ])
                        ->default('general')
                        ->required()
                        ->native(false),

                    Select::make('type')
                        ->label('Input Type')
                        ->options([
                            'text' => 'Text',
                            'textarea' => 'Long Text',
                            'email' => 'Email',
                            'url' => 'URL',
                            'number' => 'Number',
                            'image' => 'Image',
                        ])
                        ->default('text')
                        ->required()
                        ->native(false)
                        ->live(),

                    TextInput::make('value')
                        ->label('Setting Value')
                        ->visible(fn (Get $get): bool => in_array(
                            $get('type'),
                            ['text', 'email', 'url', 'number'],
                            true
                        ))
                        ->required()
                        ->rules(fn (Get $get): array => match ($get('type')) {
                            'email' => ['email'],
                            'url' => ['url'],
                            'number' => ['numeric'],
                            default => [],
                        })
                        ->maxLength(1000)
                        ->columnSpanFull(),

                    Textarea::make('value')
                        ->label('Setting Value')
                        ->rows(5)
                        ->visible(fn (Get $get): bool => $get('type') === 'textarea')
                        ->required()
                        ->columnSpanFull(),

                    FileUpload::make('value')
                        ->label('Setting Image')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('website-settings')
                        ->visibility('public')
                        ->visible(fn (Get $get): bool => $get('type') === 'image')
                        ->required()
                        ->maxSize(5120)
                        ->helperText('Maximum image size: 5 MB.')
                        ->columnSpanFull(),
                ])
                ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('Setting Key')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('value')
                    ->label('Value')
                    ->limit(50)
                    ->searchable()
                    ->placeholder('No value'),

                TextColumn::make('type')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('group')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->options([
                        'general' => 'General',
                        'contact' => 'Contact',
                        'social' => 'Social Media',
                        'store' => 'Store Configuration',
                        'appearance' => 'Appearance',
                        'shipping' => 'Shipping',
                    ]),

                SelectFilter::make('type')
                    ->options([
                        'text' => 'Text',
                        'textarea' => 'Long Text',
                        'email' => 'Email',
                        'url' => 'URL',
                        'number' => 'Number',
                        'image' => 'Image',
                    ]),
            ])
            ->defaultSort('group')
            ->actions([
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
            'index' => Pages\ListWebsiteSettings::route('/'),
            'create' => Pages\CreateWebsiteSetting::route('/create'),
            'edit' => Pages\EditWebsiteSetting::route('/{record}/edit'),
        ];
    }
}
