<?php

namespace App\Livewire\Admin\Utility\Menu;

use Livewire\Component;

class MenuButton extends Component
{
    public $id = '';
    public $toggle= '';
    public $distance = 10;
    public $skidding = 50;
    public $position = 0;
    public $buttonIcon;
    public $image;

    public function mount($id, $toggle, $distance=20, $skidding=-60, $position='bottom', $image=null, $buttonIcon=null )
    {
        $this->id = $id;
        $this->toggle = $toggle;
        $this->distance = $distance;
        $this->skidding = $skidding;
        $this->position = $position;
        $this->buttonIcon = $buttonIcon;
        $this->image = $image;

    }

    public function toggleMenu()
    {
        $this->dispatch('toggleMenu', toggleId: $this->toggle);
    }

    public function render()
    {
        return view('livewire.admin.utility.menu.menu-button');
    }
}
