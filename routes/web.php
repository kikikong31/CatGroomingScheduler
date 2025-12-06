<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 需要登录和验证的路由
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('pets', PetController::class);
    Route::resource('appointments', AppointmentController::class);
    
    // 员工日程表
    Route::get('/staff/schedule', [StaffController::class, 'schedule'])->name('staff.schedule');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 经理路由
Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/admin/appointments', function () {
        $allAppointments = \App\Models\Appointment::with(['user', 'pet', 'groomingService', 'staff'])
            ->orderBy('start_time', 'desc')
            ->get();
        return view('admin.appointments', compact('allAppointments'));
    })->name('admin.appointments');
});

require __DIR__.'/auth.php';
