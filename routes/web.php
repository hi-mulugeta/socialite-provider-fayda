<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

// Redirect to Fayda login
Route::get('/auth/fayda', function () {
    return Socialite::driver('fayda')->redirect();
});

// Handle Fayda callback
Route::get('/auth/fayda/callback', function () {
    $user = Socialite::driver('fayda')->user();
    dd($user); // Here you can store user info or log them in
});


require __DIR__.'/auth.php';
