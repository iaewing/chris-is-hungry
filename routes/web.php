<?php

use App\Http\Controllers\HungryEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HungryEntryController::class, 'index'])->name('dashboard');
Route::post('/store', [HungryEntryController::class, 'store'])->name('store');
Route::delete('/entries/{hungryEntry}', [HungryEntryController::class, 'destroy'])->name('entries.destroy');