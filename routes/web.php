<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\NewStudentController;

use App\Http\Controllers\UserContoller;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admindashboard', [AdminDashboardController::class, 'index'])->name('admindashboard.index');

    Route::get('/encoderdashboard', [NewStudentController::class, 'index'])->name('encoder.newstudent');
});

require __DIR__.'/auth.php';
