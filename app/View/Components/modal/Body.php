<?php

namespace App\View\Components\modal;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Body extends Component
{
    /**
     * Create a new component instance.
     */
    public $id;
    public $hide;
    public $attributes;
    public function __construct($hide='extralarge-modal', $id='extralarge-modal', $attributes = [])
    {
        $this->hide = $hide;
        $this->id = $id;
        $this->attributes = $attributes;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.modal.body');
    }
}
