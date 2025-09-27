<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeliveryOrderController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    });
    Route::resource('delivery-order', DeliveryOrderController::class);
    Route::get('delivery-order/scan/view', [DeliveryOrderController::class, 'viewScan'])->name('delivery-order.scan');
    Route::post('delivery-order/scan', [DeliveryOrderController::class, 'scan']);
    Route::resource('user', UserController::class);
    Route::resource('departement', DepartmentController::class);
});
