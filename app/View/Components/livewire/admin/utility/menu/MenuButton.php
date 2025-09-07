<?php

namespace App\View\Components\livewire\admin\utility\menu;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MenuButton extends Component
{
    /**
     * Create a new component instance.
     */
    public $id;
    public $toggle;
    public $distance;
    public $skidding;
    public $position;
    public $buttonIcon;
    public $image;
    public function __construct($id, $toggle, $distance=20, $skidding=-60, $position='bottom', $image=null, $buttonIcon=null )
    {
        $this->id = $id;
        $this->toggle = $toggle;
        $this->distance = $distance;
        $this->skidding = $skidding;
        $this->position = $position;
        $this->buttonIcon = $buttonIcon;
        $this->image = $image;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.livewire.admin.utility.menu.menu-button');
    }
}
