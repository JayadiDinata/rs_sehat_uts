<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\LoketController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Auth\GoogleController;
use App\Livewire\PetugasLoket;
use App\Livewire\DisplayAntrian;
use App\Models\Loket;
use App\Models\Antrian;
use App\Livewire\DashboardAntrian;

Route::get('/', function () {
    return view('welcome');
})->name('home');



Route::get('/dashboard', DashboardAntrian::class)->name('dashboard');





Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication() &&
                Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});


Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);


Route::middleware(['auth'])->group(function () {
    Route::get('/petugas-loket', PetugasLoket::class)->name('petugas.loket');
});


Route::get('/display-antrian', DisplayAntrian::class)->name('display.antrian');



// Loket CRUD
Route::get('/lokets', [LoketController::class, 'index']);
Route::post('/lokets', [LoketController::class, 'store']);
Route::get('/lokets/{loket}', [LoketController::class, 'show']);
Route::put('/lokets/{loket}', [LoketController::class, 'update']);
Route::delete('/lokets/{loket}', [LoketController::class, 'destroy']);

// Antrian (generate & update)
Route::post('/lokets/{loket}/ambil-antrian', [AntrianController::class, 'ambilAntrian']);
Route::patch('/antrians/{antrian}/update-status', [AntrianController::class, 'updateStatus']);
Route::get('/antrians/dipanggil', [AntrianController::class, 'getDipanggil']);
