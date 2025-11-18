<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:landlord'])
    ->get('/landlord/manage-properties', fn() => 'Landlord Dashboard')
    ->name('landlord.dashboard');
