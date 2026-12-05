<?php

namespace App\Services;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\JsonLd;
use App\Models\Car;
use App\Models\Post;    

class SeoService
{
    public function setDefaultSeo()
    {
        SEOMeta::setTitle('Car Rental System - Find Your Perfect Ride');
        SEOMeta::setDescription('Discover our wide range of vehicles for rent. From luxury cars to economy vehicles, we have the perfect car for your needs.');
        SEOMeta::setCanonical(url()->current());
        SEOMeta::addKeyword(['car rental', 'vehicle rental', 'rent a car', 'car hire']);

        OpenGraph::setTitle('Car Rental System - Find Your Perfect Ride');
        OpenGraph::setDescription('Discover our wide range of vehicles for rent. From luxury cars to economy vehicles, we have the perfect car for your needs.');
        OpenGraph::setUrl(url()->current());
        OpenGraph::setSiteName('Car Rental System');
        OpenGraph::addProperty('type', 'website');

        JsonLd::setTitle('Car Rental System - Find Your Perfect Ride');
        JsonLd::setDescription('Discover our wide range of vehicles for rent. From luxury cars to economy vehicles, we have the perfect car for your needs.');
        JsonLd::setType('WebSite');
    }

    public function setCarSeo(Car $car)
    {
        $title = "{$car->brand} {$car->model} {$car->year} - Car Rental";
        $description = "Rent the {$car->brand} {$car->model} {$car->year}. {$car->transmission} transmission, {$car->fuel_type} engine. Available for just $" . number_format($car->daily_rate, 2) . " per day.";
        
        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('cars.show', $car->slug));
        SEOMeta::addKeyword([
            $car->brand,
            $car->model,
            'car rental',
            $car->transmission,
            $car->fuel_type,
            'rent a car'
        ]);

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('cars.show', $car->slug));
        OpenGraph::setSiteName('Car Rental System');
        OpenGraph::addProperty('type', 'product');
        
        // Add car image if available
        if ($car->primaryImage) {
            OpenGraph::addImage(asset($car->primaryImage->path));
        }

        JsonLd::setType('Product');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        
        if ($car->primaryImage) {
            JsonLd::addImage(asset($car->primaryImage->path));
        }

        JsonLd::addValue('offers', [
            '@type' => 'Offer',
            'price' => number_format($car->daily_rate, 2),
            'priceCurrency' => 'USD',
            'availability' => $car->status === 'available' ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'priceValidUntil' => now()->addYear()->format('Y-m-d'),
        ]);
    }

    public function setAboutSeo()
    {
        SEOMeta::setTitle('About Us - Car Rental System');
        SEOMeta::setDescription('Learn about our car rental company, our mission, and our commitment to providing quality vehicles and exceptional service.');
        SEOMeta::setCanonical(route('about.index'));
        SEOMeta::addKeyword(['about us', 'car rental company', 'rental services', 'our mission']);

        OpenGraph::setTitle('About Us - Car Rental System');
        OpenGraph::setDescription('Learn about our car rental company, our mission, and our commitment to providing quality vehicles and exceptional service.');
        OpenGraph::setUrl(route('about.index'));
        OpenGraph::setSiteName('Car Rental System');
        OpenGraph::addProperty('type', 'website');

        JsonLd::setType('Organization');
        JsonLd::setTitle('About Us - Car Rental System');
        JsonLd::setDescription('Learn about our car rental company, our mission, and our commitment to providing quality vehicles and exceptional service.');
    }

    public function setContactSeo()
    {
        SEOMeta::setTitle('Contact Us - Car Rental System');
        SEOMeta::setDescription('Get in touch with our car rental team. We\'re here to help with your vehicle rental needs and answer any questions.');
        SEOMeta::setCanonical(route('contact.index'));
        SEOMeta::addKeyword(['contact us', 'car rental support', 'customer service', 'get in touch']);

        OpenGraph::setTitle('Contact Us - Car Rental System');
        OpenGraph::setDescription('Get in touch with our car rental team. We\'re here to help with your vehicle rental needs and answer any questions.');
        OpenGraph::setUrl(route('contact.index'));
        OpenGraph::setSiteName('Car Rental System');
        OpenGraph::addProperty('type', 'website');

        JsonLd::setType('ContactPage');
        JsonLd::setTitle('Contact Us - Car Rental System');
        JsonLd::setDescription('Get in touch with our car rental team. We\'re here to help with your vehicle rental needs and answer any questions.');
    }

    public function setBlogPostSeo(Post $post)
    {
        $title = "{$post->title} - Car Rental";
        $description = $post->excerpt;
        
        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('blog.show', $post->slug));
        SEOMeta::addKeyword([
            $post->title,
            $post->excerpt,
            'blog',
            'car rental',
            'rent a car'
        ]);

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('blog.show', $post->slug));
        OpenGraph::setSiteName('Car Rental System');
        OpenGraph::addProperty('type', 'product');
        
        // Add car image if available
        if ($post->image) {
            OpenGraph::addImage(asset($post->image));
        }

        JsonLd::setType('Product');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        
        if ($post->image) {
            JsonLd::addImage(asset($post->image));
        }

        JsonLd::addValue('offers', [
            '@type' => 'Offer',
            'priceCurrency' => 'USD',
            'availability' => $post->is_published ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ]);

    }
} 