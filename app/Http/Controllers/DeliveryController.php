<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends BaseCrudController
{
    protected $model = Delivery::class;

}
