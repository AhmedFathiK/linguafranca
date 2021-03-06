<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UseCP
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
        if (!session()->has('user')){
            return redirect('login');
        }
        if (!hasAbility('use_cp')){
            abort(404);
        }
        return $next($request);
    }
}
