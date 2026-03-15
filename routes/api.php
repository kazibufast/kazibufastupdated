<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AppTechnicianController;
use App\Http\Controllers\AppPartnerSystemController;
use App\Http\Controllers\AppClientController;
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



Route::prefix('app')->group(function(){
    Route::prefix('tech')->group(function(){
        Route::post('login', [AppTechnicianController::class, 'login']);
    });
});

//Clients App Api

Route::prefix('app')->group(function(){
    Route::post('verify_number', [AppClientController::class, 'verify_mobile_number']);
    Route::post('otp', [AppClientController::class, 'otp']);
    Route::post('setup_pin', [AppClientController::class, 'setup_pin']);
    Route::post('login', [AppClientController::class, 'login']);
    
    // Route::middleware('session.timeout')->group(function () {
        Route::middleware(['auth:sanctum'])->group(function () { 
            
            Route::get('home', [AppClientController::class, 'home']);

            Route::prefix('subscriptions')->group(function(){
                Route::get('view/{id}', [AppClientController::class, 'viewSubscription']);
                Route::get('/', [AppClientController::class, 'appGetSubscriptions']);
                Route::get('plan/upgrade', [AppClientController::class, 'getSubscriptionsAndPlan']);
                Route::post('plan/upgrade', [AppClientController::class, 'submitUpgrade']);
            });
    
            Route::prefix('billings')->group(function(){
                Route::get('invoice/{id}', [AppClientController::class, 'paymentPortal']);
                Route::get('view/{id}', [AppClientController::class, 'viewBilling']);
                Route::post('pay-with-credits/{id}', [AppClientController::class, 'payWithCreditPoints']);
                Route::get('pay-with-credits/{id}', [AppClientController::class, 'viewPayWithCreditPoints']);
                Route::post('pay-with-ended/{id}', [AppClientController::class, 'payWithEndedAccount']);
            });
    
            Route::prefix('tickets')->group(function(){
                Route::get('view/{id}', [AppClientController::class, 'viewTicket']);
                Route::post('create', [AppClientController::class, 'createTicket']);
                Route::get('/', [AppClientController::class, 'tickets']);
            });
    
            Route::prefix('profile')->group(function(){
                Route::post('update', [AppClientController::class, 'updateUser']);
                Route::get('/', [AppClientController::class, 'viewUser']);
            });
                
            Route::get('credit_points', [AppClientController::class, 'getCreditPoints']);
            Route::get('add_credits',   [AppClientController::class, 'addCreditPoints']);

            Route::prefix('notifications')->group(function(){
                Route::get('view/{id}', [AppClientController::class, 'viewNotification']);
                Route::post('marked_all_as_red', [AppClientController::class, 'markedAllAsRed']);
                Route::post('delete', [AppClientController::class, 'deleteNotification']);
                Route::get('/', [AppClientController::class, 'notifications']);
            });
    
            Route::prefix('settings')->group(function(){
                Route::get('sms', [AppClientController::class, 'enableSms']);
                Route::get('email', [AppClientController::class, 'enableEmail']);
            });
        });
    // });
});

Route::prefix('app')->group(function(){
    Route::prefix('partners')->group(function(){
        Route::post('login', [AppPartnerSystemController::class, 'login']);
    });
});

