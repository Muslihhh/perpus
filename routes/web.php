<?php

use App\Http\Controllers\UserBorrow;

use Illuminate\Support\Facades\Route;

Route::get('/', [UserBorrow::class, 'index'])->name('index');
