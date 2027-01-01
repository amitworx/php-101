<?php

declare(strict_types=1);

use App\Http\Controllers\BrewController;
use App\Http\Controllers\TeaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/teas');
Route::get('/teas', [TeaController::class, 'index'])->name('teas.index');
Route::get('/teas/{slug}', [TeaController::class, 'show'])->name('teas.show');
Route::post('/brews', [BrewController::class, 'store'])->middleware('throttle:30,1')->name('brews.store');
