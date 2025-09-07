<?php

namespace App\View\Components\modal;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Create a new component instance.
     */
    public $target;
    public $toggle;
    public $hide;
    public function __construct($target='extralarge-modal', $toggle='extralarge-modal', $hide='extralarge-modal')
    {
        $this->target = $target;
        $this->toggle = $toggle;
        $this->hide = $hide;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.modal.button');
    }
}
