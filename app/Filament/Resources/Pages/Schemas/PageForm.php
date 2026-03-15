<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make(' About Page')
                ->tabs([

                    // ========== Basic ==========
                    Tab::make('Basic')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            Section::make('Basic Info')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('title_en')
                                        ->label('Page Title (EN)')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('title_ar')
                                        ->label('Page Title (AR)')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('slug')
                                        ->label('Slug')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('whatsapp_number')
                                        ->label('WhatsApp Number')
                                        ->tel()
                                        ->helperText('مثال: +201234567890')
                                        ->columnSpanFull(),

                                    FileUpload::make('whatsapp_pdf_1')
                                        ->label('WhatsApp PDF #1')
                                        ->disk('public')
                                        ->directory('pages/whatsapp-pdfs')
                                        ->visibility('public')
                                        ->acceptedFileTypes(['application/pdf'])
                                        ->maxSize(10240)
                                        ->columnSpanFull(),

                                    TextInput::make('whatsapp_pdf_1_label_en')
                                        ->label('PDF #1 Button Label (EN)')
                                        ->maxLength(255)
                                        ->default('Download PDF 1')
                                        ->columnSpanFull(),

                                    TextInput::make('whatsapp_pdf_1_label_ar')
                                        ->label('PDF #1 Button Label (AR)')
                                        ->maxLength(255)
                                        ->default('تحميل ملف 1')
                                        ->columnSpanFull(),

                                    FileUpload::make('whatsapp_pdf_2')
                                        ->label('WhatsApp PDF #2')
                                        ->disk('public')
                                        ->directory('pages/whatsapp-pdfs')
                                        ->visibility('public')
                                        ->acceptedFileTypes(['application/pdf'])
                                        ->maxSize(10240)
                                        ->columnSpanFull(),

                                    TextInput::make('whatsapp_pdf_2_label_en')
                                        ->label('PDF #2 Button Label (EN)')
                                        ->maxLength(255)
                                        ->default('Download PDF 2')
                                        ->columnSpanFull(),

                                    TextInput::make('whatsapp_pdf_2_label_ar')
                                        ->label('PDF #2 Button Label (AR)')
                                        ->maxLength(255)
                                        ->default('تحميل ملف 2')
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ========== Hero ==========
                    Tab::make('Hero')
                        ->icon('heroicon-o-bolt')
                        ->schema([
                            Section::make('Hero Section')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('hero_heading_en')
                                        ->label('Hero Heading (EN)')
                                        ->maxLength(255),

                                    TextInput::make('hero_heading_ar')
                                        ->label('Hero Heading (AR)')
                                        ->maxLength(255),

                                    Textarea::make('hero_intro_en')
                                        ->label('Hero Intro Text (EN)')
                                        ->rows(4)
                                        ->columnSpan(2),

                                    Textarea::make('hero_intro_ar')
                                        ->label('Hero Intro Text (AR)')
                                        ->rows(4)
                                        ->columnSpan(2),

                                    FileUpload::make('hero_image')
                                        ->label('Hero Background Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('pages')
                                        ->visibility('public')
                                        ->imageResizeMode('cover')
                                        ->imageCropAspectRatio('16:9')
                                        ->imagePreviewHeight('200')
                                        ->columnSpan(2),
                                ]),
                        ]),

                    // ========== About Us ==========
                    Tab::make('About Us')
                        ->icon('heroicon-o-information-circle')
                        ->schema([
                            Section::make('About Sobek')
                                ->columns(2)
                                ->schema([
                                    Textarea::make('about_block_en')
                                        ->label('About Us Block (EN)')
                                        ->rows(10)
                                        ->columnSpan(2),

                                    Textarea::make('about_block_ar')
                                        ->label('About Us Block (AR)')
                                        ->rows(10)
                                        ->columnSpan(2),

                                    FileUpload::make('about_image')
                                        ->label('About Section Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('pages')
                                        ->visibility('public')
                                        ->imageResizeMode('cover')
                                        ->imageCropAspectRatio('4:3')
                                        ->imagePreviewHeight('200')
                                        ->columnSpan(2),
                                ]),
                        ]),

                    // ========== Strategic Partners ==========
                    Tab::make('Partners')
                        ->icon('heroicon-o-users')
                        ->schema([
                            Section::make('Strategic Partners Intro')
                                ->schema([
                                    Textarea::make('partners_intro_en')
                                        ->label('Partners Intro Text (EN)')
                                        ->rows(4)
                                        ->columnSpanFull(),

                                    Textarea::make('partners_intro_ar')
                                        ->label('Partners Intro Text (AR)')
                                        ->rows(4)
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Partners List')
                                ->schema([
                                    Repeater::make('partners')
                                        ->label('Partners')
                                        ->schema([
                                            TextInput::make('name_en')
                                                ->label('Partner Name (EN)')
                                                ->required()
                                                ->maxLength(255),

                                            TextInput::make('name_ar')
                                                ->label('Partner Name (AR)')
                                                ->required()
                                                ->maxLength(255),

                                            TextInput::make('country_en')
                                                ->label('Country (EN)')
                                                ->maxLength(255),

                                            TextInput::make('country_ar')
                                                ->label('Country (AR)')
                                                ->maxLength(255),

                                            Textarea::make('description_en')
                                                ->label('Description (EN)')
                                                ->rows(3),

                                            Textarea::make('description_ar')
                                                ->label('Description (AR)')
                                                ->rows(3),

                                            FileUpload::make('logo')
                                                ->label('Partner Logo')
                                                ->image()
                                                ->disk('public')
                                                ->directory('pages/partners')
                                                ->visibility('public')
                                                ->imagePreviewHeight('120'),
                                        ])
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ========== Manufacturing & Investment ==========
                    Tab::make('Manufacturing & Investment')
                        ->icon('heroicon-o-building-office')
                        ->schema([
                            Section::make('Manufacturing')
                                ->columns(2)
                                ->schema([
                                    Textarea::make('manufacturing_block_en')
                                        ->label('Manufacturing Block (EN)')
                                        ->rows(8)
                                        ->columnSpan(2),

                                    Textarea::make('manufacturing_block_ar')
                                        ->label('Manufacturing Block (AR)')
                                        ->rows(8)
                                        ->columnSpan(2),

                                    FileUpload::make('manufacturing_image')
                                        ->label('Manufacturing Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('pages')
                                        ->visibility('public')
                                        ->imageCropAspectRatio('4:3')
                                        ->imagePreviewHeight('200')
                                        ->columnSpan(2),
                                ]),

                            Section::make('Agricultural Investment')
                                ->columns(2)
                                ->schema([
                                    Textarea::make('investment_block_en')
                                        ->label('Investment Block (EN)')
                                        ->rows(5)
                                        ->columnSpan(2),

                                    Textarea::make('investment_block_ar')
                                        ->label('Investment Block (AR)')
                                        ->rows(5)
                                        ->columnSpan(2),

                                    FileUpload::make('investment_image')
                                        ->label('Investment Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('pages')
                                        ->visibility('public')
                                        ->imageCropAspectRatio('4:3')
                                        ->imagePreviewHeight('200')
                                        ->columnSpan(2),
                                ]),
                        ]),

                    // ========== Vision / Mission / Values ==========
                    Tab::make('Vision & Values')
                        ->icon('heroicon-o-eye')
                        ->schema([
                            Section::make('Vision & Mission')
                                ->columns(2)
                                ->schema([
                                    Textarea::make('vision_en')
                                        ->label('Vision (EN)')
                                        ->rows(4),

                                    Textarea::make('vision_ar')
                                        ->label('Vision (AR)')
                                        ->rows(4),

                                    Textarea::make('mission_en')
                                        ->label('Mission (EN)')
                                        ->rows(4),

                                    Textarea::make('mission_ar')
                                        ->label('Mission (AR)')
                                        ->rows(4),
                                ]),

                            Section::make('Core Values')
                                ->schema([
                                    Repeater::make('values')
                                        ->label('Values')
                                        ->schema([
                                            TextInput::make('label_en')
                                                ->label('Value (EN)')
                                                ->required()
                                                ->maxLength(255),

                                            TextInput::make('label_ar')
                                                ->label('Value (AR)')
                                                ->required()
                                                ->maxLength(255),

                                            FileUpload::make('icon')
                                                ->label('Value Icon')
                                                ->image()
                                                ->disk('public')
                                                ->directory('pages/values')
                                                ->visibility('public')
                                                ->imagePreviewHeight('80'),
                                        ])
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ========== Service & Warranty ==========
                    Tab::make('Service & Warranty')
                        ->icon('heroicon-o-wrench-screwdriver')
                        ->schema([
                            Section::make('Service Overview')
                                ->columns(2)
                                ->schema([
                                    Textarea::make('service_intro_block_en')
                                        ->label('Service Intro Block (EN)')
                                        ->rows(8)
                                        ->columnSpan(2),

                                    Textarea::make('service_intro_block_ar')
                                        ->label('Service Intro Block (AR)')
                                        ->rows(8)
                                        ->columnSpan(2),

                                    FileUpload::make('service_overview_image')
                                        ->label('Service Overview Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('pages/service')
                                        ->visibility('public')
                                        ->imageResizeMode('cover')
                                        ->imageCropAspectRatio('4:3')
                                        ->imagePreviewHeight('200')
                                        ->columnSpan(2),
                                ]),

                            Section::make('Service Types')
                                ->schema([
                                    Textarea::make('service_types_block_en')
                                        ->label('Service Types Block (EN)')
                                        ->rows(8)
                                        ->columnSpanFull(),

                                    Textarea::make('service_types_block_ar')
                                        ->label('Service Types Block (AR)')
                                        ->rows(8)
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Advantages')
                                ->schema([
                                    Textarea::make('service_advantages_block_en')
                                        ->label('Service Advantages Block (EN)')
                                        ->rows(6)
                                        ->columnSpanFull(),

                                    Textarea::make('service_advantages_block_ar')
                                        ->label('Service Advantages Block (AR)')
                                        ->rows(6)
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Warranty Terms')
                                ->schema([
                                    Textarea::make('warranty_terms_block_en')
                                        ->label('Warranty Terms Block (EN)')
                                        ->rows(8)
                                        ->columnSpanFull(),

                                    Textarea::make('warranty_terms_block_ar')
                                        ->label('Warranty Terms Block (AR)')
                                        ->rows(8)
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ========== Board Message ==========
                    Tab::make('Board Message')
                        ->icon('heroicon-o-user-group')
                        ->schema([
                            Section::make('Board of Directors Message')
                                ->columns(2)
                                ->schema([
                                    Textarea::make('board_message_en')
                                        ->label('Board Message (EN)')
                                        ->rows(12)
                                        ->columnSpan(2),

                                    Textarea::make('board_message_ar')
                                        ->label('Board Message (AR)')
                                        ->rows(12)
                                        ->columnSpan(2),

                                    FileUpload::make('board_image')
                                        ->label('Board Section Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('pages')
                                        ->visibility('public')
                                        ->imageCropAspectRatio('16:9')
                                        ->imagePreviewHeight('200')
                                        ->columnSpan(2),
                                ]),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }
}
