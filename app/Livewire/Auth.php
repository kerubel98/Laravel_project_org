<?php

namespace App\Livewire;

use Livewire\Component;

class Auth extends Component
{
    public $showRegister = false;

    public function showRegisterForm()
    {
        $this->showRegister = true;
    }

    public function showLoginForm()
    {
        $this->showRegister = false;
    }

    public function render()
    {
        return view('livewire.auth');
    }
}
