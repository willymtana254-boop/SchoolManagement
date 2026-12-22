<?php
use App\Http\Controllers\{AuthController, ClassController,StudentController};
use App\Models\{Payment,SchoolClass,Student};
use Illuminate\Support\Facades\Route;



Route::get('/login', [AuthController::class,'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class,'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('dashboard',[
        'students' => Student::count(),
        'classes'  => SchoolClass::count(),
        'collected'=> Payment::sum('amount'),
    ]))->name('dashboard');
    Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
    Route::get('/classes',[ClassController::class,'index'])->name('classes.index');
    Route::post('/classes',[ClassController::class,'store'])->name('classes.store');
    Route::resource('students',StudentController::class)->except('destroy');
    Route::post('/students/{student}/payments',[StudentController::class,'pay'])->name('students.pay');
    Route::post('/students/{student}/marks',[StudentController::class,'mark'])->name('students.mark');

});
