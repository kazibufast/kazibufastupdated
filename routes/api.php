<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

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
