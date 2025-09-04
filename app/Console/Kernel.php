<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Definición de comandos Artisan disponibles.
     */
    protected $commands = [
        \App\Console\Commands\SendNotificationPay::class,
    ];

    /**
     * Programación de tareas automáticas.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Genera pagos pendientes cada día a las 09:00
        $schedule->command('app:send-notification-pay')->dailyAt('09:00');
        $schedule->command('payments:generate-pending')->dailyAt('09:00');

        // Enviar notificaciones de recordatorio/vencimiento a las 09:00
        $schedule->command('pagos:notificar')->dailyAt('09:00');
    }

    /**
     * Registro de rutas de consola y carga de comandos.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
