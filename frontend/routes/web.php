
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;

// Halaman Login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Proses Login
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Halaman setelah login
Route::middleware('auth')->group(function () {

    // Dashboard Owner
    Route::get('/dashboard/owner', function () {
        return view('dashboard.owner');
    })->name('dashboard.owner');

    // Dashboard Kasir
    Route::get('/dashboard/kasir', function () {
        return view('dashboard.kasir');
    })->name('dashboard.kasir');

    // Home
    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});
