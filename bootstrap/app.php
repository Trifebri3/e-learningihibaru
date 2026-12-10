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
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'is_superadmin' => \App\Http\Middleware\IsSuperAdmin::class,
            'check_api_token' => \App\Http\Middleware\CheckApiToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->report(function (\Throwable $e) {
            if ($e instanceof \Illuminate\Session\TokenMismatchException || $e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                return;
            }

            try {
                \Illuminate\Support\Facades\Log::error('E-Learning Exception', [
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                    'url' => request()?->fullUrl(),
                    'method' => request()?->method(),
                ]);
            } catch (\Throwable $loggingError) {
                // Abaikan jika logger belum siap
            }
        });

        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'code' => 419,
                    'message' => 'Sesi halaman telah kedaluwarsa. Silakan muat ulang atau login kembali.',
                ], 419);
            }

            $target = $request->session()->has('api_token') ? url()->previous() : route('login');
            return redirect($target)->with('error', 'Sesi keamanan halaman telah kedaluwarsa. Silakan ulangi kembali.');
        });
    })->create();
