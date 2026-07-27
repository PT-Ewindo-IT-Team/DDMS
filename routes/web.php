<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PinController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/pin', [ProfileController::class, 'updatePin'])->name('profile.pin.update');

    Route::post('/pin/verify', [PinController::class, 'verify'])
        ->middleware('throttle:5,1')
        ->name('pin.verify');

    Route::get('/qms', [DashboardController::class, 'qms'])->middleware('role:QMS');
    Route::get('/staff', [DashboardController::class, 'staff'])->middleware('role:Staff,PIC,Manager,QMS');
    Route::get('/manager', [DashboardController::class, 'manager'])->middleware('role:Manager');
    Route::get('/pic', [DashboardController::class, 'pic'])->middleware('role:PIC');

    Route::post('/documents/upload', [\App\Http\Controllers\DocumentController::class, 'upload']);
    Route::post('/documents/create', [\App\Http\Controllers\DocumentController::class, 'storeCreated']);
    Route::delete('/documents/{document}', [\App\Http\Controllers\DocumentController::class, 'destroy']);
    Route::get('/documents/download/{id}', [\App\Http\Controllers\DocumentController::class, 'download']);
    Route::get('/documents/view-file/{id}', [\App\Http\Controllers\DocumentController::class, 'viewFile']);
    Route::post('/documents/{id}/view', [\App\Http\Controllers\DocumentController::class, 'recordView']);
    Route::post('/documents/{id}/confirm-handover', [\App\Http\Controllers\DocumentController::class, 'confirmHandover']);
    Route::get('/documents/for-me', [\App\Http\Controllers\DocumentController::class, 'forMe']);
    Route::get('/users/search', [\App\Http\Controllers\DocumentController::class, 'searchUsers']);
});
