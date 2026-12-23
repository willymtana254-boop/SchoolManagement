<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

<<<<<<< HEAD
Route::get('/login', [AuthController::class,'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class,'login'])->middleware('throttle:5,1');
=======
Route::get('/login', [AuthController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
>>>>>>> d3b00809f95c58bf08e25d161f108fccb0751ee6

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
    Route::resource('students', StudentController::class)->except('destroy');
    Route::post('/students/{student}/payments', [StudentController::class, 'pay'])->name('students.pay');
    Route::post('/students/{student}/marks', [StudentController::class, 'mark'])->name('students.mark');

    foreach (['teachers', 'expenses', 'notices', 'events'] as $type) {
        Route::get("/$type", [RecordController::class, 'index'])->name("$type.index");
        Route::post("/$type", [RecordController::class, 'store'])->name("$type.store");
    }
});
