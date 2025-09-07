<?php

namespace App\View\Components\livewire\admin\utility\menu;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MenuList extends Component
{
    /**
     * Create a new component instance.
     */
    public $id;
    public $menus;
    public $listStyle;
    public function __construct($id=null, $menus = [], $listStyle = null)
    {
        $this->id = $id;
        $this->menus = $menus;
        $this->listStyle = $listStyle;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.livewire.admin.utility.menu.menu-list');
    }
}
