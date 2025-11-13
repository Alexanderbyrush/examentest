<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = [
    'brand',
    'model',
    'year',
    'plate',
    'type',
    'deliveries_idelevery',
];



    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }
}
