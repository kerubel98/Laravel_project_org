<?php


namespace App\Livewire;
use Livewire\Component;

class AuthLogin extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;
    public $emailSubmitted = false;
    public $emailToDisplay = '';
    public $buttontext = 'Next';

    public $password_confirmation = '';

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];
    public function submitEmail()
    {
        $this->validate(['email' => 'required|email']);
        $this->emailToDisplay = $this->email;
        $this->emailSubmitted = true;
    }
    public function buttontext(){
        $this->buttontext = 'Next';
    }

    public function login()
    {
        $this->validate();
        if (auth()->attempt([
            'email' => $this->email,
            'password' => $this->password
        ], $this->remember)) {
            return redirect()->intended('/home');
        }
        $this->addError('email', 'Invalid credentials');
    }


    public function render()
    {

        return view('livewire.auth-login');
    }
}
