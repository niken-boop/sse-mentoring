<?php

use App\Http\Middleware\EnsureUserRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            $isCsrfMismatch = $e instanceof TokenMismatchException
                || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 419);

            if ($isCsrfMismatch && !$request->expectsJson()) {
                if ($request->hasSession()) {
                    $request->session()->regenerateToken();
                }

                if ($request->is('logout')) {
                    return redirect()->route('login');
                }

                if ($request->is('login')) {
                    return redirect()
                        ->route('login')
                        ->withInput($request->only('email'))
                        ->withErrors([
                            'email' => 'Sesi halaman login sudah kedaluwarsa. Silakan klik Masuk kembali.',
                        ]);
                }

                return redirect()
                    ->back()
                    ->withInput($request->except(['password', '_token']))
                    ->withErrors([
                        'session' => 'Sesi halaman telah berakhir (419). Silakan ulangi aksi Anda.',
                    ]);
            }

            return null;
        });
    })->create();
