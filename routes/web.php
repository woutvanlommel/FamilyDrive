<?php

use App\Http\Controllers\ApprovalRuleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingApprovalController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HouseholdChoiceController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('household-choice', [HouseholdChoiceController::class, 'choice'])->name('household-choice');

    // Households
    Route::get('households', [HouseholdController::class, 'index'])->name('households.index');
    Route::get('households/create', [HouseholdController::class, 'create'])->name('households.create');
    Route::post('households', [HouseholdController::class, 'store'])->name('households.store');
    Route::get('households/{household}', [HouseholdController::class, 'show'])->name('households.show');
    Route::get('households/{household}/edit', [HouseholdController::class, 'edit'])->name('households.edit');
    Route::post('households/{household}', [HouseholdController::class, 'update'])->name('households.update');
    Route::post('households/{household}/delete', [HouseholdController::class, 'destroy'])->name('households.destroy');

    // Cars
    Route::get('cars', [CarController::class, 'index'])->name('cars.index');
    Route::get('cars/create', [CarController::class, 'create'])->name('cars.create');
    Route::post('cars', [CarController::class, 'store'])->name('cars.store');
    Route::get('cars/{car}', [CarController::class, 'show'])->name('cars.show');
    Route::get('cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
    Route::post('cars/{car}', [CarController::class, 'update'])->name('cars.update');
    Route::post('cars/{car}/delete', [CarController::class, 'destroy'])->name('cars.destroy');

    // Bookings
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::post('bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
    Route::post('bookings/{booking}/delete', [BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('bookings/{booking}/approve', [BookingApprovalController::class, 'approve'])->name('bookings.approve');
    Route::post('bookings/{booking}/reject', [BookingApprovalController::class, 'reject'])->name('bookings.reject');

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('users/add-to-household', [UserController::class, 'addToHousehold'])->name('users.add-to-household');

    // Approval Rules
    Route::get('approval-rules', [ApprovalRuleController::class, 'index'])->name('approval-rules.index');
    Route::get('approval-rules/create', [ApprovalRuleController::class, 'create'])->name('approval-rules.create');
    Route::post('approval-rules', [ApprovalRuleController::class, 'store'])->name('approval-rules.store');
    Route::get('approval-rules/{rule}', [ApprovalRuleController::class, 'show'])->name('approval-rules.show');
    Route::get('approval-rules/{rule}/edit', [ApprovalRuleController::class, 'edit'])->name('approval-rules.edit');
    Route::post('approval-rules/{rule}', [ApprovalRuleController::class, 'update'])->name('approval-rules.update');
    Route::post('approval-rules/{rule}/delete', [ApprovalRuleController::class, 'destroy'])->name('approval-rules.destroy');
});
