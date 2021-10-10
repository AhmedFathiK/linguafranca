<?php

namespace App\Http\Middleware;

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
            }else{
                if (session()->has('user')){
                    session()->pull('user');
                }
            }
        }
        return $next($request);
    }
}
