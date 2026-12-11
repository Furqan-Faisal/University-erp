<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Lets Sanctum treat requests from the React SPA's origin as
        // stateful (cookie/session based) instead of requiring a bearer
        // token. Origins are whitelisted via SANCTUM_STATEFUL_DOMAINS in .env.
        $middleware->statefulApi();

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'role.prefix' => \App\Http\Middleware\SetRolePrefix::class,
            'applicant.auth' => \App\Http\Middleware\EnsureApplicantAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
