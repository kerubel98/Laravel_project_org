<?php

namespace App\View\Components\utility\link;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HeaderLink extends Component
{
    /**
     * Create a new component instance.
     */
    public $link;
    public $name;
    public function __construct($link, $name)
    {
        $this->name=$name;
        $this->link=$link;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.utility.link.header-link');
    }
}
