<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends BaseCrudController
{
    protected $model = Vehicle::class;

}
