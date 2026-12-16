<?php

use App\Exceptions\AturanBisnis;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsCustomer;
use App\Http\Middleware\JalankanTugasBerkala;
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
    ->withMiddleware(function (Middleware $middleware) {
        // Di belakang proxy Vercel: percayai header X-Forwarded-* agar alamat https dan IP pengunjung benar.
        $middleware->trustProxies(at: '*');
        $middleware->web(append: [JalankanTugasBerkala::class]);
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'customer' => EnsureUserIsCustomer::class,
        ]);
        $middleware->validateCsrfTokens(except: ['midtrans/notification']);
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()->isAdmin() ? '/admin' : '/');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport(AturanBisnis::class);
        $exceptions->render(fn (AturanBisnis $e, Request $request) => $request->expectsJson()
            ? response()->json(['message' => $e->getMessage()], 422)
            : back()->with('error', $e->getMessage()));
    })->create();
