<?php

namespace App\Http\Controllers;

use App\Models\RoleUser;
use Illuminate\Http\Request;

class RoleUserController extends BaseCrudController
{
    protected $model = RoleUser::class;

}
