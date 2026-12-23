<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PodiumController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('employees', EmployeeController::class)->except(['show']);



Route::get('/podium', [PodiumController::class, 'index'])
    ->name('winners.index');

    use App\Http\Controllers\EmployeeImportController;

Route::post('employees/import', [EmployeeImportController::class, 'store'])->name('employees.import');
