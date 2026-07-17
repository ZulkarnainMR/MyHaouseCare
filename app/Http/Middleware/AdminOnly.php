<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in and is admin
        if (!Session::has('username')) {
            return redirect('/home')->with('error', 'Sila login dahulu');
        }

        if (Session::get('userlevel') !== 'admin') {
            return redirect('/dashboard')->with('error', 'You are not allowed here');
        }

        return $next($request);
    }
}