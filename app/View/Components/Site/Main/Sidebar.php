<?php

namespace App\View\Components\Site\Main;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public $site_settings;
    public $logged_user;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->site_settings    = SiteSetting::first();
        $this->logged_user      = User::find(session()->get("user"));
        if($this->logged_user){
            if($this->logged_user->suspended == 1){
                redirect(route("logout"));
            }
        }
        
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $site_settings  =   $this->site_settings;
        $user    =   $this->logged_user;
        return view('components.site.main.sidebar', compact("user", "site_settings"));
    }
}
