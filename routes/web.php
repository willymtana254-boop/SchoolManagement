<?php

use App\Http\Controllers\{AuthController, ClassController, DashboardController, RecordController, StudentController};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/login', [AuthController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');

    Route::resource('students', StudentController::class)->except('destroy');
    Route::post('/students/{student}/payments', [StudentController::class, 'pay'])->name('students.pay');
    Route::post('/students/{student}/marks', [StudentController::class, 'mark'])->name('students.mark');

    Route::get('/photos/{file}', function (string $file) {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless($disk->exists("photo/$file"), 404);

        return $disk->response("photo/$file");
    });

    Route::post('/teachers/{teacher}/photo', [RecordController::class,'photo'])->name('teachers.photo');

    foreach (['teachers', 'expenses', 'notices', 'events'] as $type) {
        Route::get("/$type", [RecordController::class, 'index'])->name("$type.index");
        Route::post("/$type", [RecordController::class, 'store'])->name("$type.store");
    }
});