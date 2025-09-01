<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OdometerController;
use App\Http\Controllers\ReportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/odometers', [OdometerController::class, 'index'])->name('odometers.index');
Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
Route::get('/report', [ReportController::class, 'index'])->name('report.index');

// Route::post('/orders/{order}/pickup', [OrderController::class, 'pickup'])->name('orders.pickup');
// Route::post('/orders/{order}/deliver', [OrderController::class, 'deliver'])->name('orders.deliver');
