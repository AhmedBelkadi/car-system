<?php

namespace App\Services;

use Spatie\ImageOptimizer\OptimizerChainFactory;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;

class ImageService
{
    protected $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function optimizeAndStore($image, $path, $width = 800)
    {
        // Create optimized image
        $optimizedImage = $this->imageManager->read($image)
            ->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode(new JpegEncoder(80));

        // Store the image
        Storage::put($path, $optimizedImage);

        // Further optimize using spatie/image-optimizer
        $optimizerChain = OptimizerChainFactory::create();
        $optimizerChain->optimize(Storage::path($path));

        return $path;
    }

    public function generateThumbnail($image, $path, $width = 300)
    {
        $thumbnail = $this->imageManager->read($image)
            ->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode(new JpegEncoder(70));

        Storage::put("thumbnails/{$path}", $thumbnail);

        return "thumbnails/{$path}";
    }
} 