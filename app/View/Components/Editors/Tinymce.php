<?php

namespace App\View\Components\Editors;

use Illuminate\View\Component;

class Tinymce extends Component
{
    public $selector, $mode;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($selector = ".editor", $mode = "full_featured")
    {
        $this->selector = $selector;
        $this->mode = $mode;

    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('components.editors.Tinymce');
    }
}
