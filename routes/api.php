<?php

use App\Http\Controllers\Auth\ApiAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerCredentialsController;
use App\Http\Controllers\CustomerPaymentMethodController;
use App\Http\Controllers\HandlerExternalAuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\WebHookController;
use Illuminate\Support\Facades\Route;

$onlyResourceApi = ['index','store','show','update','destroy'];

// Rotas de autenticação para API
Route::post('login', [ApiAuthController::class, 'login'])->name('api.login');
Route::post('register', [ApiAuthController::class, 'register'])->name('api.register');
Route::post('logout', [ApiAuthController::class, 'logout'])->middleware('auth:sanctum')->name('api.logout');

Route::middleware('auth:sanctum')->group(function () use($onlyResourceApi) {
    Route::resource('customers',CustomerController::class)->only($onlyResourceApi);
    Route::get('payment-methods', [PaymentMethodController::class, 'index']);
    Route::get('customer-payment-methods', [CustomerPaymentMethodController::class, 'index']);
    Route::post('customer-payment-methods', [CustomerPaymentMethodController::class, 'store']);
    Route::resource('payments',PaymentController::class)->only(['store','show']);
    Route::resource('customers-credentials',CustomerCredentialsController::class)->only(['index','store','update']);
});
Route::post('payments/webhook', [WebHookController::class, 'paymentWebhook']);

Route::post('payments/webhook/pix', [WebHookController::class, 'paymentWebhook']);


