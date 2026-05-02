<?php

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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectTo(
            guests: '/login',  // Nếu chưa login mà vào trang cấm thì đá về đây
            users: '/chat',    // Nếu đã login xong thì phi thẳng về đây
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();