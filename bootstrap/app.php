<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\CheckSubscription;
use App\Http\Middleware\CheckPaymentMethod;
use App\Http\Middleware\CheckSuspended;
use App\Http\Middleware\CheckUser;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Registrar middleware de alias para usar en rutas
        $middleware->alias([
            'admin' => CheckAdmin::class,
            'user' => CheckUser::class,
            'subscription' => CheckSubscription::class,
            'payment.method' => CheckPaymentMethod::class,
            'suspended' => CheckSuspended::class,
            $middleware->trustProxies(at: '*'),
        ]);
        
        // Si quieres que algún middleware se ejecute en todas las peticiones
        // $middleware->append(SomeMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();