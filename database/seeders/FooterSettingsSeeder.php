<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class FooterSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'company_address',
                'value' => '123 Street, Agadir, Morocco',
                'group' => 'contact',
                'type' => 'text',
                'label' => 'Company Address'
            ],
            [
                'key' => 'company_phone',
                'value' => '+212 600 000 000',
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
                'key' => 'twitter_url',
                'value' => 'https://twitter.com/yourprofile',
                'group' => 'social',
                'type' => 'url',
                'label' => 'Twitter URL'
            ],
            [
                'key' => 'facebook_url',
                'value' => 'https://facebook.com/yourpage',
                'group' => 'social',
                'type' => 'url',
                'label' => 'Facebook URL'
            ],
            [
                'key' => 'linkedin_url',
                'value' => 'https://linkedin.com/in/yourprofile',
                'group' => 'social',
                'type' => 'url',
                'label' => 'LinkedIn URL'
            ],
            [
                'key' => 'instagram_url',
                'value' => 'https://instagram.com/yourpage',
                'group' => 'social',
                'type' => 'url',
                'label' => 'Instagram URL'
            ],
            [
                'key' => 'site_name',
                'value' => 'Royal Cars',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Site Name'
            ],
            [
                'key' => 'business_hours',
                'value' => "Monday - Friday: 8:00 AM - 6:00 PM\nSaturday: 9:00 AM - 4:00 PM\nSunday: Closed",
                'group' => 'contact',
                'type' => 'textarea',
                'label' => 'Business Hours'
            ],
            [
                'key' => 'newsletter_description',
                'value' => 'Sign up to our newsletter for latest updates.',
                'group' => 'newsletter',
                'type' => 'textarea',
                'label' => 'Newsletter Description'
            ],
            [
                'key' => 'footer_text',
                'value' => 'All rights reserved.',
                'group' => 'footer',
                'type' => 'text',
                'label' => 'Footer Text'
            ],
            [
                'key' => 'footer_description',
                'value' => 'Your trusted partner for all car rental needs, providing quality vehicles and exceptional service.',
                'group' => 'footer',
                'type' => 'textarea',
                'label' => 'Footer Description'
            ],
            [
                'key' => 'primary_color',
                'value' => '#F77D0A',
                'group' => 'colors',
                'type' => 'color',
                'label' => 'Primary Color'
            ],
            [
                'key' => 'secondary_color',
                'value' => '#2B2E4A',
                'group' => 'colors',
                'type' => 'color',
                'label' => 'Secondary Color'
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
