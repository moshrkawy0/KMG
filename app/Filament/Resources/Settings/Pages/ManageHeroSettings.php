<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\SettingResource;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;

class ManageHeroSettings extends Page
{
    protected static string $resource = SettingResource::class;

protected string $view = 'filament.resources.settings.pages.manage-hero-settings';
    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        $this->form->fill([
            'hero_video_type' => $settings['hero_video_type'] ?? 'none',
            'hero_video_url'  => $settings['hero_video_url'] ?? '',
            'hero_video_path' => isset($settings['hero_video_path'])
                ? [$settings['hero_video_path']]
                : null,
            'hero_title'      => $settings['hero_title'] ?? '',
            'hero_subtitle'   => $settings['hero_subtitle'] ?? '',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Radio::make('hero_video_type')
                    ->label('Video Type')
                    ->options([
                        'none' => 'No Video',
                        'url'  => 'YouTube / Vimeo URL',
                        'file' => 'Upload File',
                    ])
                    ->default('none')
                    ->live(),

                Forms\Components\TextInput::make('hero_video_url')
                    ->label('Video URL')
                    ->visible(fn ($get) => $get('hero_video_type') === 'url'),

                Forms\Components\FileUpload::make('hero_video_path')
                    ->label('Upload Video')
                    ->disk('public')
                    ->directory('videos')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->acceptedFileTypes(['video/mp4', 'video/webm'])
                    ->visible(fn ($get) => $get('hero_video_type') === 'file'),

                Forms\Components\TextInput::make('hero_title')
                    ->label('Hero Title'),

                Forms\Components\Textarea::make('hero_subtitle')
                    ->label('Hero Subtitle'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {

            if (is_array($value)) {
                $value = $value[0] ?? null;
            }

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'group' => 'hero',
                ]
            );
        }

        Notification::make()
            ->title('Hero settings saved successfully')
            ->success()
            ->send();
    }
}