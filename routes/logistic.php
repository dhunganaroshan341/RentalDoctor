<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:logistic'])
    ->get('/logistic/dashboard', fn() => 'Logistic Dashboard')
    ->name('logistic.dashboard');
