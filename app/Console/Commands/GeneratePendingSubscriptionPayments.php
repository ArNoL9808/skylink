<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;


use App\Services\WhatsAppService;

use App\Models\InternetService;
use App\Models\User;

use App\Http\Controllers\API\UserController;

class GeneratePendingSubscriptionPayments extends Command
{
    protected $signature = 'payments:generate-pending';

    protected $description = 'Crea pagos pendientes para el día 15 del mes actual si aún no existen';

    protected $whatsAppService;

    public function handle(UserController $userController): void
    {
        /* $today = Carbon::create(2025, 9, 8); */ // Simula el 8 de septiembre
        $today = now();
        $targetPaymentDate = Carbon::create($today->year, $today->month, 15);

        $this->info('Hoy es: ' . $today->toDateString());
        $this->info('Fecha objetivo (15): ' . $targetPaymentDate->toDateString());
        $this->info('Diferencia en días: ' . $today->diffInDays($targetPaymentDate, false));

        if (!$today->isSameDay($targetPaymentDate->copy()->subDays(7))) {
            $this->info('Hoy no es el día para generar pagos pendientes.');
            return;
        }

        $subscriptions = Subscription::where('status', 'active')->get();

        foreach ($subscriptions as $subscription) {

            $amount = InternetService::where('user_id',$subscription->user_id)->select('price')->first();

            $exists = SubscriptionPayment::where('subscription_id', $subscription->id)
                ->where('payment_date', $targetPaymentDate->toDateString())
                ->exists();

            if (! $exists) {
                SubscriptionPayment::create([
                    'subscription_id' => $subscription->id,
                    'payment_date' => $targetPaymentDate->toDateString(),
                    'amount' => $amount->price, // Cambiar si usas planes con precios
                    'status' => 'pending',
                    'payment_method' => null,
                    'transaction_reference' => null,
                ]);

                $dates = InternetService::where('user_id',$subscription->user_id)->first();

                $user = User::where('id', $subscription->user_id)->select('uuid')->firstOrFail();

                $userController->sendW('invoice', $user->uuid, $dates);

            }
        }

        $this->info('Pagos pendientes generados con éxito.');
    }
}
