<?php

declare(strict_types=1);

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('tickets')->group(function (): void {
    Route::get('/', [TicketController::class, 'index']);
    Route::post('/', [TicketController::class, 'store']);
    Route::post('/{ticket}/replies', [TicketController::class, 'reply']);
    Route::post('/{ticket}/close', [TicketController::class, 'close']);
});
