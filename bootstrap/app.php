<?php

use App\Http\Middleware\EnsureAccountApproved;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'prevent.back.history' => \App\Http\Middleware\PreventBackHistory::class,
            'admin' => EnsureUserIsAdmin::class,
        ]);

        $middleware->appendToGroup('web', [
            EnsureAccountApproved::class,
        ]);

        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request): string {
            $user = $request->user();
            if ($user !== null && ! $user->isApproved()) {
                return route('approval.pending', absolute: false);
            }

            return route('events.index', absolute: false);
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
