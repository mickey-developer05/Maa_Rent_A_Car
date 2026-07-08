<?php

use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ReservationController;
use App\Http\Controllers\Customer\ReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'customer', 'verified'])->group(function () {

    // dashboard
    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');
    });

    // profile
    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'index')->name('profile');
        Route::post('profile/update', 'update')->name('profile.update');
    });

    // reviews
    Route::controller(ReviewController::class)->group(function () {
        Route::post('vehicles/reviews/store', 'store')->name('vehicles.reviews.store');

        Route::middleware('record.checker:reviews,id,user_id')->group(function () {
            Route::get('vehicles/reviews/edit/{id}', 'edit')->name('vehicles.reviews.edit');
            Route::post('vehicles/reviews/update/{id}', 'update')->name('vehicles.reviews.update');
            Route::get('vehicles/reviews/delete/{id}', 'delete')->name('vehicles.reviews.delete');
        });
    });

    // reservation booking
    Route::controller(ReservationController::class)->group(function () {
        Route::get('vehicle-reservations', 'index')->name('vehicle.reservations');
        Route::post('vehicle-reservations/store', 'store')->name('vehicle.reservations.store');
    });

});