<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class OptimizeApplication extends Command
{
    protected $signature = 'app:optimize';
    protected $description = 'Optimize the application for better performance';

    public function handle()
    {
        $this->info('Optimizing application...');

        // Clear all caches first
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        
        // Generate caches
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        
        // Generate sitemap
        Artisan::call('sitemap:generate');

        // Optimize Composer's autoloader
        exec('composer install --optimize-autoloader --no-dev');

        $this->info('Application has been optimized!');
        $this->info('Remember to run this command after each deployment.');
    }
} 