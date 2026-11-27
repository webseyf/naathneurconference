<?php

use App\Http\Middleware\AdminAuthenticate;
use App\Http\Middleware\PreventSpamSubmission;
use App\Http\Middleware\RoleAuthorization;
use App\Http\Middleware\SeoStagingProtection;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SeoStagingProtection::class);

        $middleware->alias([
            'admin.auth' => AdminAuthenticate::class,
            'role' => RoleAuthorization::class,
            'spam.protect' => PreventSpamSubmission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
