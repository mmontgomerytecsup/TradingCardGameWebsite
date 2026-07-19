<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TCGController;

Route::get('/', [TCGController::class, 'index'])->name('home');
Route::get('/cards', [TCGController::class, 'cards'])->name('cards');
Route::get('/about', [TCGController::class, 'about'])->name('about');
