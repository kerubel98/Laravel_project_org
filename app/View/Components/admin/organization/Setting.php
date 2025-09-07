<?php

namespace App\View\Components\admin\organization;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Setting extends Component
{
    /**
     * Create a new component instance.
     */
    public $link;
    public $name;
    public $dataVariable;
    public $buttonList;
    public $defaultButton;
    public function __construct($link = [], $name = null, $dataVariable = null, $buttonList = [], $defaultButton = null)
    {
        $this->link = $link;
        $this->name = $name;
        $this->dataVariable = $dataVariable;
        $this->buttonList = $buttonList;
        $this->defaultButton = $defaultButton;
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.setting');
    }
}
