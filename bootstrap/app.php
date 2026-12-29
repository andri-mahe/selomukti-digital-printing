<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Log error details to stderr for Vercel logs, then render a plain response.
        $exceptions->report(function (\Throwable $e) {
            Log::channel('stderr')->error($e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
        });

        // Serve Vercel/CLI error page as plain text so we never trigger Blade re-compile.
        $exceptions->render(function (\Throwable $e, Request $request) {
            return response(
                "<h1 style='color:red'>Application Error</h1><pre>" . htmlspecialchars($e->getMessage() . "\n" . $e->getTraceAsString()) . "</pre>",
                500
            );
        });
    );

$app = $app->create();

if (getenv('VERCEL') || isset($_ENV['VERCEL']) || !is_writable(dirname(__DIR__).'/storage')) {
    $storagePath = '/tmp/storage';
    foreach (['', '/framework', '/framework/views', '/framework/cache', '/framework/sessions', '/logs'] as $dir) {
        if (!is_dir($storagePath . $dir)) {
            @mkdir($storagePath . $dir, 0777, true);
        }
    }
    $app->useStoragePath($storagePath);
}

return $app;
