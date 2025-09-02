<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Traffic Tickets routes
Route::resource('tickets', App\Http\Controllers\TicketController::class);
Route::post('tickets/{ticket}/mark-paid', [App\Http\Controllers\TicketController::class, 'markAsPaid'])->name('tickets.markAsPaid');
// Violations CRUD
Route::resource('violations', App\Http\Controllers\ViolationController::class);
