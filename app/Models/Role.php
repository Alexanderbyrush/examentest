<?php

namespace App\Models;

use App\Models\Traits\ApiScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory, ApiScopes;

    protected $fillable = [
    'name',
];



    public function users()
    {
        return $this->belongsToMany(User::class);
    }

}
