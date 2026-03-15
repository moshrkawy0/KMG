<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Tabs::make('Settings')
                ->tabs([

                    // ====================
                    // Tab 1 — General
                    // ====================
                    Tab::make('General')
                        ->icon('heroicon-o-home')
                        ->schema([
                            Section::make('Colors')
                                ->columns(2)
                                ->schema([
                                    ColorPicker::make('primary_color')->label('Primary Brand Color'),
                                    ColorPicker::make('secondary_color')->label('Secondary Color'),
                                ]),
                        ]),

                    // ====================
                    // Tab 2 — Contact
                    // ====================
                    Tab::make('Contact')
                        ->icon('heroicon-o-phone')
                        ->schema([
                            Section::make('Contact Info')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('site_email')->label('Email')->email(),
                                    TextInput::make('site_phone')->label('Phone'),
                                    TextInput::make('whatsapp_number')->label('WhatsApp Number'),
                                    TextInput::make('site_address')->label('Address'),
                                ]),
                        ]),

                    // ====================
                    // Tab 3 — Social
                    // ====================
                    Tab::make('Social')
                        ->icon('heroicon-o-share')
                        ->schema([
                            Section::make('Social Media Links')
                                ->schema([
                                    TextInput::make('facebook_url')->label('Facebook URL')->url(),
                                    TextInput::make('instagram_url')->label('Instagram URL')->url(),
                                ]),
                        ]),

                    // ====================
                    // Tab 4 — Hero Section
                    // ====================
                    Tab::make('Hero Section')
                        ->icon('heroicon-o-film')
                        ->schema([
                            Section::make('🎬 Hero Video')
                                ->schema([
                                    Radio::make('hero_video_type')
                                        ->label('Video Source')
                                        ->options([
                                            'none' => '🚫 No Video',
                                            'url'  => '🔗 YouTube / Vimeo URL',
                                            'file' => '📁 Upload Video File',
                                        ])
                                        ->default('none')
                                        ->live()
                                        ->inline(),

                                    TextInput::make('hero_video_url')
                                        ->label('YouTube / Vimeo URL')
                                        ->url()
                                        ->visible(fn (Get $get) => $get('hero_video_type') === 'url'),

                                    FileUpload::make('hero_video_path')
                                        ->label('Upload Video')
                                        ->disk('public')
                                        ->directory('videos')
                                        ->acceptedFileTypes(['video/mp4', 'video/webm'])
                                        ->maxSize(51200)
                                        ->visible(fn (Get $get) => $get('hero_video_type') === 'file'),
                                ]),

                            Section::make('Hero Content')
                                ->schema([
                                    TextInput::make('hero_title_en')->label('Hero Title (EN)'),
                                    TextInput::make('hero_title_ar')->label('Hero Title (AR)'),

                                    Textarea::make('hero_subtitle_en')
                                        ->label('Hero Subtitle (EN)')
                                        ->rows(3),

                                    Textarea::make('hero_subtitle_ar')
                                        ->label('Hero Subtitle (AR)')
                                        ->rows(3),
                                ]),
                        ]),

                    // ====================
                    // Tab 5 — Header
                    // ====================
                    Tab::make('Header')
                        ->icon('heroicon-o-bars-3')
                        ->schema([
                            Section::make('Header Branding')
                                ->schema([
                                    FileUpload::make('header_logo')
                                        ->label('Header Logo')
                                        ->disk('public')
                                        ->directory('branding')
                                        ->image()
                                        ->acceptedFileTypes(['image/png','image/jpeg','image/svg+xml']),

                                    TextInput::make('header_tagline_en')->label('Header Tagline (EN)'),
                                    TextInput::make('header_tagline_ar')->label('Header Tagline (AR)'),
                                ]),

                            Section::make('Header Colors')
                                ->columns(2)
                                ->schema([
                                    ColorPicker::make('header_bg_scrolled')->label('Header Background (Scrolled)'),
                                    ColorPicker::make('header_text_scrolled')->label('Header Text (Scrolled)'),
                                    ColorPicker::make('header_bg_default')->label('Header Background (Home Top)'),
                                    ColorPicker::make('header_accent_color')->label('Accent / Gold Color'),
                                ]),
                        ]),

                    // ====================
                    // Tab 6 — SEO
                    // ====================
                    Tab::make('SEO')
                        ->icon('heroicon-o-magnifying-glass')
                        ->schema([
                            Section::make('SEO Settings')
                                ->schema([
                                    TextInput::make('meta_title_en')->label('Meta Title (EN)')->maxLength(60),
                                    TextInput::make('meta_title_ar')->label('Meta Title (AR)')->maxLength(60),

                                    Textarea::make('meta_description_en')->label('Meta Description (EN)')->maxLength(160),
                                    Textarea::make('meta_description_ar')->label('Meta Description (AR)')->maxLength(160),

                                    TextInput::make('meta_keywords')->label('Meta Keywords'),
                                ]),
                        ]),

                ])
                ->columnSpanFull(),

        ]);
    }
}
