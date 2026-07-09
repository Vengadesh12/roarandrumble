<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RulesController;

Route::post('/rules/send-otp', [RulesController::class, 'sendOtp']);
Route::post('/rules/verify-otp', [RulesController::class, 'verifyOtp']);