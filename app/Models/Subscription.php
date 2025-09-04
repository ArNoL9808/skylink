<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Campos permitidos para la asignación masiva.
     */
    protected $fillable = ['user_id', 'plan', 'start_date', 'end_date', 'status'];

    /**
     * Relación con el modelo User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con el modelo InternetService a través de la tabla pivote.
     */
    public function internetServices()
    {
        return $this->belongsToMany(InternetService::class, 'subscription_internet_service');
    }
}
