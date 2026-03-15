<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Tabs::make('Brand')
                ->tabs([

                    // Tab 1 — General
                    Tab::make('General')
                        ->icon('heroicon-o-information-circle')
                        ->schema([
                            Section::make('Basic Info')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('name_en')
                                        ->label('Name (EN)')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function ($state, callable $set) {
                                            $set('slug', Str::slug($state));
                                        }),

                                    TextInput::make('name_ar')
                                        ->label('Name (AR)')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('slug')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->helperText('Auto-generated from English name')
                                        ->columnSpanFull(),

                                    Textarea::make('description_en')
                                        ->label('Description (EN)')
                                        ->columnSpanFull(),

                                    Textarea::make('description_ar')
                                        ->label('Description (AR)')
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // Tab 2 — Media
                    Tab::make('Media')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            Section::make('Brand Logo')
                                ->schema([
                                    FileUpload::make('logo')
                                        ->label('Logo')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('branding')
                                        ->visibility('public')
                                        ->preserveFilenames()
                                        ->moveFiles()
                                        ->previewable()
                                        ->downloadable()
                                        ->maxSize(2048)
                                        ->acceptedFileTypes(['image/*'])
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // Tab 3 — Settings
                    Tab::make('Settings')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->schema([
                            Section::make('Display Settings')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('sort_order')
                                        ->numeric()
                                        ->default(0),

                                    Toggle::make('is_active')
                                        ->label('Active')
                                        ->default(true),
                                ]),
                        ]),

                    // Tab 4 — Tractor Models
                    Tab::make('Tractor Models')
                        ->icon('heroicon-o-squares-2x2')
                        ->schema([
                            Section::make('Linked Models')
                                ->schema([
                                    // لو انت لسه عايز تختار تراكتور موديل
                                    // ممكن تسيبه زي ما هو
                                    // أو تشيله لو مش محتاج
                                ]),
                        ]),

                ])
                ->columnSpanFull(),

        ]);
    }
}