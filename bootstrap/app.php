<?php

use App\Http\Middleware\CekPeran;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Nama pendek untuk middleware pengecekan peran: peran:admin, peran:pelapor, peran:teknisi
        $middleware->alias([
            'peran' => CekPeran::class,
        ]);

        // Pengguna yang belum login diarahkan ke halaman login
        $middleware->redirectGuestsTo('/login');
        // Pengguna yang sudah login diarahkan ke dashboard jika membuka halaman login
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
