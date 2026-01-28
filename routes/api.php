<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\App as App;

Route::controller(App\AuthController::class)->group(function(){
    Route::post('send-otp', 'send_otp');
    Route::post('register', 'register');
    Route::post('forgot-password', 'forgot_password');
    Route::post('reset-password', 'reset_password');
    Route::post('login', 'login');
    // Route::post('register-verify-otp', 'register_verify_otp');
    // Route::post('check-phone-exist', 'check_phone_exist');
    // Route::post('verify-otp', 'verify_otp');
    // Route::post('resend-otp', 'resend_otp'); 
});