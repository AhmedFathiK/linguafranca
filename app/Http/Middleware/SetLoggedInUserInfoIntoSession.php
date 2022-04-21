<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class SetLoggedInUserInfoIntoSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(!in_array(Route::currentRouteName(), ["logout", "login","check.login","site.browse.courses"])){
            if(Auth::check()){
                if(Auth::user()->suspended){
                    return redirect('logout');
                }
                if (!session()->has('user')){
                    session()->put('user', Auth::id());
                    session()->put('locale',Auth::user()->locale);
                }
                if (!session()->has('used_branch')){
                    //setting the session for the current selected branch
                    if(Auth::user()->used_branch){
                        session()->put('used_branch',Auth::user()->used_branch);
                    }else{
                        $site_settings = SiteSetting::first();
                        $user = User::find(Auth::id());
                        session()->put('used_branch',$site_settings->default_branch);
                        $user->used_branch = $site_settings->default_branch;
                        $user()->save();
                    }
                }
                
            }else{
                if (session()->has('user')){
                    session()->pull('user');
                }
            }
        }
        return $next($request);
    }
}
