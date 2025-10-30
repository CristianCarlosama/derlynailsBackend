<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CertificadoController;

Route::get('/', function () {
    return view('landing');
});

// Route to show the sign-up page
Route::get('/signUp', [AuthController::class, 'showSignUp'])->name('signUp');
Route::post('/signUp', [AuthController::class, 'signUp'])->name('signUp.post');

// Route to show the sign-in page
Route::get('/signIn', [AuthController::class, 'showSignIn'])->name('login');    
Route::post('/signIn', [AuthController::class, 'signIn'])->name('signIn.post');

// Route to handle user logout
Route::post('/signOut', [AuthController::class, 'signOut'])->name('signOut');

// Route to handle profile updates
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

// Route to show the price list page
    Route::get('/priceList', function () {
        return view('priceList');
    })->name('priceList');

// Routes for Certificado resource
Route::get('/modal-certificados', [CertificadoController::class, 'mostrarModal']);

Route::get('/certificados', [CertificadoController::class, 'index']);
Route::post('/certificados', [CertificadoController::class, 'store']);
