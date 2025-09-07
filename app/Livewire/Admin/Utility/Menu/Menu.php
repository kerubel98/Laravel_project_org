<?php

namespace App\Livewire\Admin\Utility\Menu;

use Livewire\Component;

class Menu extends Component
{
    public $id;
    public $toggle;
    public $menus;
    public $manuIcon;
    public $image;

    public function mount($id = 'dropdownMenu', $toggle = 'dropdownDot', $menus = [], $manuIcon = '', $image = '')
    {
        $this->id = $id;
        $this->toggle = $toggle;
        $this->menus = $menus;
        $this->manuIcon = $manuIcon;
        $this->image = $image;
    }

    public function render()
    {
        return view('livewire.admin.utility.menu.menu');
    }
}
