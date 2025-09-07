<?php

namespace App\View\Components\admin\organization\setting;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class UserSetting extends Component
{
    /**
     * Create a new component instance.
     */
    public $users;
    public $owners;
    public function __construct($users = [], $owners = [])
    {
        $this->users = $users;
        $this->owners = $owners;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.setting.user-setting');
    }
}
