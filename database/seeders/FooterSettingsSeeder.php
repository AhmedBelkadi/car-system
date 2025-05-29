<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'address', 'value' => '123 Street, Agadir, Morocco'],
            ['key' => 'phone', 'value' => '+212 600 000 000'],
            ['key' => 'email', 'value' => 'info@example.com'],
            ['key' => 'twitter', 'value' => 'https://twitter.com/yourprofile'],
            ['key' => 'facebook', 'value' => 'https://facebook.com/yourpage'],
            ['key' => 'youtube', 'value' => 'https://facebook.com/yourpage'],

            ['key' => 'linkedin', 'value' => 'https://linkedin.com/in/yourprofile'],
            ['key' => 'instagram', 'value' => 'https://instagram.com/yourpage'],
            ['key' => 'site_name', 'value' => 'YourCompany'],
            ['key' => 'designer_name', 'value' => 'HTML Codex'],
            ['key' => 'designer_link', 'value' => 'https://htmlcodex.com'],
            ['key' => 'quick_links_title', 'value' => 'Useful Links'],
            ['key' => 'quick_links', 'value' => json_encode([
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Services', 'url' => '/services'],
                ['label' => 'Contact', 'url' => '/contact'],
            ])],
            ['key' => 'gallery_title', 'value' => 'Gallery'],
            ['key' => 'gallery_images', 'value' => json_encode([
                'img/gallery-1.jpg',
                'img/gallery-2.jpg',
                'img/gallery-3.jpg',
                'img/gallery-4.jpg',
                'img/gallery-5.jpg',
                'img/gallery-6.jpg',
            ])],
            ['key' => 'newsletter_title', 'value' => 'Stay Updated'],
            ['key' => 'newsletter_description', 'value' => 'Sign up to our newsletter for latest updates.'],
            ['key' => 'newsletter_placeholder', 'value' => 'Enter your email'],
            ['key' => 'newsletter_button_text', 'value' => 'Subscribe'],
            ['key' => 'newsletter_action', 'value' => '/subscribe'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
