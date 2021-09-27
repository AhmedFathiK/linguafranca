<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(User $user)
    {
        try {
            $site_settings = SiteSetting::first();
            if ($user->role_id == $site_settings->students_role_id) {
                return view("students.profile");
            } else {
                return view("teachers.profile");
            }
        } catch (\Throwable $th) {
            //throw $th;
            return abort(405);
        }
    }
}
