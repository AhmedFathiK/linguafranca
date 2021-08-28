<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class CheckLoggedInUser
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
        if(!in_array(Route::currentRouteName(), ["logout", "login", "main","check.login","site.browse.courses"])){
            if (!session()->has('user')){
                return redirect('logout');
            }else{
                $user = User::find(session()->get('user'));
                if($user->suspended == 1){
                    return redirect('logout');
                }
            }
        }
        return $next($request);
    }
}
