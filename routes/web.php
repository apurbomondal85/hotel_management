<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');
Route::view('/rooms', 'public.pages.rooms')->name('rooms');
Route::view('/the-house', 'public.pages.house')->name('house');
Route::view('/dining', 'public.pages.dining')->name('dining');
Route::view('/contact', 'public.pages.contact')->name('contact');
Route::view('/booking', 'public.pages.booking')->name('booking');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
