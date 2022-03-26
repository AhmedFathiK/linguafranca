<?php

namespace App\View\Components\CP\Main;

use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\View\Component;

class MainHeader extends Component
{
    public $logged_user;
    public $locales;
    public $current_user_locale;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->locales = [
            'en' => "English",
            'ar' => "Arabic"
        ];
        $this->logged_user      = User::with("role:id,name")->with("notifications")->find(session()->get("user"));
        $this->current_user_locale = [
            'slug' => $this->logged_user->locale,
            'name' =>$this->locales[$this->logged_user->locale]
        ];
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        if (App::isLocale('ar')){
            return view('components.cp.main.main-header-rtl');
        }

        return view('components.cp.main.main-header');
    }
}
