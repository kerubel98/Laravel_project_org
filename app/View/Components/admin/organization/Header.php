<?php

namespace App\View\Components\admin\organization;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Header extends Component
{
    /**
     * Create a new component instance.
     */
    public $name;
    public $navigations;
    public function __construct($name=null, $navigations=[])
    {
        $this->name = $name;
        $this->navigations = $navigations;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.header');
    }
}
