<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PagesTableSeeder extends Seeder
{
    public function run()
    {
        $pages = [
            [
                'slug' => 'about',
                'title' => 'About Us',
                'banner_title' => 'Welcome To Royal Cars',
                'banner_description' => 'Your Premier Car Rental Service Provider',
                'main_content' => 'We are a leading car rental service provider committed to delivering exceptional service and quality vehicles to our customers. With years of experience in the industry, we understand the importance of reliable transportation and strive to meet all your car rental needs.',
                'sections' => [
                    [
                        'title' => 'Our Mission',
                        'description' => 'To provide convenient, affordable, and reliable car rental solutions while ensuring customer satisfaction through excellent service and well-maintained vehicles.'
                    ],
                    [
                        'title' => 'Why Choose Us?',
                        'description' => "• Wide selection of quality vehicles\n• Competitive pricing\n• 24/7 customer support\n• Flexible rental terms\n• Convenient pickup and drop-off locations"
                    ],
                    [
                        'title' => 'Our Commitment',
                        'description' => 'We are committed to providing you with the best possible car rental experience, from the moment you make your reservation until you return your vehicle.'
                    ]
                ],
                'meta_title' => 'About Us - Your Trusted Car Rental Service',
                'meta_description' => 'Learn about our car rental service, our mission, and why customers choose us for their transportation needs.',
                'is_active' => true
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact Us',
                'banner_title' => 'Get in Touch',
                'banner_description' => 'We\'re here to help with all your car rental needs',
                'main_content' => 'Have questions about our services? Need assistance with your rental? Our friendly team is here to help! Reach out to us using any of the methods below or fill out the contact form.',
                'contact_info' => [
                    'address' => '123 Street, New York, USA',
                    'phone' => '+012 345 67890',
                    'email' => 'info@example.com',
                    'hours' => "Monday - Friday: 8:00 AM - 6:00 PM\nSaturday: 9:00 AM - 4:00 PM\nSunday: Closed"
                ],
                'meta_title' => 'Contact Us - We\'re Here to Help',
                'meta_description' => 'Contact our car rental service for inquiries, support, or assistance. We\'re here to help you with all your car rental needs.',
                'is_active' => true
            ],
            [
                'slug' => 'services',
                'title' => 'Our Services',
                'banner_title' => 'Car Rental Services',
                'banner_description' => 'Comprehensive car rental solutions for all your needs',
                'main_content' => 'Discover our wide range of car rental services designed to meet your transportation needs. Whether you\'re traveling for business or leisure, we have the perfect solution for you.',
                'sections' => [
                    [
                        'title' => 'Standard Car Rental',
                        'description' => 'Choose from our wide selection of well-maintained vehicles for your daily transportation needs. Whether it\'s for business or leisure, we have the perfect car for you.'
                    ],
                    [
                        'title' => 'Long-term Rental',
                        'description' => 'Planning an extended stay? Our long-term rental options offer great value and flexibility for rentals lasting 30 days or more.'
                    ],
                    [
                        'title' => 'Airport Pickup & Drop-off',
                        'description' => 'Convenient airport service available. We\'ll have your car ready when you land and offer easy drop-off before your flight.'
                    ],
                    [
                        'title' => '24/7 Roadside Assistance',
                        'description' => 'Travel with peace of mind knowing that our roadside assistance team is available 24/7 to help you with any issues.'
                    ]
                ],
                'meta_title' => 'Our Services - Comprehensive Car Rental Solutions',
                'meta_description' => 'Explore our range of car rental services including standard rentals, long-term options, airport services, and 24/7 roadside assistance.',
                'is_active' => true
            ]
        ];

        foreach ($pages as $page) {
            Page::create($page);
        }
    }
} 