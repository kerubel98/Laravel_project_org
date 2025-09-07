<?php

namespace App\View\Components\utility\alpin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DisplayContent extends Component
{
    /**
     * Create a new component instance.
     */
    public $tab;
    public $dataVariable;
    public function __construct($tab=null, $dataVariable=null)
    {
        $this->tab = $tab;
        $this->dataVariable = $dataVariable;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.utility.alpin.display-content');
    }
}
