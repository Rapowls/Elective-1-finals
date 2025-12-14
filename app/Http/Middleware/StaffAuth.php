<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('staff_logged_in')) {
            return redirect('/portal');
        }

        return $next($request);
    }
}
