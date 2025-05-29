<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsTableSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'Royal Cars',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Site Name'
            ],
            [
                'key' => 'site_description',
                'value' => 'Your Premier Car Rental Service',
                'group' => 'general',
                'type' => 'textarea',
                'label' => 'Site Description'
            ],
            [
                'key' => 'site_logo',
                'value' => 'assets/img/logo.png',
                'group' => 'general',
                'type' => 'file',
                'label' => 'Site Logo'
            ],
            [
                'key' => 'favicon',
                'value' => 'assets/img/favicon.ico',
                'group' => 'general',
                'type' => 'file',
                'label' => 'Favicon'
            ],

            // Contact Information
            [
                'key' => 'company_address',
                'value' => '123 Street, New York, USA',
                'group' => 'contact',
                'type' => 'text',
                'label' => 'Company Address'
            ],
            [
                'key' => 'company_phone',
                'value' => '+012 345 67890',
                'group' => 'contact',
                'type' => 'text',
                'label' => 'Company Phone'
            ],
            [
                'key' => 'company_email',
                'value' => 'info@example.com',
                'group' => 'contact',
                'type' => 'email',
                'label' => 'Company Email'
            ],
            [
                'key' => 'business_hours',
                'value' => "Monday - Friday: 8:00 AM - 6:00 PM\nSaturday: 9:00 AM - 4:00 PM\nSunday: Closed",
                'group' => 'contact',
                'type' => 'textarea',
                'label' => 'Business Hours'
            ],

            // Social Media Links
            [
                'key' => 'facebook_url',
                'value' => 'https://facebook.com/',
                'group' => 'social',
                'type' => 'url',
                'label' => 'Facebook URL'
            ],
            [
                'key' => 'twitter_url',
                'value' => 'https://twitter.com/',
                'group' => 'social',
                'type' => 'url',
                'label' => 'Twitter URL'
            ],
            [
                'key' => 'instagram_url',
                'value' => 'https://instagram.com/',
                'group' => 'social',
                'type' => 'url',
                'label' => 'Instagram URL'
            ],
            [
                'key' => 'linkedin_url',
                'value' => 'https://linkedin.com/',
                'group' => 'social',
                'type' => 'url',
                'label' => 'LinkedIn URL'
            ],

            // SEO Settings
            [
                'key' => 'meta_title',
                'value' => 'Royal Cars - Car Rental Service',
                'group' => 'seo',
                'type' => 'text',
                'label' => 'Default Meta Title'
            ],
            [
                'key' => 'meta_description',
                'value' => 'Royal Cars offers premium car rental services with a wide selection of vehicles for all your needs.',
                'group' => 'seo',
                'type' => 'textarea',
                'label' => 'Default Meta Description'
            ],
            [
                'key' => 'meta_keywords',
                'value' => 'car rental, luxury cars, vehicle rental, car hire',
                'group' => 'seo',
                'type' => 'text',
                'label' => 'Default Meta Keywords'
            ],

            // Footer Settings
            [
                'key' => 'footer_text',
                'value' => '© 2024 Royal Cars. All rights reserved.',
                'group' => 'footer',
                'type' => 'text',
                'label' => 'Footer Copyright Text'
            ],
            [
                'key' => 'footer_description',
                'value' => 'Royal Cars is your trusted partner for all car rental needs, providing quality vehicles and exceptional service.',
                'group' => 'footer',
                'type' => 'textarea',
                'label' => 'Footer Description'
            ]
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
} 