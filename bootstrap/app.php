<?php

use App\Services\Petstore\PetstoreException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PetstoreException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => $e->getMessage(),
                    'status' => $e->status,
                ], $e->status && $e->status >= 400 && $e->status < 600 ? $e->status : 502);
            }

            return redirect()
                ->route('pets.index')
                ->withErrors(['petstore' => $e->getMessage()]);
        });
    })->create();
