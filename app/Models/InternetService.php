<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternetService extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Campos permitidos para la asignación masiva.
     */
    protected $fillable = ['user_id','service_name', 'speed', 'price', 'type', 'sn', 'ip', 'deleted_at'];

    /**
     * Relación con el modelo Subscription.
     */
    public function subscriptions()
    {
        return $this->belongsToMany(Subscription::class, 'subscription_internet_service');
    }
}