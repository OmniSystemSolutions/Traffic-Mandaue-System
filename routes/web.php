<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/generate', [App\Http\Controllers\DashboardController::class, 'generate'])->name('dashboard.generate');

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

Route::get('/payments/history', [App\Http\Controllers\PaymentController::class, 'history'])->name('payments.history');

Route::post('/tickets/{id}/resolved', [App\Http\Controllers\TicketController::class, 'markAsResolved'])->name('tickets.resolved');
Route::post('/tickets/{id}/restore', [App\Http\Controllers\TicketController::class, 'restore'])->name('tickets.restore');
Route::get('/drivers/fetch/{license}', [App\Http\Controllers\TicketController::class, 'fetchDriver']);
Route::get('/get-existing-violations', [App\Http\Controllers\TicketController::class, 'getExistingViolations'])->name('tickets.getExistingViolations');