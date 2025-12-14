<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class StudentAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('student')->check()) {
            return redirect('/student/login')
                   ->with('error', 'Please log in as a student.');
        }

        return $next($request);
    }
}
