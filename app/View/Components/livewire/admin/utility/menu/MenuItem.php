<?php

namespace App\View\Components\livewire\admin\utility\menu;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MenuItem extends Component
{
    /**
     * Create a new component instance.
     */
    public $href;
    public $name;
    public $icon;
    public $itemStyle;
    public function __construct($href = '#', $name = '', $icon = '', $itemStyle = null)
    {
        $this->href = $href;
        $this->name = $name;
        $this->icon = $icon;
        $this->itemStyle = $itemStyle;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.livewire.admin.utility.menu.menu-item');
    }
}
