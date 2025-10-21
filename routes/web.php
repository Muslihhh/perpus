<?php

use App\Http\Controllers\Borrowing;

use App\Http\Controllers\UserBorrow;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [UserBorrow::class, 'index'])->name('index');
Route::get('/book/{book}', [UserBorrow::class, 'detail'])->name('book.show');
Route::post('/', [UserBorrow::class, 'pinjam'])->name('book.borrow')->middleware('auth');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/my-borrows', [Borrowing::class, 'index'])->name('borrow.index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');