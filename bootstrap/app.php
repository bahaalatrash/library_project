<?php

use App\Exceptions\ApiException;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ApiLocalization;
use App\Http\Middleware\CustomerMiddleware;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('api', [
            ApiLocalization::class,
        ]);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'customer' => CustomerMiddleware::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                return api_failed(
                    $th->getMessage(),
                    404
                );
            }

            if ($th instanceof UniqueConstraintViolationException) {
                return api_failed(
                    $th->getMessage(),
                    422
                );
            }

            if ($th instanceof ApiException) {
                return api_failed(
                    $th->getMessage(),
                    $th->getStatusCode()
                );
            }
        });
    })->create();
