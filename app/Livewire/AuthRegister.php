<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class AuthRegister extends Component
{
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $emailSubmitted = false;
    public $buttonText = 'Next';
    public $name = '';

    protected $rules = [
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'name' => 'required|min:3|unique:users,username',
    ];

    public function submitEmail()
    {
        $this->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required|min:3|unique:users,username',
        ]);
        $this->emailSubmitted = true;
        $this->buttonText = 'Register';
    }
    public function register()
    {
        $this->validate();
        $user = User::create([
            'email' => $this->email,
            'name' => $this->name,
            'password' => $this->password,
        ]);
        auth()->login($user);
        return redirect()->intended('/dashboard');
    }

    public function render()
    {
        return view('livewire.auth-register');
    }
}
