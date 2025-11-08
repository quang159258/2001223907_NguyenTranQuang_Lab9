<?php
// bootstrap/app.php

use App\Http\Middleware\CheckAdmin;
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
        // Đăng ký alias middleware
        $middleware->alias([
            'admin' => CheckAdmin::class,
        ]);
        
        // Cấu hình CSRF exceptions cho webhook (CHỈ DEMO - KHÔNG LÀM VẬY TRONG PRODUCTION!)
        // Rủi ro: Cho phép request từ bên ngoài bypass CSRF protection
        // => Dễ bị tấn công CSRF, token hijacking
        $middleware->validateCsrfTokens(except: [
            // 'webhook/*', // Ví dụ: webhook endpoint từ bên ngoài
            // 'api/stripe-webhook', // Ví dụ: Stripe webhook
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();