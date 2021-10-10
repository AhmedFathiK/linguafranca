<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function profile(User $user)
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

    /**
     * change Locale depending on user's settings
     */
    public function changeLocale($locale)
    {
        $validLocale = in_array($locale, ['en', 'ar']);
        if ($validLocale) {
            app()->setLocale($locale);
            session()->put('locale', $locale);
            DB::table('users')
            ->where('id', session()->get("user"))
            ->update(['locale' => $locale]);
            return redirect()->back();
        }
        return back();
    }
}
