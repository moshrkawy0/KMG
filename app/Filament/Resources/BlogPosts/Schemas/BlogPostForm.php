<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Tabs::make('Blog')
                ->tabs([

                    // ====================
                    // Tab 1 — Content
                    // ====================
                    Tab::make('Content')
                        ->icon('heroicon-o-document-text')
                        ->schema([

                            Section::make('Basic Info')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('title_en')
                                        ->label('Title (EN)')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function ($state, callable $set) {
                                            $set('slug', Str::slug($state));
                                        }),

                                    TextInput::make('title_ar')
                                        ->label('Title (AR)')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('slug')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->helperText('Auto-generated from English title')
                                        ->columnSpanFull(),

                                    Textarea::make('excerpt_en')
                                        ->label('Short summary (EN)')
                                        ->rows(3)
                                        ->maxLength(300),

                                    Textarea::make('excerpt_ar')
                                        ->label('Short summary (AR)')
                                        ->rows(3)
                                        ->maxLength(300),
                                ]),

                            Section::make('Body')
                                ->schema([
                                    RichEditor::make('body_en')
                                        ->label('Article body (EN)')
                                        ->columnSpanFull()
                                        ->required(),

                                    RichEditor::make('body_ar')
                                        ->label('Article body (AR)')
                                        ->columnSpanFull()
                                        ->required(),
                                ]),
                        ]),

                    // ====================
                    // Tab 2 — Media
                    // ====================
                    Tab::make('Media')
                        ->icon('heroicon-o-photo')
                        ->schema([

                            Section::make('Featured Image')
                                ->schema([
                                    FileUpload::make('featured_image')
                                        ->label('Featured image')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('blog')
                                        ->visibility('public')
                                        ->preserveFilenames()
                                        ->moveFiles()
                                        ->previewable()
                                        ->downloadable()
                                        ->maxSize(4096)
                                        ->acceptedFileTypes(['image/*'])
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    // ====================
                    // Tab 3 — Publishing
                    // ====================
                    Tab::make('Publishing')
                        ->icon('heroicon-o-globe-alt')
                        ->schema([

                            Section::make('Status')
                                ->schema([
                                    Toggle::make('is_published')
                                        ->label('Published')
                                        ->default(false),
                                ]),
                        ]),
                ])
                ->columnSpanFull(),

        ]);
    }
}
