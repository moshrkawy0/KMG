<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Product')
                    ->tabs([

                        // Tab 1: Basic Information
                        Tab::make('Basic')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Section::make('Product Information')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name_en')
                                            ->label('Name (English)')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                $set('slug', Str::slug($state));
                                            }),

                                        TextInput::make('name_ar')
                                            ->label('Name (Arabic)')
                                            ->maxLength(255),

                                        TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(255)
                                            ->helperText('Auto-generated from English name'),
                                    ]),

                                Section::make('Descriptions')
                                    ->schema([
                                        Textarea::make('description_en')
                                            ->label('Description (English)')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Textarea::make('description_ar')
                                            ->label('Description (Arabic)')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 2: Media
                        Tab::make('Media')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make('Product Images')
                                    ->schema([
                                        FileUpload::make('main_image')
                                            ->label('Main Image')
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('products/main')
                                            ->visibility('public')
                                            ->maxSize(2048)
                                            ->columnSpanFull(),

                                        FileUpload::make('gallery')
                                            ->label('Gallery Images')
                                            ->image()
                                            ->imageEditor()
                                            ->multiple()
                                            ->reorderable()
                                            ->disk('public')
                                            ->directory('products/gallery')
                                            ->visibility('public')
                                            ->maxSize(2048)
                                            ->maxFiles(10)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Tab 3: Settings
                        Tab::make('Settings')
                            ->icon('heroicon-o-adjustments-horizontal')
                            ->schema([
                                Section::make('Display Settings')
                                    ->columns(2)
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->helperText('Inactive products will not be displayed'),

                                        TextInput::make('sort_order')
                                            ->label('Sort Order')
                                            ->numeric()
                                            ->default(0)
                                            ->helperText('Lower number appears first'),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}