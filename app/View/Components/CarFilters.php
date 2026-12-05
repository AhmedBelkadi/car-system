<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CarFilters extends Component
{
    public $categories;
    public $brands;

    public function __construct($categories = [], $brands = [])
    {
        $this->categories = $categories;
        $this->brands = $brands;
    }

    public function render()
    {
        return view('user.components.car-filters');
    }
} 