<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    private function downloadImage(string $url, string $folder, string $filename): ?string
    {
        try {
            $response = Http::timeout(15)->get($url);
            if ($response->successful()) {
                $ext  = 'jpg';
                $path = "{$folder}/{$filename}.{$ext}";
                Storage::disk('public')->put($path, $response->body());
                return $path;
            }
        } catch (\Exception $e) {
            // ignore
        }

        return null;
    }

    public function run(): void
    {
        // ───────────────── Admin User ─────────────────
        User::firstOrCreate(
            ['email' => 'admin@sobek.com'],
            [
                'name'     => 'Sobek Admin',
                'password' => bcrypt('password'),
            ]
        );

        // ───────────────── Settings EN + AR ───────────────────
        $settings = [
            // General
            ['key' => 'site_name',     'value' => 'Sobek',  'group' => 'general'],
            ['key' => 'site_name_en',  'value' => 'Sobek',  'group' => 'general'],
            ['key' => 'site_name_ar',  'value' => 'سوبيك', 'group' => 'general'],

            // Contact
            ['key' => 'site_email',        'value' => 'info@sobek.com',          'group' => 'contact'],
            ['key' => 'site_phone',        'value' => '+20 100 000 0000',        'group' => 'contact'],
            ['key' => 'whatsapp_number',   'value' => '201000000000',            'group' => 'contact'],
            ['key' => 'site_address',      'value' => 'Cairo, Egypt',            'group' => 'contact'],
            ['key' => 'site_address_en',   'value' => 'Cairo, Egypt',            'group' => 'contact'],
            ['key' => 'site_address_ar',   'value' => 'القاهرة، مصر',            'group' => 'contact'],

            // Social
            ['key' => 'facebook_url',      'value' => 'https://facebook.com',    'group' => 'social'],
            ['key' => 'instagram_url',     'value' => 'https://instagram.com',   'group' => 'social'],

            // SEO
            ['key' => 'meta_title',         'value' => 'Sobek — Tractors & Parts', 'group' => 'seo'],
            ['key' => 'meta_description',   'value' => 'Agricultural & Industrial Tractors and Spare Parts', 'group' => 'seo'],
            ['key' => 'meta_title_en',      'value' => 'Sobek — Tractors & Parts', 'group' => 'seo'],
            ['key' => 'meta_description_en','value' => 'Agricultural & Industrial Tractors and Spare Parts', 'group' => 'seo'],
            ['key' => 'meta_title_ar',      'value' => 'سوبيك — جرارات وقطع غيار', 'group' => 'seo'],
            ['key' => 'meta_description_ar','value' => 'جرارات زراعية وصناعية وقطع غيار عالية الجودة',       'group' => 'seo'],

            // Hero (video)
            ['key' => 'hero_video_type',   'value' => 'none',                    'group' => 'hero'],

            // Hero (content EN/AR + default)
            ['key' => 'hero_title',        'value' => 'Welcome to <span class="text-gold-500">Sobek</span>', 'group' => 'hero'],
            ['key' => 'hero_subtitle',     'value' => 'Your trusted source for Agricultural & Industrial Tractors and Spare Parts', 'group' => 'hero'],

            ['key' => 'hero_title_en',     'value' => 'Welcome to <span class="text-gold-500">Sobek</span>', 'group' => 'hero'],
            ['key' => 'hero_subtitle_en',  'value' => 'Your trusted source for Agricultural & Industrial Tractors and Spare Parts', 'group' => 'hero'],

            ['key' => 'hero_title_ar',     'value' => 'مرحباً بك في <span class="text-gold-500">سوبيك</span>', 'group' => 'hero'],
            ['key' => 'hero_subtitle_ar',  'value' => 'مصدر موثوق للجرارات الزراعية والصناعية وقطع الغيار',     'group' => 'hero'],

            // Header
            ['key' => 'header_tagline_en',   'value' => 'Tractors, parts & field solutions', 'group' => 'header'],
            ['key' => 'header_tagline_ar',   'value' => 'جرارات وقطع غيار وحلول للمزارع',     'group' => 'header'],
            ['key' => 'header_bg_scrolled',  'value' => '#ffffff',                            'group' => 'header'],
            ['key' => 'header_text_scrolled','value' => '#0a1a1a',                            'group' => 'header'],
            ['key' => 'header_bg_default',   'value' => 'transparent',                         'group' => 'header'],
            ['key' => 'header_accent_color', 'value' => '#C9A96E',                             'group' => 'header'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        // ───────────────── Products Seeders ─────────────────
        $this->call([
            MicrocareProductSeeder::class,
            ArgosProductSeeder::class,
            BiofarmProductSeeder::class,
            ZieglerProductSeeder::class,
            ApicennaProductSeeder::class,
            OlkarProductSeeder::class,
        ]);
    }
}
