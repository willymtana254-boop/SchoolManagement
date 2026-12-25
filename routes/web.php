<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ClassworkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentController;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => match (auth()->user()->role) {
        'admin' => app(DashboardController::class)->index(),
        'teacher' => redirect()->route('classwork'),
        default => redirect()->route('children'),
    })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/photos/{file}', [PortalController::class, 'photo'])->name('photos.show');
    Route::get('/students/{student}/report', [PortalController::class, 'report'])->name('students.report')->middleware(Role::class.':admin,parent');
    Route::get('/my-children', [PortalController::class, 'children'])->name('children')->middleware(Role::class.':parent');

    Route::middleware(Role::class.':admin,teacher')->group(function () {
        Route::get('/results',[ResultController::class,'index'])->name('classwork');
        Route::get('/classwork', [ClassworkController::class, 'show'])->name('classwork');
        Route::post('/classwork/{class}/attendance', [ClassworkController::class, 'attendance'])->name('classwork.attendance');
        Route::post('/classwork/{class}/marks', [ClassworkController::class, 'marks'])->name('classwork.marks');
    });

    Route::middleware(Role::class.':admin')->group(function () {
        Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
        Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
        Route::resource('students', StudentController::class)->except('destroy');
        Route::post('/students/{student}/payments', [StudentController::class, 'pay'])->name('students.pay');
        Route::post('/students/{student}/marks', [StudentController::class, 'mark'])->name('students.mark');
        Route::get('/students/{student}/id-card', [PortalController::class, 'idcard'])->name('students.card');
        Route::get('/users', [PortalController::class, 'users'])->name('users.index');
        Route::post('/users', [PortalController::class, 'addUser'])->name('users.store');

        foreach (['teachers', 'expenses', 'notices', 'events'] as $type) {
            Route::get("/$type", [RecordController::class, 'index'])->name("$type.index");
            Route::post("/$type", [RecordController::class, 'save'])->name("$type.store");
            Route::post("/$type/{id}", [RecordController::class, 'save'])->name("$type.update");
            Route::post("/$type/{id}/archive", [RecordController::class, 'toggle'])->name("$type.toggle");
        }
    });
});
