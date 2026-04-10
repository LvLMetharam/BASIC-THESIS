<?php

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\{
    HomeController,
    AuthController,
    DashboardController,
    BloodInventoryController,
    DonorController,
    HospitalInventoryController,
    AccountController,
    RegisterController,
    ChatbotController,
    MessageController
};
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationScheduleController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Signup (Donor)
Route::get('/signup', [RegisterController::class, 'showSignupForm'])->name('signup.form');
Route::post('/signup', [RegisterController::class, 'signup'])->name('signup.store');

// Email Verification
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    $user = $request->user();

    if ($user->role === 'donor') {
        return redirect()->route('donor.dashboard')->with('status', 'Email verified successfully.');
    } elseif ($user->role === 'healthcare') {
        return redirect()->route('healthcare.dashboard')->with('status', 'Email verified successfully.');
    }

    return redirect()->route('home')->with('status', 'Email verified successfully.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Public Pages
Route::get('/blood-inventory', [BloodInventoryController::class, 'index'])->name('inventory');
Route::get('/donors', [DonorController::class, 'index'])->name('donors.index');
Route::get('/hospitals', [HospitalInventoryController::class, 'index'])->name('hospitals.index');
Route::get('/find-center', [HospitalInventoryController::class, 'centers'])->name('hospitals.centers');
Route::get('/chat', fn() => view('chat'))->name('chat');

// Contact Us
Route::get('/contact', [MessageController::class, 'contactForm'])->name('contact');
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');

// Old inbox fallback
Route::get('/inbox', [MessageController::class, 'inbox'])->name('inbox.index');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // DONOR BLOOD LETTING SCHEDULING
    Route::get('/donor/schedule', [DonationScheduleController::class, 'create'])->name('donor.schedule');
    Route::post('/donor/schedule', [DonationScheduleController::class, 'store'])->name('donor.schedule.store');
    Route::get('/donor/schedule/availability', [DonationScheduleController::class, 'availability'])->name('donor.schedule.availability');

    // HEALTHCARE SCHEDULE CALENDAR
    Route::get('/healthcare/schedules', [DonationScheduleController::class, 'healthcareIndex'])->name('healthcare.schedules');
    Route::post('/healthcare/schedules/{id}/status', [DonationScheduleController::class, 'updateStatus'])->name('healthcare.schedules.status');

    // Dashboards
    Route::get('/donor/dashboard', [DashboardController::class, 'donor'])->name('donor.dashboard');
    Route::get('/healthcare/dashboard', [DashboardController::class, 'healthcare'])->name('healthcare.dashboard');

    // Account settings
    Route::get('/account/settings', [AccountController::class, 'edit'])->name('account.settings');
    Route::get('/donor/profile', [AccountController::class, 'donorProfile'])->name('donor.profile');

    // Shared update routes
    Route::post('/account/update', [AccountController::class, 'update'])->name('account.update');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');

    // Healthcare Inbox + Replies
    Route::get('/healthcare/inbox', [MessageController::class, 'inbox'])->name('healthcare.inbox');
    Route::post('/healthcare/inbox/{id}/reply', [MessageController::class, 'reply'])->name('healthcare.reply');
    Route::get('/healthcare/analytics', [DashboardController::class, 'healthcareAnalytics'])->name('healthcare.analytics');

    // Donor Inbox
    Route::get('/donor/inbox', [MessageController::class, 'userInbox'])->name('donor.inbox');
    Route::post('/donor/inbox/{id}/reply', [MessageController::class, 'donorReply'])->name('donor.reply');

    // Blood Scanning
    Route::post('/scan-blood', [BloodInventoryController::class, 'scan'])->name('scan.blood');

    // Blood Request from Web
    Route::post('/blood-inventory/request', [BloodInventoryController::class, 'requestFromWeb'])->name('blood.inventory.request');

    // Donor Pages
    Route::get('/donor/rewards', fn() => view('donor.rewards'))->name('donor.rewards');
    Route::get('/donor/history', [DonationController::class, 'history'])->name('donor.history');
});

Route::view('/terms', 'terms');
Route::view('/privacy', 'privacy');

/*
|--------------------------------------------------------------------------
| Chatbot
|--------------------------------------------------------------------------
*/

Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');