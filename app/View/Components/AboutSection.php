<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AboutSection extends Component
{
    public $title;
    public $subtitle;
    public $image;
    public $description;
    public $features;

    public function __construct($title, $subtitle, $image, $description, $features = [])
    {
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->image = $image;
        $this->description = $description;
        $this->features = $features;
    }

    public function render(): View|Closure|string
    {
        return view('user.components.about-section');
    }
}
