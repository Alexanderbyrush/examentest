<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = [
    'name',
    'description',
    'price',
    'quantity',
    'image',
    'categories_idcategory',
    'companies_idcompany',
];


    public function carts()
    {
        return $this->belongsToMany(Cart::class);
    }


    public function orders()
    {
        return $this->hasMany(Orde::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
