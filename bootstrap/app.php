<?php

use App\Http\Middleware\BlockTerminatedUser;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\LogActivity;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'             => EnsureUserHasRole::class,
            'block.terminated' => BlockTerminatedUser::class,
            'log.activity'     => LogActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {})
    ->create();
