<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\PropertySearchController;

Route::middleware(['auth', 'role:tenant'])
    ->get('/tenant/dashboard', [DashboardController::class,'index'])
    ->name('tenant.dashboard');
Route::middleware(['auth', 'role:tenant'])
    ->get('/search-properties', [PropertySearchController::class,'index'])
    ->name('tenant.search-properties');
Route::middleware(['auth', 'role:tenant'])

    ->get('/property-detail', [PropertySearchController::class,'show'])

    ->name('tenant.propety-detail');



