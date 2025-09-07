<?php

namespace App\View\Components\admin\organization\setting;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MailBoxSetting extends Component
{
    /**
     * Create a new component instance.
     */
    public $users;
    public $org;
    public function __construct($users = [], $org = [])
    {
        $this->users = $users;
        $this->org = $org;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.setting.mailbox-setting');
    }
}
