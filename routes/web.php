<?php

use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Demo Queries
Route::get('/demo/user/{id}/reservations', [ReservationController::class, 'userReservations']);
Route::get('/demo/reservations-tables', [ReservationController::class, 'indexWithTables']);
Route::get('/demo/confirmed', [ReservationController::class, 'confirmedReservations']);
Route::get('/demo/large-tables', [ReservationController::class, 'largeTables']);
Route::get('/demo/reviews-users', [ReservationController::class, 'reviewsWithUsers']);

// CRUD Reservas
Route::resource('reservations', ReservationController::class);
