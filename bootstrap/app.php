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
    ->withMiddleware(function (Middleware $middleware) {
        // Регистрация вашего кастомного Middleware через псевдоним (alias)
        $middleware->alias([
            'account.status' => \App\Http\Middleware\CheckAccountStatus::class,
        ]);

        // Здесь также можно добавлять middleware в глобальные группы, 
        // если нужно, чтобы проверка работала для всех запросов сразу:
        // $middleware->append(\App\Http\Middleware\CheckAccountStatus::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Здесь настраивается обработка исключений
    })->create();