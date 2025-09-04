<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPayment extends Model
{
    protected $fillable = [
        'subscription_id',
        'payment_date',
        'amount',
        'payment_method',
        'status',
        'transaction_reference',
    ];

    // Relaciones
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    // Acceso rápido al usuario a través de la suscripción (opcional)
    public function user()
    {
        return $this->hasOneThrough(
            User::class,
            Subscription::class,
            'id',            // foreign key en subscriptions
            'id',            // foreign key en users
            'subscription_id', // clave local en subscription_payments
            'user_id'        // clave local en subscriptions
        );
    }
}
