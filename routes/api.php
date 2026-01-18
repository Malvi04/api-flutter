<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
// use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BookLoanController;

// Rute Publik (Login & Register)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// katalog
// Route::post('/books', [BookController::class, 'index']);
// Route::get('/books', [BookController::class, 'index']);
// Route::get('/books/{id}', [BookController::class, 'show']);

// Rute yang Membutuhkan Login (Proteksi Sanctum)
// Route::middleware('auth:sanctum')->group(function () {
//     Route::post('/logout', [AuthController::class, 'logout']);
    
//     // // Rute lain yang butuh login taruh di sini
//     Route::get('/user', function (Request $request) {
//         return $request->user();
//     });
// });

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/pinjam-buku', [BookLoanController::class, 'store']);
    Route::get('/pinjaman-saya', [BookLoanController::class, 'myLoans']);
    Route::put('/kembalikan-buku/{id}', [BookLoanController::class, 'returnBook']);
});


    