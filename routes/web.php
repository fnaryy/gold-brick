<?php

use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| /        — landing page (hero, events, booking form)
| /book    — AJAX booking submission
| /admin   — Filament admin panel (wired in App\Providers\Filament\AdminPanelProvider)
|
*/

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/booking/slots', [FrontController::class, 'slots'])->name('booking.slots');
Route::post('/book', [FrontController::class, 'store'])->name('booking.store');
