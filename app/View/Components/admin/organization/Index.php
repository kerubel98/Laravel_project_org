<?php

namespace App\View\Components\admin\organization;

use App\Models\Organization;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Index extends Component
{
    /**
     * Create a new component instance.
     */
    public  $organizations;
    public  $user;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->organizations = $this->user
            ? Organization::where('creator_id', $this->user->id)->get()
            : collect();
    }



    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.index', [
            'organizations' => $this->organizations,
        ]);
    }
}
