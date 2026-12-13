<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $m) {
        $m->trustProxies(at: '*');
        $m->alias(['role' => \App\Http\Middleware\Role::class]);
        $m->validateCsrfTokens(except: ['midtrans/notifikasi']); // webhook Midtrans (diverifikasi lewat signature_key)
    })
    ->withExceptions(function (Exceptions $e) {})->create();