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
        $SiteSetting = new SiteSetting;
        $SiteSetting->name          =   "Lingua Franca";
        $SiteSetting->description   =   "Make fun Learning Languages Online";
        $SiteSetting->allow_register   =   "0";
        $SiteSetting->instructors_role_id   =   "2";
        $SiteSetting->students_role_id   =   "3";
        $SiteSetting->leads_role_id   =   "4";
        $SiteSetting->change_group_price   =   "0";
        $SiteSetting->change_level_price   =   "0";
        $SiteSetting->postpone_price   =   "0";
        $SiteSetting->save();

    }
}
