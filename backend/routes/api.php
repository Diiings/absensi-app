<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AttendanceController;

// Route Public
Route::post('/login', [AuthController::class, 'login']);

// Route Protected
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Employee Routes
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::post('/employees', [EmployeeController::class, 'store']);
    
    // Fungsi Update dan Delete
    Route::put('/employees/{id}', [EmployeeController::class, 'update']); // Edit
    Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']); // Hapus
    
    // Attendance Routes
    Route::post('/attendance', [AttendanceController::class, 'store']);
    Route::get('/report', [AttendanceController::class, 'report']);

    Route::get('/report/export', [AttendanceController::class, 'exportPdf']);
});