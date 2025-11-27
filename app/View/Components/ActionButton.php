<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ActionButton extends Component
{
    public $color;
    public $icon;
    /**
     * Create a new component instance.
     */
    public function __construct(public string $href,public string $type )
    {
        //
    if ($type == "create") {
        # code...
        $this->color= "success";
        $this->icon = '<i class="fe fe-plus fe-16 mr-1"></i>'.  __('keywords.add_new') ;
        
        } elseif ($type == "edit") {
            # code...
            $this->color="primary";
            $this->icon = '<i class="fe fe-edit fe-16"></i>';
        }
        elseif ($type == "show") {
            # code...
            $this->color="warning";
            $this->icon = ' <i class="fe fe-eye fe-16"></i>';
        }
   
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.action-button');
    }
}
