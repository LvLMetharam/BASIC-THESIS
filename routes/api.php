<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\NotificationController;

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\BloopyController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HospitalInventoryController;
use App\Http\Controllers\BloodInventoryController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DonationScheduleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/register', [RegisterController::class, 'apiSignup']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/chat/ask', [ChatbotController::class, 'ask']);

Route::get('/ping', function () {
    return response()->json([
        'ok' => true,
        'ts' => now()->toDateTimeString()
    ]);
});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);

    /*
    |--------------------------------------------------------------------------
    | HOSPITAL INVENTORY
    |--------------------------------------------------------------------------
    */

    Route::prefix('hospitals')->group(function () {
        Route::get('/inventory', [HospitalInventoryController::class, 'inventoryJson']);
        Route::get('/inventory/grouped', [HospitalInventoryController::class, 'inventoryGrouped']);
        Route::get('/centers', [HospitalInventoryController::class, 'centersJson']);
    });

    /*
    |--------------------------------------------------------------------------
    | BLOOD INVENTORY (FIFO / FEFO)
    |--------------------------------------------------------------------------
    */

    Route::prefix('mobile')->group(function () {
        Route::post('/scan-blood', [BloodInventoryController::class, 'scan']);
        Route::post('/add-blood-batch', [BloodInventoryController::class, 'addBatch']);
        Route::post('/deduct-blood', [BloodInventoryController::class, 'deductBlood']);
    });

    /*
    |--------------------------------------------------------------------------
    | DONATIONS
    |--------------------------------------------------------------------------
    */

    Route::post('/donations', [DonationController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | BLOOPY REWARDS
    |--------------------------------------------------------------------------
    */

    Route::prefix('bloopy')->group(function () {
        Route::get('/rewards', [BloopyController::class, 'getRewards']);
        Route::post('/add-points', [BloopyController::class, 'addPoints']);
        Route::get('/summary', [BloopyController::class, 'summary']);
    });

    /*
    |--------------------------------------------------------------------------
    | DONOR ROUTES
    |--------------------------------------------------------------------------
    */

    Route::prefix('donor')->group(function () {
        Route::get('/dashboard', [DonorController::class, 'dashboard']);
        Route::get('/history', [DonationController::class, 'mobileHistory']);

        Route::get('/inbox', [DonorController::class, 'inbox']);
        Route::get('/inbox/thread', [DonorController::class, 'inboxThread']);
        Route::post('/inbox/reply', [DonorController::class, 'donorReply']);
        Route::post('/inbox/send', [DonorController::class, 'send']);


        Route::get('/notifications', [NotificationController::class, 'donorNotifications']);

        Route::get('/{user_id}', [DonorController::class, 'getDonorProfile']);
    });

    /*
    |--------------------------------------------------------------------------
    | DONATION SCHEDULE ROUTES
    |--------------------------------------------------------------------------
    */

    Route::prefix('schedule')->group(function () {
        Route::get('/hospitals', [DonationScheduleController::class, 'apiHospitals']);
        Route::get('/availability', [DonationScheduleController::class, 'apiAvailability']);
        Route::post('/store', [DonationScheduleController::class, 'apiStore']);
    });

    /*
    |--------------------------------------------------------------------------
    | HEALTHCARE ROUTES
    |--------------------------------------------------------------------------
    */

    Route::prefix('healthcare')->group(function () {
        Route::get('/donors', [DonorController::class, 'mobileList']);

        Route::get('/inbox', [DonorController::class, 'healthcareInbox']);
        Route::get('/inbox/thread', [DonorController::class, 'healthcareInboxThread']);
        Route::post('/inbox/reply', [DonorController::class, 'healthcareReply']);

        Route::get('/notifications', [NotificationController::class, 'healthcareNotifications']);

        Route::get('/schedules', [DonationScheduleController::class, 'apiHealthcareIndex']);
        Route::post('/schedules/{id}/status', [DonationScheduleController::class, 'apiUpdateStatus']);
    });
});