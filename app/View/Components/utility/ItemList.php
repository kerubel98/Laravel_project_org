<?php

namespace App\View\Components\utility;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ItemList extends Component
{
    /**
     * Create a new component instance.
     */
    public $heading;
    public function __construct($heading=null)
    {
        $this->heading = $heading;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.utility.item-list');
    }
}
