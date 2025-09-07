<?php

namespace App\View\Components\admin\organization\setting\organization;

use App\Models\Executive;
use App\Models\Organization;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class CeoForm extends Component
{
    /**
     * Create a new component instance.
     */
    public $model;
    public $id;
    public $number_of_departments;
    public $is_enabled;
    public $position;
    public $executive;



    public function __construct($model = null, $id = null, $number_of_departments = 0, $is_enabled = false, $position
    = null, $executive = null)
    {
        $this->model = $model;
        $this->id = $id;
        $this->number_of_departments = $number_of_departments;
        $this->is_enabled = $is_enabled;
        $this->position = $position;
        $this->executive = $executive;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.setting.organization.ceo-form');
    }
}
