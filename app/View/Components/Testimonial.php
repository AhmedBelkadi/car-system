<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Testimonial extends Component
{
    public $testimonials;

    public function __construct($testimonials = [])
    {
        $this->testimonials = $testimonials;
    }

    public function render()
    {
        return view('user.components.testimonial');
    }
}
