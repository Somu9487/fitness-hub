<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PersonalTrainerController;

// ─── AUTH ROUTES (No Login Required) ─────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ─── PROTECTED ROUTES ─────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ───── MEMBERS ─────
    Route::resource('members', MemberController::class);
    Route::get('members/{member}/card', [MemberController::class, 'memberCard'])->name('members.card');

    // ───── PLANS ─────
    Route::resource('plans', PlanController::class);

    // ───── PAYMENTS ─────
    Route::resource('payments', PaymentController::class);
    Route::get('payments/member/{member}', [PaymentController::class, 'memberPayments'])->name('payments.member');
    Route::post('payments/{payment}/mark-paid', [PaymentController::class, 'markPaid'])->name('payments.markpaid');

    // ───── ATTENDANCE ─────
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance/checkin', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('attendance/checkout/{id}', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
    Route::get('attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('attendance/member/{member}', [AttendanceController::class, 'memberAttendance'])->name('attendance.member');

    // ───── PERSONAL TRAINERS ─────
    
    // Admin CRUD
    Route::resource('trainers', PersonalTrainerController::class);

    // Member Browse
    Route::get('trainers-browse', [PersonalTrainerController::class, 'browse'])->name('trainers.browse');

    // Bookings
    Route::get('trainer-bookings', [PersonalTrainerController::class, 'bookings'])->name('trainers.bookings');
    Route::post('trainer-bookings/book', [PersonalTrainerController::class, 'book'])->name('trainers.book');
    Route::post('trainer-bookings/{booking}/paid', [PersonalTrainerController::class, 'markPaid'])->name('trainers.markpaid');
    Route::post('trainer-bookings/{booking}/cancel', [PersonalTrainerController::class, 'cancelBooking'])->name('trainers.cancel');
    Route::post('/bookings/{id}/cancel', [PersonalTrainerController::class, 'cancel'])
    ->name('bookings.cancel');
    Route::resource('plans', PlanController::class);

});