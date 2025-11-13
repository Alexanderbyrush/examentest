<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, ApiScopes;

    protected $fillable = [
        'name',
        'lastname',
        'email',
        'password',
        'phone',
        'address',
        'document_type',
        'document_number',
        'photo',
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    // ✨ RELACIÓN CORRECTA PARA companies (plural)
    public function companies()
    {
        return $this->hasMany(Company::class, 'users_iduser', 'iduser');
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class, 'users_iduser', 'iduser');
    }

    public function ordes()
    {
        return $this->hasMany(Orde::class, 'users_iduser', 'iduser');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}

