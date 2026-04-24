<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

$app = Illuminate\Foundation\Application::getInstance();

/*
|--------------------------------------------------------------------------
| Register Scheduled Commands
|--------------------------------------------------------------------------
*/
$app->booted(function () {
    $schedule = app(Schedule::class);
    
    // Audiensi Reminders
    $schedule->command('check:audiensi-reminders')
        ->dailyAt('08:00')
        ->timezone('Asia/Jakarta');

    // Legalitas Expiry Check
    $schedule->command('check:legalitas-expiry')
        ->dailyAt('08:00')
        ->timezone('Asia/Jakarta');
});

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class, 
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
