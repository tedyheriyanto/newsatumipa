<?php

namespace App\View\Components\Widgets;

use Illuminate\View\Component;

class Breadcumb extends Component
{
    public array $titles;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(array $titles){
        $this->titles = $titles;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.widgets.breadcumb');
    }
}
