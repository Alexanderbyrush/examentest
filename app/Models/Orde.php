<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orde extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = [
    'date',
    'name_customer',
    'address',
    'phone',
    'status',
    'quantity',
    'products_idproduct',
    'services_idservice',
    'companies_idcompany',
    'users_iduser',
];


    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}

