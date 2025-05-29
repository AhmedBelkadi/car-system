<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ServicesSection extends Component
{
    public $title;
    public $subtitle;
    public $services;

    public function __construct($title = 'Our Services', $subtitle = '02', $services = [])
    {
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->services = $services;
    }

    public function render(): View|Closure|string
    {
        return view('user.components.services-section');
    }
}
