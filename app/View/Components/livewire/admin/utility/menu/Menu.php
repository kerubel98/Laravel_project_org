<?php

namespace App\View\Components\livewire\admin\utility\menu;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Menu extends Component
{
    /**
     * Create a new component instance.
     */
    public $id;
    public $toggle;
    public $menus;
    public $menuIcon;
    public $image;
    public $distance;
    public $skidding;
    public $position;
    public $listStyle;
    public $itemStyle;

    /**
     * @param $id
     * @param $toggle
     * @param $menus
     * @param $menuIcon
     * @param $image
     * @param $distance
     * @param $skidding
     * @param $position
     * @param $listStyle
     * @param $itemStyle
     */
    public function __construct(
        $id = 'dropdownMenu',
        $toggle = 'dropdownDot',
        $menus = [], $menuIcon = '',
        $image = '', $distance = null,
        $skidding = null, $position = null,
        $listStyle = null, $itemStyle = null
    )
    {
        $this->id = $id;
        $this->toggle = $toggle;
        $this->menus = $menus;
        $this->menuIcon = $menuIcon;
        $this->image = $image;
        $this->distance = $distance;
        $this->skidding = $skidding;
        $this->position = $position;
        $this->listStyle = $listStyle;
        $this->itemStyle = $itemStyle;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.livewire.admin.utility.menu.menu');
    }
}
