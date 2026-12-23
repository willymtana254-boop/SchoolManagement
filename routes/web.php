<?php
use App\Http\Controllers\{AuthController, ClassController,StudentController,RecordController};
use App\Models\{Payment,SchoolClass,Student};
use Illuminate\Support\Facades\Route;




Route::get('/login', [AuthController::class,'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class,'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
     Route::get('/',[\App\Http\Controllers\DashboardController::class,'index'])->name('dashboard');
    
    Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
    Route::get('/classes',[ClassController::class,'index'])->name('classes.index');
    Route::post('/classes',[ClassController::class,'store'])->name('classes.store');
    Route::resource('students',StudentController::class)->except('destroy');
    Route::post('/students/{student}/payments',[StudentController::class,'pay'])->name('students.pay');
    Route::post('/students/{student}/marks',[StudentController::class,'mark'])->name('students.mark');
    
    foreach ([ 'teachers', 'expenses', 'notices', 'events'] as $type) {
        Route::get("/$type", [RecordController::class, 'index'])->name("$type.index");
        Route::post("/$type", [RecordController::class, 'store'])->name("$type.store");
    }
});
