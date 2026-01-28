<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Session;
use Auth;

class isAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (
            Session::has('RouletteCasinoAdmin*%') &&
            Auth::guard('admin')->check() &&
            Auth::guard('admin')->user()->status === 'active'
        ) {
            return $next($request);
        }

        Auth::guard('admin')->logout();
        Session::flush();

        return redirect('/');
    }
}
