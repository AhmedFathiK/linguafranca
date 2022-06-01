<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $branch = new Branch;
        $branch->name = "Online";
        $branch->creator_id = "1";
        $branch->updated_by = "1";
        $branch->save();
    }
}
