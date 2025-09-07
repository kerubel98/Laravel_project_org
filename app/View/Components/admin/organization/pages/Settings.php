<?php

namespace App\View\Components\admin\organization\pages;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Settings extends Component
{
    /**
     * Create a new component instance.
     */
    public $organization;
    public $link;
    public $buttonList;
    public $users;
    public $owners;
    public $dataVariable;
    public $defaultButton="user";

    public function __construct($name=null, $link=[], $buttonList=[], $owners=null, $dataVariable="activeTab", $defaultButton="user")
    {
        $this->organization = $name;
        $this->link = $link;
        $this->buttonList = $buttonList;
        $this->users = $owners;
        $this->dataVariable = $dataVariable;
        $this->defaultButton = $defaultButton;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.organization.pages.settings');
    }
}
