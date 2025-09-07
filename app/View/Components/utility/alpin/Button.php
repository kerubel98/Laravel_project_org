<?php

namespace App\View\Components\utility\alpin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Create a new component instance.
     */
    public $activeTab;
    public $tabName;
    public $buttonName;
    public $buttonIcon;
    public function __construct($activeTab=null, $tabName=null, $buttonName=null, $buttonIcon=null)
    {
        $this->activeTab = $activeTab;
        $this->tabName = $tabName;
        $this->buttonName = $buttonName;
        $this->buttonIcon = $buttonIcon;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.utility.alpin.button');
    }
}
