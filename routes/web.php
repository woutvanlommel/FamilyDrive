<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HouseholdChoiceController;



//Startview
Route::get('/', function () {
    return view('welcome');
})->middleware('auth')->name('welcome');


// Auth routes
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

//Only if no household yet
Route::get('household-choice', [HouseholdChoiceController::class, 'choice'])->name('household-choice');



// Protected routes (require login)
// Route::middleware('auth')->group(function () {
//     Route::resource('households', HouseholdController::class);
//     Route::resource('cars', CarController::class);
//     Route::resource('bookings', BookingController::class);
//     Route::resource('users', UserController::class);
//     Route::resource('approval-rules', ApprovalRuleController::class);
//     Route::post('bookings/{booking}/approve', [BookingApprovalController::class, 'approve'])->name('bookings.approve');
//     Route::post('bookings/{booking}/reject', [BookingApprovalController::class, 'reject'])->name('bookings.reject');
// });
