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
        $users = User::count();
        if($users == 0){
            $SuperAdmin = new User;
            $SuperAdmin->first_name                     = "Ahmed";
            $SuperAdmin->surname                        = "Fathi";
            $SuperAdmin->password                       = Hash::make("12345678");
            $SuperAdmin->email                          = "e.elghamed@gmail.com";
            $SuperAdmin->role_id                        = "1";
            $SuperAdmin->phone1                         = "01023734461";
            $SuperAdmin->phone2                         = "01023734462";
            $SuperAdmin->address                        = "AL Mansoura";
            $SuperAdmin->university                     = "Al mansoura";
            $SuperAdmin->faculty                        = "Arts";
            $SuperAdmin->national_id                    = "01023734461";
            $SuperAdmin->avatar                         = "/public/assets/img/faces/" . rand(1, 434) . ".png";
            $SuperAdmin->locale                         = "en";
            $SuperAdmin->switchable_branches            = '["1"]';
            $SuperAdmin->used_branch                    = '1';
            $SuperAdmin->points                         = '0';
            $SuperAdmin->suspended                      = "0";
            $SuperAdmin->availability                   = "0";
            $SuperAdmin->creator_id                     = "1";
            $SuperAdmin->updated_by                     = "1";
            $SuperAdmin->save();
        }
    }
}
