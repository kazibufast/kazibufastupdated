<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BranchSettingsController;
use App\Http\Controllers\CashFlowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobOrderController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TextBlastController;
use App\Services\MikrotikService;
use App\Models\Subscription;
use App\Http\Controllers\SmsLogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
if (request()->getHost() === 'kazibufastnet.com') {
    Route::get('/', function () {
        return view('frontend.index'); // Or any content for testing
    });

    Route::post('/frontend/plans/application', [PlanController::class, 'submitPlanApplication'])->name('frontend.submit_application');
    Route::post('/frontend/track-billing', [BillingController::class, 'trackBilling'])->name('frontend.track_billing');
    Route::get('/payment-portal/{id}', [BillingController::class, 'paymentPortal']);
    Route::get('/payment-portal/receipt/{id}', [BillingController::class, 'receipt']);
    Route::post('/xendit/webhook', [InvoiceController::class, 'webhook']);
    Route::get('m360/webhook/mo', [SmsLogController::class, 'moWebhook']);
    Route::get('m360/webhook/drl', [SmsLogController::class, 'drlWebhook']);
    // Route::get('get/{id}', [BillingController::class, 'get']);
} else {
    // Route::get('/frontend/landing-page', function () {
    //     return view('frontend.index'); // Or any content for testing
    // });
    
    // Route::post('/frontend/plans/application', [PlanController::class, 'submitPlanApplication'])->name('frontend.submit_application');
    // Route::post('/frontend/track-billing', [BillingController::class, 'trackBilling'])->name('frontend.track_billing');
    
    Route::prefix('/')->middleware(['auth', 'checkuser'])->group(function(){
        Route::get('/', [HomeController::class, 'index']);
        Route::prefix('clients')->group(function(){
            Route::get('/', [ClientController::class, 'index']);
            Route::get('create', [ClientController::class, 'create']);
            Route::get('edit/{id}', [ClientController::class, 'edit']);
            Route::get('view/{id}', [ClientController::class, 'view']);
            Route::post('destroy/{id}', [ClientController::class, 'destroy']);
            Route::post('reset-password/{id}', [ClientController::class, 'resetPassword']);
            Route::post('approve-client/{id}', [ClientController::class, 'approveClient']);
            Route::post('update/{id}', [ClientController::class, 'update']);
            Route::post('store', [ClientController::class, 'store']);
        });
    
        Route::prefix('users')->group(function(){
            Route::get('/', [UserController::class, 'index']);
            Route::get('create', [UserController::class, 'create']);
            Route::get('edit/{id}', [UserController::class, 'edit']);
            Route::get('view/{id}', [UserController::class, 'view']);
            Route::post('destroy/{id}', [UserController::class, 'destroy']);
            Route::post('reset-password/{id}', [UserController::class, 'resetPassword']);
            Route::post('update/{id}', [UserController::class, 'update']);
            Route::post('store', [UserController::class, 'store']);
        });
    
        Route::prefix('system-settings')->group(function(){
            Route::get('/', [SystemSettingController::class, 'index']);
            Route::post('update', [SystemSettingController::class, 'update']);
        });
    
        Route::prefix('text-blasts')->group(function () {
            Route::get('/', [TextBlastController::class, 'index']);
            Route::get('create', [TextBlastController::class, 'create']);
            Route::post('store', [TextBlastController::class, 'store']);
            Route::post('destroy/{id}', [TextBlastController::class, 'destroy']);
            Route::post('resend/{id}', [TextBlastController::class, 'resend']);
            Route::get('/get-barangays/{id?}', [TextBlastController::class, 'getBarangays']);
        });
    
        Route::prefix('plans')->group(function(){
            Route::get('/', [PlanController::class, 'index']);
            Route::get('create', [PlanController::class, 'create']);
            Route::get('edit/{id}', [PlanController::class, 'edit']);
            Route::post('destroy/{id}', [PlanController::class, 'destroy']);
            Route::post('update/{id}', [PlanController::class, 'update']);
            Route::post('store', [PlanController::class, 'store']);
            Route::post('activate/{id}', [PlanController::class, 'activate']);
            Route::post('deactivate/{id}', [PlanController::class, 'deactivate']);
        });
    
        Route::prefix('subscriptions')->group(function(){
            Route::get('/', [SubscriptionController::class, 'index']);
            Route::get('create', [SubscriptionController::class, 'create']);
            Route::post('store', [SubscriptionController::class, 'store']);
            Route::get('view/{id}', [SubscriptionController::class, 'view']);
            Route::post('destroy/{id}', [SubscriptionController::class, 'destroy']);
            Route::post('approve-subscription/{id}', [SubscriptionController::class, 'approveSubscription']);
            Route::get('edit/{id}', [SubscriptionController::class, 'edit']);
            Route::post('update/{id}', [SubscriptionController::class, 'update']);
            Route::post('update-status/{id}', [SubscriptionController::class, 'updateStatus']);
            Route::post('update-installation-details/{id}', [SubscriptionController::class, 'updateInstallationDetails']);
            Route::get('set-installation-address', [SubscriptionController::class, 'setInstallationAddress']);
            Route::get('new-subscriber', [SubscriptionController::class, 'newSubscriber']);
            Route::post('/export', [SubscriptionController::class, 'exportSubscriptions']);
            Route::get('/cancel/{id}', [SubscriptionController::class, 'cancel']);
        });
    
        Route::prefix('job-orders')->group(function(){
            Route::get('/', [JobOrderController::class, 'index']);
            Route::get('choose-subscription', [JobOrderController::class, 'chooseSubscription']);
            Route::get('create/{id}', [JobOrderController::class, 'create']);
            Route::post('store/{id}', [JobOrderController::class, 'store']);
            Route::get('view/{id}', [JobOrderController::class, 'view']);
            Route::get('edit/{id}', [JobOrderController::class, 'edit']);
            Route::post('destroy/{id}', [JobOrderController::class, 'destroy']);
            Route::post('update/{id}', [JobOrderController::class, 'update']);
            Route::post('update-status/{id}', [JobOrderController::class, 'updateStatus']);
            Route::post('multi-print', [JobOrderController::class, 'multiplePrint']);
        });
    
        Route::prefix('commissions')->group(function(){
            Route::get('/', [CommissionController::class, 'index']);
            Route::get('create', [CommissionController::class, 'create']);
            Route::post('store', [CommissionController::class, 'store']); 
            Route::get('edit/{id}', [CommissionController::class, 'edit']);
            Route::post('update/{id}', [CommissionController::class, 'update']);
            Route::post('destroy/{id}', [CommissionController::class, 'destroy']);
        });
    
        Route::prefix('tickets')->group(function(){
            Route::get('/', [TicketController::class, 'index']);
            Route::get('view/{id}', [TicketController::class, 'view']);
            Route::get('create', [TicketController::class, 'create']);
            Route::post('store', [TicketController::class, 'store']);
        });
    
        Route::prefix('billing')->group(function(){
            Route::get('/', [BillingController::class, 'index'])->name('billing.index');
            Route::get('view/{id}', [BillingController::class, 'view']);
            Route::get('edit/{id}', [BillingController::class, 'edit']);
            Route::get('pay/{id}', [BillingController::class, 'payView']);
            Route::get('pay-disconnect/{id}', [BillingController::class, 'payDisconnect']);
            Route::post('submit-payment/{id}', [BillingController::class, 'submitPayment']);
            Route::post('submit-disconnection-payment/{id}', [BillingController::class, 'submitDisconnectionPayment']);
            Route::post('submit-update-payment/{id}', [BillingController::class, 'submitUpdatePayment']);
            Route::post('multi-print', [BillingController::class, 'multiplePrint']);
            Route::post('multi-print-billing', [BillingController::class, 'multiplePrintBilling']);
            Route::post('multi-print-all', [BillingController::class, 'multiplePrintAll']);
            Route::post('multi-print-billing-all', [BillingController::class, 'multiplePrintBillingAll']);
            Route::get('monthly-dues', [BillingController::class, 'monthlyDues']);
            Route::get('on-dues', [BillingController::class, 'onDues']);
            Route::get('past-dues', [BillingController::class, 'pastDues']);
        });
    
        Route::prefix('cashflow')->group(function(){
            Route::get('/', [CashFlowController::class, 'index']);
            Route::get('create', [CashFlowController::class, 'create']);
            Route::post('store', [CashFlowController::class, 'store']);
            Route::get('edit/{id}', [CashFlowController::class, 'edit']);
            Route::post('update/{id}', [CashFlowController::class, 'update']);
            Route::post('destroy/{id}', [CashFlowController::class, 'destroy']);
            Route::get('view/{id}', [CashFlowController::class, 'view']);
        });
    
        Route::prefix('reports')->group(function(){
            Route::get('/', [SalesReportController::class, 'index']);
            Route::post('/export', [SalesReportController::class, 'exportSalesReports']);
        });
        
        Route::prefix('announcements')->group(function(){
            Route::get('/', [AnnouncementController::class, 'index']);
            Route::get('create', [AnnouncementController::class, 'create']);
            Route::post('store', [AnnouncementController::class, 'store']);
            Route::get('edit/{id}', [AnnouncementController::class, 'edit']);
            Route::post('update/{id}', [AnnouncementController::class, 'update']);
            Route::post('destroy/{id}', [AnnouncementController::class, 'destroy']);
            Route::post('end-announcement/{id}', [AnnouncementController::class, 'endAnnouncement']);
        });
        
        Route::prefix('profile')->group(function(){
            Route::get('/', [ProfileController::class, 'index']);
            Route::get('settings', [ProfileController::class, 'settings']);
            Route::post('update-profile/{id}', [ProfileController::class, 'updateProfile']);
            Route::post('update-settings/{id}', [ProfileController::class, 'updateSettings']);
        });

        Route::prefix('branch-settings')->group(function () {
            Route::get('/', [BranchSettingsController::class, 'index']);
            Route::get('create', [BranchSettingsController::class, 'create']);
            Route::get('{id}/edit', [BranchSettingsController::class, 'edit'])->name('branch-settings.edit');
            Route::put('{id}/update', [BranchSettingsController::class, 'update'])->name('branch-settings.update');
            Route::post('store', [BranchSettingsController::class, 'store']);
        }); 

        Route::get('/invoices', [InvoiceController::class, 'getInvoices']);       
    });
    
    Route::get('billing-statement/{id}', [BillingController::class, 'billingStatement']);
    
    require __DIR__.'/auth.php';
}