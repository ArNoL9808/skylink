<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Factura; // Ajusta al modelo real
use App\Services\WhatsAppService;
use Carbon\Carbon;

use App\Models\User;
use App\Models\SubscriptionPayment;

use App\Models\InternetService;

use App\Http\Controllers\API\UserController;

class SendNotificationPay extends Command
{
    /**
     * Nombre y firma del comando.
     *
     * @var string
     */
    protected $signature = 'app:send-notification-pay';

    /**
     * Descripción del comando.
     *
     * @var string
     */
    protected $description = 'Envía recordatorios de vencimiento de pago a los usuarios';

    /**
     * Ejecuta el comando.
     */
    public function handle(UserController $userController)
    {
        $users = User::get();
        foreach ($users as $user) {
            if($user->id != 1){
                $simulatedDate = Carbon::create(2025, 9, 8); // Simulación
                $cutoffDay = 15;

                $currentMonthPaymentDate = /* $simulatedDate-> */ now()->copy()->day($cutoffDay)->toDateString();

                $hasPaidThisMonth = SubscriptionPayment::whereHas('subscription', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->where('payment_date', $currentMonthPaymentDate)
                ->where('status', 'paid')
                ->exists();
                if(!$hasPaidThisMonth){
                    
                    $dates = InternetService::where('user_id', $user->id)->first();
                    $userController->sendW('sendOverdueInvoice', $user->uuid, $dates);
                }
            }
        }

        $this->info('✅ Notificaciones de pago enviadas correctamente.');
    }
}
