<?php

use App\Http\Middleware\AuthPermission;
use App\Http\Middleware\RedirectIfAuthenticatedUser;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', 'auth', 'auth.session', 'auto.permission'])->group([base_path('routes/backend.php')]);
        },
    )

    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['redirect.authenticated' => RedirectIfAuthenticatedUser::class, 'auto.permission' => AuthPermission::class]);

        $middleware->appendToGroup('web', SetLocale::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
