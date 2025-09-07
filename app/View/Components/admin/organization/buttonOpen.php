<?php

namespace App\View\Components\admin\organization;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class buttonOpen extends Component
{
    /**
     * Create a new component instance.
     */
    public $tab;
    public $buttonIcon;

    public $buttonName;
    public function __construct($tab=0, $buttonIcon=null, $buttonName=null)
    {
        $this->tab = $tab;
        $this->buttonIcon = $buttonIcon;
        $this->buttonName = $buttonName;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.button-open');
    }
}
