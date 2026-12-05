<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // На сервере нужен один cron: * * * * * cd /путь/к/проекту && php artisan schedule:run >> /dev/null 2>&1

        // рассылка: новые мотоциклы, снижение цены, «продано» (ставит письма в очередь)
        $schedule->command('newsletter:send')->everyFiveMinutes()->withoutOverlapping();

        // отправка писем из очереди (QUEUE_CONNECTION=database); без supervisor — запуск раз в минуту
        $schedule->command('queue:work --stop-when-empty --tries=3 --max-time=55')
            ->everyMinute()
            ->withoutOverlapping()
            ->runInBackground();

        // зависшие неудачные задачи очереди старше недели
        $schedule->command('queue:prune-failed --hours=168')->daily();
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
