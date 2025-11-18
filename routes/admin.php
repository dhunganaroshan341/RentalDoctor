<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->get('/admin/dashboard', fn() => 'Admin Dashboard')
    ->name('admin.dashboard');
