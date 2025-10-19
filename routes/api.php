<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WalletController;
use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'Register');
    Route::post('login', 'login');
    Route::post("/forgot_password", "forgot_password");
    Route::get('verify_email', 'verify_email');
    Route::post("reset_password", "reset_password");
});


Route::middleware('auth:api')->group(function () {
    Route::controller(WalletController::class)->group(function () {
        Route::post('fundwallet', 'fundwallet');
        Route::post('wallettransfer', 'wallettransfer');
        Route::get('wallet', 'wallet');
        Route::get('fectchuserslist', 'fectchuserslist');
    });

    Route::controller(AuthController::class)->group(function () {
        Route::get('logout',  'logout');
        Route::get('fetchuserdata', 'fetchuserdata');
    });


    Route::controller(TransactionController::class)->group(function () {
        Route::get('transaction', 'transaction');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::put('editprofile', 'editprofile');
        Route::post('uploadprofileimage', 'uploadProfileImage');
        Route::get('profileImage', 'profileImage');
    });
});
