<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\SubscriptionController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('app')->group(function(){
    Route::get('get-announcement', [AppController::class, 'getAnnouncement']);
    Route::post('get-subscription', [AppController::class, 'getSubscription']);
    Route::get('get-subscription-details/{id}', [AppController::class, 'getSubscriptionDetails']);
    Route::post('report-a-problem', [AppController::class, 'reportAProblem']);
    Route::get('get-report-a-problem', [AppController::class, 'getReportAProblem']);
});

Route::post('/frontend/track-billing', [BillingController::class, 'trackBilling'])->name('frontend.track_billing');

Route::middleware('api.key')->group(function () {
    Route::get('/invoices', [InvoiceController::class, 'getInvoices']);
    Route::get('/invoices/{id}', [InvoiceController::class, 'getInvoice']);
});

Route::get('subscriptions/{id}', [SubscriptionController::class, 'getSubs']);
// Route::post('sms', [SubscriptionController::class, 'testSms']);
