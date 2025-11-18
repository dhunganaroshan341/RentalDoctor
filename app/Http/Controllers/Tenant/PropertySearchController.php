<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;


class PropertySearchController extends Controller
{
    //
    public function index()
    {
                   return Inertia::render('Frontend/TenantFeed');


    }
    public function show()
    {
                   return Inertia::render('Tenant/PropertyDetail');


    }
}
