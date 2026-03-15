<?php

namespace App\Filament\Resources\ContactInfos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class ContactInfoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Tabs::make('Contact Info')
                ->tabs([

                    // Tab: EN
                    Tab::make('English')
                        ->icon('heroicon-o-language')
                        ->schema([
                            Section::make('Company & Contact (EN)')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('company_name_en')
                                        ->label('Company Name (EN)')
                                        ->maxLength(255),

                                    TextInput::make('phone')
                                        ->label('Phone')
                                        ->maxLength(255),

                                    TextInput::make('whatsapp')
                                        ->label('WhatsApp')
                                        ->maxLength(255),

                                    TextInput::make('email')
                                        ->label('Email')
                                        ->email()
                                        ->maxLength(255),
                                ]),

                            // ✅ سكشن الصورة الجانبية
                            Section::make('Contact Section Image')
                                ->description('صورة تظهر على يمين طرق التواصل في صفحة Contact Us')
                                ->schema([
                                    FileUpload::make('section_image')
                                        ->label('Section Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('contact-images')
                                        ->imagePreviewHeight('200')
                                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'])
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Location (EN)')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('address_en')
                                        ->label('Address (EN)')
                                        ->maxLength(255)
                                        ->columnSpanFull(),

                                    TextInput::make('latitude')
                                        ->label('Latitude')
                                        ->numeric()
                                        ->placeholder('e.g. 25.197525'),

                                    TextInput::make('longitude')
                                        ->label('Longitude')
                                        ->numeric()
                                        ->placeholder('e.g. 55.274288'),
                                ]),
                        ]),

                    // Tab: AR
                    Tab::make('العربية')
                        ->icon('heroicon-o-language')
                        ->schema([
                            Section::make('بيانات الشركة والتواصل (AR)')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('company_name_ar')
                                        ->label('اسم الشركة (AR)')
                                        ->maxLength(255),

                                    TextInput::make('phone')
                                        ->label('رقم الهاتف')
                                        ->maxLength(255),

                                    TextInput::make('whatsapp')
                                        ->label('رقم الواتساب')
                                        ->maxLength(255),

                                    TextInput::make('email')
                                        ->label('البريد الإلكتروني')
                                        ->email()
                                        ->maxLength(255),
                                ]),

                            Section::make('الموقع (AR)')
                                ->schema([
                                    TextInput::make('address_ar')
                                        ->label('العنوان (AR)')
                                        ->maxLength(255),

                                    TextInput::make('location_text')
                                        ->label('وصف الموقع (اختياري)')
                                        ->maxLength(255),
                                ]),
                        ]),

                ])
                ->columnSpanFull(),

        ]);
    }
}
