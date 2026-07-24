<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/qms', [DashboardController::class, 'qms']);
    Route::get('/staff', [DashboardController::class, 'staff']);
    Route::get('/manager', [DashboardController::class, 'manager']);
    Route::get('/pic', [DashboardController::class, 'pic']);

    Route::post('/documents/upload', [\App\Http\Controllers\DocumentController::class, 'upload']);
    Route::post('/documents/create', [\App\Http\Controllers\DocumentController::class, 'storeCreated']);
    Route::delete('/documents/{id}', [\App\Http\Controllers\DocumentController::class, 'destroy']);
    Route::get('/documents/download/{id}', [\App\Http\Controllers\DocumentController::class, 'download']);
    Route::get('/documents/view-file/{id}', [\App\Http\Controllers\DocumentController::class, 'viewFile']);
    Route::post('/documents/{id}/view', [\App\Http\Controllers\DocumentController::class, 'recordView']);
    Route::post('/documents/{id}/confirm-handover', [\App\Http\Controllers\DocumentController::class, 'confirmHandover']);
    Route::get('/documents/for-me', [\App\Http\Controllers\DocumentController::class, 'forMe']);
    Route::get('/users/search', [\App\Http\Controllers\DocumentController::class, 'searchUsers']);
});
