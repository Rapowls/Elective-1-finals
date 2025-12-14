<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\StudentAuth;
use App\Http\Middleware\StaffAuth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'student.auth' => StudentAuth::class,
            'staff.auth'   => StaffAuth::class,
        ]);
    })
    ->withExceptions(function ($exceptions) {
        //
    })
    ->create();
