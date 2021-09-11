<?php

namespace App\View\Components\site\main;

use App\Models\User;
use Illuminate\View\Component;

class Navbar extends Component
{
    public $logged_user;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->logged_user      = User::find(session()->get("user"));
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $user    =   $this->logged_user;
        return view('components.site.main.navbar', compact("user"));
    }
}
