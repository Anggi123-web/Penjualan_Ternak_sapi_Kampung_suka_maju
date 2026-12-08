<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, \Illuminate\Http\Request $request) {
            $maxFile = ini_get('upload_max_filesize') ?: '2M';
            $maxPost = ini_get('post_max_size') ?: '8M';
            $message = "Ukuran berkas (foto/video) yang diunggah melebihi batas server saat ini (Maks per file: {$maxFile}, Maks total: {$maxPost}).";

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 413);
            }

            $referer = $request->headers->get('referer') ?: url('/');
            $parsed = parse_url($referer);
            $base = ($parsed['scheme'] ?? 'http') . '://' . ($parsed['host'] ?? $request->getHost())
                . (isset($parsed['port']) ? ':' . $parsed['port'] : '')
                . ($parsed['path'] ?? '/');
            parse_str($parsed['query'] ?? '', $queryParams);
            $queryParams['upload_error'] = 'too_large';

            return redirect()->to($base . '?' . http_build_query($queryParams));
        });
    })->create();
