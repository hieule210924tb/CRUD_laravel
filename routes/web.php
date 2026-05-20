<?php

use App\Constants\RoleConstant;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:' . RoleConstant::PRINCIPAL)->group(function () {
        Route::get('users/pending', [UserController::class, 'pending'])->name('users.pending');
        Route::post('users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::resource('users', UserController::class);
    });

    Route::resource('classrooms', ClassroomController::class);
    Route::resource('students', StudentController::class);
    Route::post('students/{student}/approve', [StudentController::class, 'approve'])->name('students.approve');
});

require __DIR__.'/auth.php';
