<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    $totalTickets = \App\Models\Ticket::count();
    $pendingTickets = \App\Models\Ticket::where('status', 'pending')->count();
    $resolvedTickets = \App\Models\Ticket::where('status', 'paid')->count();
    $tickets = \App\Models\Ticket::orderBy('issued_at', 'desc')->take(10)->get();
    return view('dashboard', compact('totalTickets', 'pendingTickets', 'resolvedTickets', 'tickets'));
})->name('dashboard');

// Auth routes (simple)
Route::get('login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.attempt');
Route::post('logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Admin dashboard (only admin)
// Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])
//     ->middleware(\App\Http\Middleware\EnsureAdmin::class)
//     ->name('admin.dashboard');

// Protect violations index and tickets index for admins only
Route::get('violations', [App\Http\Controllers\ViolationController::class, 'index'])
    ->middleware(\App\Http\Middleware\EnsureAdmin::class)
    ->name('violations.index');

// Traffic Tickets routes
// Only admin can view tickets index; creation/editing is available to authenticated users (employees)
Route::get('tickets', [App\Http\Controllers\TicketController::class, 'index'])
    ->middleware(\App\Http\Middleware\EnsureAdmin::class)
    ->name('tickets.index');

Route::resource('tickets', App\Http\Controllers\TicketController::class)->except(['index']);
Route::post('tickets/{ticket}/mark-paid', [App\Http\Controllers\TicketController::class, 'markAsPaid'])->name('tickets.markAsPaid');

// Violations CRUD
Route::resource('violations', App\Http\Controllers\ViolationController::class)->except(['index']);

Route::patch('/violations/{violation}/toggle-checklist', [\App\Http\Controllers\ViolationController::class, 'toggleChecklist'])
    ->name('violations.toggleChecklist');

// Users management (admin only)
Route::resource('users', App\Http\Controllers\UserController::class)
    ->middleware(\App\Http\Middleware\EnsureAdmin::class);
