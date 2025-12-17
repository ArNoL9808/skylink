<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\SendNotificationPay::class,
        // Agrega aquí el comando de payments si no está cargado automáticamente
        // \App\Console\Commands\GeneratePendingPayments::class, // ejemplo si lo creas
    ];

    protected function schedule(Schedule $schedule): void
    {
        // 1. Generar el registro del mes actual como "pendiente"
        // → Se ejecuta el día 23 de cada mes (1 semana antes del día 1)
        $schedule->command('payments:generate-pending')
                ->monthlyOn(23, '09:00')        // día 23 a las 9:00 AM
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/generate-pending.log'));

        // 2. Enviar recordatorios/notificaciones a los que no han pagado
        // → Se ejecuta el día 8 de cada mes (1 semana después del día 1)
        $schedule->command('app:send-notification-pay')
                ->monthlyOn(8, '09:00')         // día 8 a las 9:00 AM
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/send-notifications.log'));

        // Si tienes otro comando de notificaciones más fuertes (ej. día 15)
        // $schedule->command('pagos:notificar-vencidos')->monthlyOn(15, '10:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}