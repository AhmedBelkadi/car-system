<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RentCarSection extends Component
{
    public $title;
    public $subtitle;
    public $cars;
    public $categories;
    public $brands;

    public function __construct($title = 'Find Your Car', $subtitle = '03', $cars = [], $categories = [], $brands = [])
    {
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->cars = $cars;
        $this->categories = $categories;
        $this->brands = $brands;
    }
    public function render(): View|Closure|string
    {
        return view('user.components.rent-car-section');
    }
}
