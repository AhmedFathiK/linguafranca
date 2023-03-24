<?php

namespace App\View\Components\CP\Main;

use App\Models\Branch;
use App\Models\SiteSetting;
use App\Models\User;
use Hamcrest\Arrays\IsArray;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public $site_settings;
    public $logged_user;
    public $branches;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->site_settings    = SiteSetting::first();
        $this->logged_user      = User::with("role:id,name")->find(session()->get("user"));
        if($this->logged_user){
            if($this->logged_user->suspended == 1){
                redirect(route("logout"));
            }
        }
        
        $this->branches = Branch::whereIn("id", $this->logged_user->switchable_branches)->get();
        foreach ($this->branches as $branch) {
            if($branch->id == session()->get("used_branch")){
                $branch->selected = true;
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
        $hasAbility = hasAbility(
            [
            "use_cp",
            "view_users",
            "suspend_users",
            "view_roles",
            "view_all_invoices",
            "view_daily_financial_report",
            "view_expenses",
            "view_receipts",
            "view_receipts_user_created",
            "view_vouchers",
            "view_courses",
            "view_groups",
            "view_groups_attendance",
            "view_groups_timetable",
            "view_certificates",
            "view_dictionaries",
            "view_questions",
            "view_quizzes",
            "view_books",
            "update_site_settings",
            "view_leads"
            ],
            "get_all"
        );
        return view('components.cp.main.sidebar', compact("hasAbility"));
    }
}
