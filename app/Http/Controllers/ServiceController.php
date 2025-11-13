<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends BaseCrudController
{
    protected $model = Service::class;

}
