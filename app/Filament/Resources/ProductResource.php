<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Ingredient;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Catalog Management';

    protected static ?string $navigationLabel = 'Products';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Product Information')
                    ->schema([
                        Section::make()
                            ->schema([
                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->label('Category')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Select::make('brand_id')
                                    ->relationship('brand', 'name')
                                    ->label('Brand')
                                    ->searchable()
                                    ->preload()
                                    ->nullable(),

                                TextInput::make('name')
                                    ->required()
                                    ->columnSpanFull()
                                    ->maxLength(191),

                                TextInput::make('short_description')
                                    ->maxLength(191)
                                    ->columnSpanFull(),

                                Textarea::make('description')
                                    ->columnSpanFull(),
                            ])->columns(2),
                        
                        Section::make('Pricing & Inventory')
                            ->schema([
                                TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$')
                                    ->minValue(0)
                                    ->step(0.01),

                                TextInput::make('discount_price')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefix('$')
                                    ->helperText('Leave empty if there is no discount.'),

                                TextInput::make('stock')
                                    ->required()
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->default(0),
                                ])->columns(3),

                                Section::make('Product Images')
                                    ->schema([
                                        FileUpload::make('thumbnail')
                                            ->label('Main Product Thumbnail')
                                            ->image()
                                            ->disk('public')
                                            ->directory('products/thumbnails')
                                            ->visibility('public')
                                            ->imageEditor()
                                            ->maxSize(2048),

                                        Repeater::make('images')
                                            ->label('Gallery Images')
                                            ->relationship()
                                            ->schema([
                                                FileUpload::make('image')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('products/gallery')
                                                    ->visibility('public')
                                                    ->required()
                                                    ->maxSize(2048),

                                                TextInput::make('alt_text')
                                                    ->maxLength(191),

                                                Toggle::make('is_primary')
                                                    ->default(false),

                                                TextInput::make('sort_order')
                                                    ->numeric()
                                                    ->integer()
                                                    ->default(0),
                                            ])
                                            ->columns(2)
                                            ->defaultItems(0)
                                            ->addActionLabel('Add Product Image')
                                            ->collapsible()
                                            ->columnSpanFull(),

                                        Section::make('product Details')
                                            ->schema([
                                                Textarea::make('benefits')
                                                    ->rows(4),

                                                Textarea::make('how_to_use')
                                                    ->rows(4),
                                            ])->columns(2),
                                        
                                        Section::make('Product Compatibility')
                                            ->schema([

                                                Select::make('skinTypes')
                                                    ->label('Suitable Skin Types')
                                                    ->relationship('skinTypes', 'name')
                                                    ->multiple()
                                                    ->searchable()
                                                    ->preload(),

                                                Repeater::make('ingredient_items')
                                                    ->label('Product Ingredients')
                                                    ->schema([

                                                        Select::make('ingredient_id')
                                                            ->label('Ingredient')
                                                            ->options(
                                                                fn () => Ingredient::query()
                                                                    ->orderBy('name')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray()
                                                            )
                                                            ->searchable()
                                                            ->required(),

                                                        TextInput::make('concentration')
                                                            ->label('Concentration')
                                                            ->placeholder('Example: 5%')
                                                            ->maxLength(191),

                                                    ])
                                                    ->columns(2)
                                                    ->defaultItems(0)
                                                    ->addActionLabel('Add Ingredient')
                                                    ->collapsible()
                                                    ->columnSpanFull(),

                                            ])
                                            ->columns(2),

                                        Section::make('Product Settings')
                                            ->schema([
                                                Toggle::make('is_featured')
                                                    ->label('Featured Product')
                                                    ->required(),

                                                Toggle::make('is_active')
                                                    ->label('Active')
                                                    ->required(),

                                                TextInput::make('view_count')
                                                    ->required()
                                                    ->numeric()
                                                    ->default(0),
                                            ])->columns(2),

                                ])
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('short_description')
                    ->searchable(),
                TextColumn::make('price')
                    ->money()
                    ->sortable(),
                TextColumn::make('discount_price')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable(),
                ImageColumn::make('thumbnail')
                    ->disk('public')
                    ->searchable(),
                IconColumn::make('is_featured')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('view_count')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
