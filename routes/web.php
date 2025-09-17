<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\BloodInventoryController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\HospitalInventoryController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ChatbotController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ✅ Signup (Donor only, RegisterController)
Route::get('/signup', [RegisterController::class, 'showSignupForm'])->name('signup.form');
Route::post('/signup', [RegisterController::class, 'signup'])->name('signup.store');

// Blood Inventory
Route::get('/blood-inventory', [BloodInventoryController::class, 'index'])->name('inventory');

// Protected Routes (require login)
Route::middleware(['auth'])->group(function () {
    // Donor dashboard
    Route::get('/donor/dashboard', [DashboardController::class, 'donor'])->name('donor.dashboard');

    // Healthcare worker dashboard
    Route::get('/healthcare/dashboard', [DashboardController::class, 'healthcare'])->name('healthcare.dashboard');

    // Account Settings
    Route::get('/account/settings', [AccountController::class, 'edit'])->name('account.settings');
    Route::post('/account/update', [AccountController::class, 'update'])->name('account.update');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
});

// Optional route to view the chat page
Route::get('/chat', function () {
    return view('chat');
});

// Donor Routes
Route::get('/donors', [DonorController::class, 'index'])->name('donors.index');

// Hospitals
Route::get('/hospitals', [HospitalInventoryController::class, 'index'])->name('hospitals.index');
Route::get('/find-center', [HospitalInventoryController::class, 'centers'])->name('hospitals.centers');

Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');


Route::post('/scan-blood', [App\Http\Controllers\BloodInventoryController::class, 'scan'])->name('scan.blood');


