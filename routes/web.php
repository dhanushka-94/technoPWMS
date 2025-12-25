<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PersonalInformationController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PasswordShareController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\CustomBrandingController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\BrandAssetController;
use Illuminate\Support\Facades\Route;

Route::get('/favicon.png', [BrandAssetController::class, 'favicon'])->name('brand.favicon');

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Password Management Routes (Users only, with trial check)
Route::middleware(['auth', 'role:user,super_admin', 'trial'])->group(function () {
    Route::get('/passwords/search', [PasswordController::class, 'search'])->name('passwords.search');
    Route::post('/passwords/{password}/toggle-favorite', [PasswordController::class, 'toggleFavorite'])->name('passwords.toggle-favorite');
    Route::resource('passwords', PasswordController::class);
});

// Personal Information Routes (Users only, with trial check)
Route::middleware(['auth', 'role:user,super_admin', 'trial'])->group(function () {
    Route::resource('personal-info', PersonalInformationController::class);
});

// Support Ticket Routes (All authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/support', [SupportTicketController::class, 'index'])->name('support.index');
    Route::get('/support/create', [SupportTicketController::class, 'create'])->name('support.create');
    Route::post('/support', [SupportTicketController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [SupportTicketController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('support.reply');
});

// Admin Support Ticket Management (Admin & Super Admin only)
Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
    Route::post('/support/{ticket}/status', [SupportTicketController::class, 'updateStatus'])->name('support.update-status');
    Route::post('/support/{ticket}/assign', [SupportTicketController::class, 'assign'])->name('support.assign');
});

// Admin Dashboard Routes (Admin & Super Admin only)
Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

// Super Admin Only Routes
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/admin/users', [AdminDashboardController::class, 'users'])->name('admin.users');
    Route::post('/admin/users/{user}/status', [AdminDashboardController::class, 'updateUserStatus'])->name('admin.users.status');
    Route::post('/admin/users/{user}/subscription', [AdminDashboardController::class, 'updateUserSubscription'])->name('admin.users.subscription');
    
    // Subscription Management
    Route::get('/admin/subscriptions', [AdminDashboardController::class, 'subscriptions'])->name('admin.subscriptions');
    Route::post('/admin/users/{user}/subscription-admin', [AdminDashboardController::class, 'updateSubscriptionAdmin'])->name('admin.users.subscription-admin');
    Route::post('/admin/users/{user}/toggle-status', [AdminDashboardController::class, 'toggleUserStatus'])->name('admin.users.toggle-status');
});

// Password Sharing Routes (Premium & Business plans only)
Route::middleware(['auth'])->group(function () {
    Route::get('/password-shares', [PasswordShareController::class, 'index'])->name('password-shares.index');
    Route::get('/passwords/{password}/share', [PasswordShareController::class, 'create'])->name('password-shares.create');
    Route::post('/passwords/{password}/share', [PasswordShareController::class, 'store'])->name('password-shares.store');
    Route::get('/password-shares/{passwordShare}', [PasswordShareController::class, 'show'])->name('password-shares.show');
    Route::put('/password-shares/{passwordShare}', [PasswordShareController::class, 'update'])->name('password-shares.update');
    Route::delete('/password-shares/{passwordShare}', [PasswordShareController::class, 'destroy'])->name('password-shares.destroy');
});

// Team Management Routes (Business plan only)
Route::middleware(['auth'])->group(function () {
    Route::resource('teams', TeamController::class);
    Route::post('/teams/{team}/members', [TeamController::class, 'addMember'])->name('teams.add-member');
    Route::delete('/teams/{team}/members/{member}', [TeamController::class, 'removeMember'])->name('teams.remove-member');
    Route::put('/teams/{team}/members/{member}/role', [TeamController::class, 'updateMemberRole'])->name('teams.update-member-role');
});

// Import/Export Routes (Premium & Business plans only)
Route::middleware(['auth'])->group(function () {
    Route::get('/import-export', [ImportExportController::class, 'index'])->name('import-export.index');
    
    // Export routes
    Route::get('/export/passwords/csv', [ImportExportController::class, 'exportPasswordsCsv'])->name('export.passwords.csv');
    Route::get('/export/passwords/json', [ImportExportController::class, 'exportPasswordsJson'])->name('export.passwords.json');
    Route::get('/export/personal-info/json', [ImportExportController::class, 'exportPersonalInfoJson'])->name('export.personal-info.json');
    Route::get('/export/all/json', [ImportExportController::class, 'exportAllJson'])->name('export.all.json');
    
    // Import routes
    Route::post('/import/passwords/csv', [ImportExportController::class, 'importPasswordsCsv'])->name('import.passwords.csv');
    Route::post('/import/passwords/json', [ImportExportController::class, 'importPasswordsJson'])->name('import.passwords.json');
    Route::post('/import/personal-info/json', [ImportExportController::class, 'importPersonalInfoJson'])->name('import.personal-info.json');
});

// Custom Branding Routes (Business plan only)
Route::middleware(['auth'])->group(function () {
    Route::get('/branding', [CustomBrandingController::class, 'edit'])->name('branding.edit');
    Route::post('/branding', [CustomBrandingController::class, 'update'])->name('branding.update');
    Route::delete('/branding/logo', [CustomBrandingController::class, 'deleteLogo'])->name('branding.delete-logo');
    Route::delete('/branding/favicon', [CustomBrandingController::class, 'deleteFavicon'])->name('branding.delete-favicon');
});

// Activity Logs Routes (Business & Super Admin only)
Route::middleware(['auth'])->group(function () {
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

// Subscription Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/subscription/plans', [SubscriptionController::class, 'plans'])->name('subscription.plans');
    Route::post('/subscription/upgrade', [SubscriptionController::class, 'upgrade'])->name('subscription.upgrade');
    Route::get('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
});

// Payment Routes (PayHere Integration)
Route::middleware(['auth'])->group(function () {
    Route::post('/payment/checkout', [App\Http\Controllers\PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::get('/payment/history', [App\Http\Controllers\PaymentController::class, 'history'])->name('payment.history');
    Route::get('/payment/{payment}', [App\Http\Controllers\PaymentController::class, 'show'])->name('payment.show');
});

// PayHere Callback Routes (no auth middleware)
Route::get('/payment/return', [App\Http\Controllers\PaymentController::class, 'return'])->name('payment.return');
Route::get('/payment/cancel', [App\Http\Controllers\PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/payment/notify', [App\Http\Controllers\PaymentController::class, 'notify'])->name('payment.notify');

// New PayHere Controller Routes (Following Official API)
Route::middleware(['auth'])->group(function () {
    Route::post('/payhere/pay', [App\Http\Controllers\PayHereController::class, 'pay'])->name('payhere.pay');
});

// PayHere Callback Routes (no auth middleware - must be publicly accessible)
Route::post('/payhere/notify', [App\Http\Controllers\PayHereController::class, 'notify'])->name('payhere.notify');
Route::get('/payhere/success', [App\Http\Controllers\PayHereController::class, 'success'])->name('payhere.success');
Route::get('/payhere/cancel', [App\Http\Controllers\PayHereController::class, 'cancel'])->name('payhere.cancel');

require __DIR__.'/auth.php';
