<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = [
    'gender',
    'birth_date',
    'vehicle_type',
    'dni_document_front',
    'dni_document_back',
    'driving_license',
    'transit_license',
    'mandatory_insurance',
    'profile_photo',
    'users_iduser',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function delivery()
    {
        return $this->hasOne(Cart::class);
    }
}
