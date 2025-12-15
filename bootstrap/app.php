<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\CheckAdminRole::class,
            'superadmin' => \App\Http\Middleware\CheckSuperAdmin::class,
        ]);
    })
    ->withProviders([
        \App\Providers\AuthServiceProvider::class,
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (
            AuthorizationException $e,
            $request
        ) {
            if (!$request->expectsJson()) {
                return redirect()
                    ->back()
                    ->with('error', 'Bạn không có quyền thực hiện hành động này.');
            }
        });

        $exceptions->render(function (
            HttpExceptionInterface $e,
            $request
        ) {
            if (in_array($e->getStatusCode(), [401, 403]) && !$request->expectsJson()) {
                return redirect()
                    ->back()
                    ->with('error', 'Bạn không có quyền truy cập tài nguyên này');
            }
        });
    })->create();
