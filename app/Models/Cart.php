<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = [
    'quantity',
    'users_iduser',
    'products_idproduct',
    'services_idservice',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsToMany(Product::class);
    }


    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
