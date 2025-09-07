<?php

namespace App\View\Components\admin\organization;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HeaderOpen extends Component
{
    /**
     * Create a new component instance.
     */
    public $headerButtons;
    public $dataVariable;
    public $defaultButton;
    public $organization;
    public function __construct($headerButtons=[], $dataVariable=null, $defaultButton=null, $organization=null)
    {
        $this->headerButtons = $headerButtons;
        $this->dataVariable = $dataVariable;
        $this->defaultButton = $defaultButton;
        $this->organization = $organization;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.header-open');
    }
}
