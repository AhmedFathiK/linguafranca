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
        $hasAbility = hasAbility(
            [
            "view_users",
            "suspend_users",
            "view_roles",
            "view_all_invoices",
            "view_daily_finantial_report",
            "view_all_receipts",
            "view_receipts_user_created",
            "view_vouchers",
            "view_courses",
            "view_groups",
            "view_groups_attendance",
            "view_dictionaries",
            "view_questions",
            "view_quizzes",
            "view_books",
            "update_site_settings"
            ],
            "get_all"
        );
        return view('components.cp.main.sidebar', compact("hasAbility"));
    }
}
