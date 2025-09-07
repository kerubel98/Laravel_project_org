<?php

namespace App\Livewire\Admin\Utility\Menu;

use Livewire\Component;

class MenuList extends Component
{
    public $id = '';
    public $menus = [];

    public function mount($menus = [], $id = '')
    {
        $this->menus = $menus;
        $this->id = $id;
    }

    public function render()
    {
        return view('livewire.admin.utility.menu.menu-list');
    }
}
