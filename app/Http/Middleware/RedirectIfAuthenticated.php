<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle(Request $request, Closure $next, $guard = null)
    {
        //if the user has already authenticated as an admin redirect him to the admin dashboard
        switch ($guard) {
            case 'admin':
                if (Auth::guard($guard)->check()) {
                    return redirect()->route('admin.login');
                }
                break;
                //if the user has authenticated but not an admin redirect him to the dashboard for  web
            default:
                if (Auth::guard($guard)->check()) {
                    return redirect('dashboard');
                }
                break;
        }



        return $next($request);
    }
}
