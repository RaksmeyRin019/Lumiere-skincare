<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Website Management';

    protected static ?string $navigationLabel = 'Banners';

    protected static ?string $modelLabel = 'Banner';

    protected static ?string $pluralModelLabel = 'Banners';

    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Banner Information')
                    ->schema([
                        TextInput::make('title')
                            ->label('Banner Title')
                            ->maxLength(255)
                            ->placeholder('Example: Discover Your natural Glow'),

                        Textarea::make('subtitle')
                            ->label('Banner Subtitle')
                            ->rows(3)
                            ->maxLength(255)
                            ->columnSpanFull(),

                        FileUpload::make('image')
                            ->label('Banner Image')
                            ->image()
                            ->required()
                            ->imageEditor()
                            ->disk('public')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->helperText('Upload a banner image. Maximum size: 5 MB.')
                            ->columnSpanFull(),
                    ])->columns(2),
                Section::make('Button Settings')
                    ->schema([
                        TextInput::make('button_text')
                            ->label('Button Text')
                            ->maxLength(255)
                            ->placeholder('Shop Now'),

                        TextInput::make('button_url')
                            ->label('Button URL')
                            ->maxLength(255)
                            ->placeholder('/shop')
                            ->helperText('You can use an internal path such as /shop or a full URL.'),
                    ])
                    ->columns(2),

                Section::make('Display Settings')
                    ->schema([
                        Select::make('placement')
                            ->label('Banner Placement')
                            ->options([
                                'homepage' => 'Homepage',
                                'category' => 'Category Page',
                                'promotion' => 'Promotion Page',
                                'product' => 'Product Page',
                            ])
                            ->default('homepage')
                            ->required()
                            ->native(false),

                        TextInput::make('sort_order')
                            ->label('Display Order')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Enable or disable this banner.'),
                    ])
                    ->columns(3),

                Section::make('Schedule Settings')
                    ->schema([
                        DateTimePicker::make('starts_at')
                            ->label('Start Date')
                            ->seconds(false)
                            ->native(false)
                            ->nullable(),

                        DateTimePicker::make('ends_at')
                            ->label('End Date')
                            ->seconds(false)
                            ->native(false)
                            ->nullable()
                            ->after('starts_at'),
                    ])
                    ->columns(2)
                    ->description('Leave dates empty if the banner does not need a schedule.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->square(),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->placeholder('No title'),

                TextColumn::make('placement')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('Display Order')
                    ->sortable(),

                TextColumn::make('starts_at')
                    ->label('Start Date')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('No start date'),

                TextColumn::make('ends_at')
                    ->label('End Date')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('No end date'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('placement')
                    ->options([
                        'homepage' => 'Homepage',
                        'category' => 'Category Page',
                        'promotion' => 'Promotion Page',
                        'product' => 'Product Page',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
