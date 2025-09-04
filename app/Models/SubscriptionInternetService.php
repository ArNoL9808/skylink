<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionInternetService extends Model
{
    use HasFactory;

    /**
     * Campos permitidos para la asignación masiva.
     */
    protected $fillable = ['subscription_id', 'internet_service_id'];
}