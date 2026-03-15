<?php

namespace App\Filament\Resources\ProductItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'name_en')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Product'),

                TextInput::make('sku')
                    ->label('SKU')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('name_en')
                    ->label('Name (English)')
                    ->required()
                    ->maxLength(255),

                TextInput::make('name_ar')
                    ->label('Name (Arabic)')
                    ->maxLength(255),

                TextInput::make('model_number')
                    ->label('Model Number')
                    ->maxLength(255),

                TextInput::make('price')
                    ->label('Price')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->prefix('$'),

                TextInput::make('compare_price')
                    ->label('Compare Price')
                    ->numeric()
                    ->prefix('$'),

                TextInput::make('stock_quantity')
                    ->label('Stock Quantity')
                    ->numeric()
                    ->default(0),

                Toggle::make('in_stock')
                    ->label('In Stock')
                    ->default(true),

                FileUpload::make('image')
                    ->label('Item Image')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('product-items'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}