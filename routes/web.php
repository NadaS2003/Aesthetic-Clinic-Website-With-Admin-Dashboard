<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/about', function (){
    $doctors = \App\Models\Doctor::all();
    return view('about',compact('doctors'));
})->name('about');
Route::get('/blog', function (){
    return view('blog');
})->name('blog');
Route::get('/contact', function (){
    return view('contact');
})->name('contact');
Route::get('/blog-details', function (){
    return view('blog-details');
})->name('blog-details');

Route::get('/', [UserController::class,'Index'])->name('index');
Route::get('/dashboard', [UserController::class,'Dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/doctorsAll', [UserController::class,'Alldoctors'])->name('doctor');
Route::post('/booking/store', [AdminController::class, 'store'])->name('booking.store');

Route::middleware('auth','admin')->group(function () {
    Route::get('/add_doctors', [AdminController::class,'addDoctors'])->name('add_doctors');
    Route::post('/post_add_doctor', [AdminController::class,'postAddDoctors'])->name('post_add_doctor');
    Route::get('/doctors', [AdminController::class, 'indexDoctor'])->name('doctors.list');
    Route::get('/doctors/{id}/edit', [AdminController::class, 'editDoctor'])->name('doctors.edit');
    Route::put('/doctors/{id}', [AdminController::class, 'updateDoctor'])->name('doctors.update');
    Route::delete('/doctors/{id}', [AdminController::class, 'destroyDoctor'])->name('doctors.destroy');


    Route::get('/booking-requests', [AdminController::class, 'index'])
        ->name('booking.requests');
    Route::post('/booking-requests/{id}/status', [AdminController::class, 'updateStatus'])
        ->name('booking.requests.status');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // صفحة التقارير
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/settings', [App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
