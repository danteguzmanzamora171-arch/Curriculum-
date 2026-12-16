<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php', web: __DIR__.'/../routes/web.php')
    ->withMiddleware(function (Middleware $middleware) { $middleware->alias(['jwt' => App\Http\Middleware\JwtAuth::class]); })
    ->withExceptions(function (Exceptions $exceptions) { $exceptions->shouldRenderJsonWhen(fn($request, $e) => $request->is('api/*') || $request->expectsJson()); })
    ->create();
