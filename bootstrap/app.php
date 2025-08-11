<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
->withSchedule(function (Schedule $schedule) {
    // Monthly billing command
    $schedule->command('billing:monthly')->monthlyOn(1, '12:00');
    // Weekly billing command
    $schedule->command('billing:weekly')->weeklyOn(1, '12:00');
    // ✅ Daily delivery auto-entry at 13:00
    $schedule->command('app:generate-daily-milk-deliveries')->dailyAt('13:00');
})
    ->create();
