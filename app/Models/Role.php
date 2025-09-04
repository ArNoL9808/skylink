<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    const ADMIN = 1;

    protected $fillable = [
        'name',
    ];

    public function functions()
    {
        return $this->hasMany(RoleFunction::class, 'role_id');
    }
}
