<?php

namespace App\View\Components\admin\organization\setting;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class OrganizationSetting extends Component
{
    /**
     * Create a new component instance.
     */
    public $organization;
    public function __construct($organization = null)
    {
        $this->organization = $organization;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.setting.organization-setting');
    }
}
