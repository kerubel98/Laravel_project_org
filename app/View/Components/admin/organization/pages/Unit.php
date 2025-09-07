<?php

namespace App\View\Components\admin\organization\pages;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Unit extends Component
{
    /**
     * Create a new component instance.
     */
    public $units;
    public function __construct($units = [])
    {
        $this->units = $units;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.pages.unit');
    }
}
