<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatkulController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login'); 
})->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index'); 
    })->name('dashboard');

// CRUD Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);

// CRUD Dosen
Route::resource('dosen', DosenController::class);

// CRUD Matkul
Route::resource('matkul', MatkulController::class);

 Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});