<?php

namespace App\View\Components\utility;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class OrganizationCard extends Component
{
    /**
     * Create a new component instance.
     */
    public $name;
    public $id;
    public $toggle;
    public function __construct($name=null, $id=null, $toggle=null)
    {
        $this->name = $name;
        $this->id = $id;
        $this->toggle = $toggle;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.utility.organization-card');
    }
}
