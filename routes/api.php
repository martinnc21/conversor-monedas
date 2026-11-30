<?php

use App\Http\Controllers\ExchangeController;
use Illuminate\Support\Facades\Route;

Route::get('/exchange-rate', [ExchangeController::class, 'rate']);
Route::post('/convert', [ExchangeController::class, 'convert']);
