<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthClientController;
use App\Http\Controllers\EmployeeClientController;

// AUTH
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/register', [AuthClientController::class, 'showRegister']);
Route::post('/register', [AuthClientController::class, 'register']);

Route::get('/login', [AuthClientController::class, 'showLogin']);
Route::post('/login', [AuthClientController::class, 'login']);

Route::get('/logout', [AuthClientController::class, 'logout']);


Route::middleware(\App\Http\Middleware\CheckToken::class)->group(function () {
    Route::get('/employees', [EmployeeClientController::class, 'index']);
    Route::get('/employees/create', [EmployeeClientController::class, 'create']);
    Route::post('/employees', [EmployeeClientController::class, 'store']);
    Route::get('/employees/{id}/edit', [EmployeeClientController::class, 'edit']);
    Route::put('/employees/{id}', [EmployeeClientController::class, 'update']);
    Route::delete('/employees/{id}', [EmployeeClientController::class, 'destroy']);
    Route::get('/logs', [EmployeeClientController::class, 'logs']);
});
