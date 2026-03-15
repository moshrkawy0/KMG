<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\SettingResource;
use App\Models\Setting;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return array_merge($data, [
            // Colors
            'primary_color'   => $settings['primary_color']   ?? '#1B6B6B',
            'secondary_color' => $settings['secondary_color'] ?? '#145555',

            // Contact
            'site_email'      => $settings['site_email']      ?? '',
            'site_phone'      => $settings['site_phone']      ?? '',
            'whatsapp_number' => $settings['whatsapp_number'] ?? '',
            'site_address'    => $settings['site_address']    ?? '',

            // Social
            'facebook_url'    => $settings['facebook_url']    ?? '',
            'instagram_url'   => $settings['instagram_url']   ?? '',

            // Hero (video)
            'hero_video_type' => $settings['hero_video_type'] ?? 'none',
            'hero_video_url'  => $settings['hero_video_url']  ?? '',
            'hero_video_path' => isset($settings['hero_video_path']) ? [$settings['hero_video_path']] : [],

            // Hero content EN/AR
            'hero_title_en'      => $settings['hero_title_en']      ?? '',
            'hero_title_ar'      => $settings['hero_title_ar']      ?? '',
            'hero_subtitle_en'   => $settings['hero_subtitle_en']   ?? '',
            'hero_subtitle_ar'   => $settings['hero_subtitle_ar']   ?? '',

            // Header
            'header_logo'          => isset($settings['header_logo']) ? [$settings['header_logo']] : [],
            'header_tagline_en'    => $settings['header_tagline_en']  ?? '',
            'header_tagline_ar'    => $settings['header_tagline_ar']  ?? '',
            'header_bg_scrolled'   => $settings['header_bg_scrolled'] ?? '#ffffff',
            'header_text_scrolled' => $settings['header_text_scrolled'] ?? '#0a1a1a',
            'header_bg_default'    => $settings['header_bg_default']  ?? 'transparent',
            'header_accent_color'  => $settings['header_accent_color'] ?? '#C9A96E',

            // SEO EN/AR
            'meta_title_en'        => $settings['meta_title_en']        ?? '',
            'meta_title_ar'        => $settings['meta_title_ar']        ?? '',
            'meta_description_en'  => $settings['meta_description_en']  ?? '',
            'meta_description_ar'  => $settings['meta_description_ar']  ?? '',
            'meta_keywords'        => $settings['meta_keywords']        ?? '',
        ]);
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $skip = ['id', 'key', 'value', 'group', 'created_at', 'updated_at'];

        foreach ($data as $key => $value) {
            if (in_array($key, $skip, true)) {
                continue;
            }

            if (is_array($value)) {
                // في حالات الـ FileUpload بنخزن مسار أول ملف بس
                $value = $value[0] ?? null;
            }

            $group = match (true) {
                str_starts_with($key, 'hero_')                              => 'hero',
                str_starts_with($key, 'meta_')                              => 'seo',
                in_array($key, ['facebook_url', 'instagram_url'], true)     => 'social',
                in_array($key, ['site_email', 'site_phone',
                                'whatsapp_number', 'site_address'], true)   => 'contact',
                str_starts_with($key, 'header_')                            => 'header',
                default                                                     => 'general',
            };

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group],
            );
        }

        Notification::make()
            ->title('✅ Settings saved successfully!')
            ->success()
            ->send();

        return $record;
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getNavigationUrl();
    }
}
