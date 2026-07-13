<?php

use App\Http\Controllers\RulesController;
use Illuminate\Support\Facades\Route;

Route::post('/rules/send-otp', [RulesController::class, 'sendOtp'])->middleware('throttle:5,1');
Route::post('/rules/verify-otp', [RulesController::class, 'verifyOtp'])->middleware('throttle:10,1');
