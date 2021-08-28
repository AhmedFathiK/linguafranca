<?php

namespace App\View\Components\CP\Main;

use App\Models\SiteSetting;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public $site_settings;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->site_settings = SiteSetting::first();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.cp.main.sidebar');
    }
}
