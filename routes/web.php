<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
// use App\Http\Controllers\RegisterController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ✅ HOME (landing page dulu)
Route::get('/', function () {
    return view('home');
})->name('home');

// ✅ LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// ✅ REGISTER UMKM
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.store');

// ✅ REGISTER PROVIDER
Route::get('/register/provider', [AuthController::class, 'showRegisterProvider'])->name('register.provider');
Route::post('/register/provider', [AuthController::class, 'storeProvider'])->name('register.provider.store');

// Route::get('/', function () {
//     return view('home');
// });

// Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// // Register biasa
// Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.store');

// // Register provider
// Route::get('/register/provider', [AuthController::class, 'showRegisterProvider'])->name('register.provider');
// Route::post('/register/provider', [AuthController::class, 'storeProvider'])->name('register.provider.store');


// Route::get('/', [AuthController::class, 'showLogin'])->name('login');
// Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Route::get('/register/provider', [AuthController::class, 'showRegister'])->name('register.provider');
// Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.store');

// Route::get('/', function () {
//     return view('welcome');
// });