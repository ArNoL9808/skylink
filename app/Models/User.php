<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /* use HasApiTokens, HasFactory, Notifiable, SoftDeletes; */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'password',
        'phone',
        'picture',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid()->toString();
            }
        });
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function internetService()
    {
        return $this->hasOne(InternetService::class, 'user_id', 'id');
    }

    public function lastPayment()
    {
        return $this->hasOneThrough(
            SubscriptionPayment::class,
            Subscription::class,
            'user_id',          // clave foránea en subscriptions
            'subscription_id',  // clave foránea en subscription_payments
            'id',               // clave local en users
            'id'                // clave local en subscriptions
        )
        ->select(
            'subscription_payments.id',
            'subscription_payments.subscription_id',
            'subscription_payments.amount',
            'subscription_payments.status',
            'subscriptions.user_id as laravel_through_key'
        )
        ->latest('subscription_payments.payment_date');
    }
}
