<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TeamSection extends Component
{
    public $members;

    public function __construct($members)
    {
        $this->members = $members;
    }

    public function render()
    {
        return view('user.components.team-section');
    }
}
