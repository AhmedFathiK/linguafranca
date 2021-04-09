<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $SuperAdmin = new User;
        $SuperAdmin->first_name     = "Ahmed";
        $SuperAdmin->surname        = "Fathi";
        $SuperAdmin->password       = Hash::make("12345678");
        $SuperAdmin->email          = "e.elghamed@gmail.com";
        $SuperAdmin->role_id        = "1";
        $SuperAdmin->avatar         = "/public/dist/img/no-image-circle.png";
        $SuperAdmin->language       = "en";
        $SuperAdmin->suspended      = "0";
        $SuperAdmin->availability   = "0";
        $SuperAdmin->save();
    }
}
