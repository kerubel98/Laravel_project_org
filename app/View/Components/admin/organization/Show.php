<?php

namespace App\View\Components\admin\organization;

use App\Models\Organization;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Show extends Component
{
    /**
     * Create a new component instance.
     */
    public $organization;
    public $navigations;
    public $users;
    public function __construct(Organization $organization = null, $navigations = [], $users = null)
    {
        $this->organization = $organization;
        $this->navigations = $navigations;
        $this->users = $users;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.show');
    }
}
