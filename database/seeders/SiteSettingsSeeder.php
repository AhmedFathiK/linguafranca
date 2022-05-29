<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $SiteSetting = SiteSetting::count();
        if($SiteSetting == 0){
            $SiteSetting = new SiteSetting;
            $SiteSetting->name                              =   "Lingua Franca";
            $SiteSetting->description                       =   "Make fun Learning Languages Online";
            $SiteSetting->allow_register                    =   "0";
            $SiteSetting->instructors_role_id               =   "2";
            $SiteSetting->sales_employees_role_id           =   "3";
            $SiteSetting->students_role_id                  =   "4";
            $SiteSetting->change_group_price                =   "0";
            $SiteSetting->change_level_price                =   "0";
            $SiteSetting->day_postpone_price                =   "0";
            $SiteSetting->rejoin_course_price               =   "0";
            $SiteSetting->action_after_postpone             =   "expel";
            $SiteSetting->post_postpone_action_deadline     =   "0";
            $SiteSetting->save();
        }
    }
}
