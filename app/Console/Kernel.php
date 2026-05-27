<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Application command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Hourly reminder dispatch.
        $schedule->command('bookings:send-reminders')
            ->hourly()
            ->withoutOverlapping()
            ->onOneServer();

        // Keep the queue moving — handy when no system supervisor is configured.
        // Comment out if you run `php artisan queue:work` as a dedicated process.
        $schedule->command('queue:work --stop-when-empty --tries=3')
            ->everyFiveMinutes()
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
