<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckBan
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // dd(\Auth::user());
        if (!is_null(\Auth::user())) {
            if(\Auth::user()->ban == 1){
                 \Auth::logout();
                
             }
         }
        return $next($request);
    }
}
