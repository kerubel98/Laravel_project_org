<?php

namespace App\Livewire\Admin\Utility\Menu;

use Livewire\Component;

class MenuItem extends Component
{
    public $href;
    public $name;
    public $icon;

    public function mount($href = '#', $name = '', $icon = '')
    {
        $this->href = $href;
        $this->name = $name;
        $this->icon = $icon;
    }
    public function render()
    {
        return view('livewire.admin.utility.menu.menu-item');
    }
}
