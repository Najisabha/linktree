<?php

use App\Http\Controllers\Admin\AdminBannedUserController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminUserCommentController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminUserRequestController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\LinkRedirectController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserCommentController;
use App\Http\Controllers\UserRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/go/{link}', LinkRedirectController::class)->name('link.redirect');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/dashboard/subscription', [SubscriptionController::class, 'index'])->name('dashboard.subscription');
    Route::post('/dashboard/subscription/upgrade', [SubscriptionController::class, 'upgrade'])->name('dashboard.subscription.upgrade');

    Route::post('/dashboard/requests', [UserRequestController::class, 'store'])->name('dashboard.requests.store');
    Route::post('/dashboard/comments', [UserCommentController::class, 'store'])->name('dashboard.comments.store');

    Route::resource('dashboard/pages', PageController::class)
        ->names('dashboard.pages')
        ->except(['index', 'show']);

    Route::post('dashboard/pages/{page}/links/reorder', [LinkController::class, 'reorder'])
        ->name('dashboard.pages.links.reorder');

    Route::post('dashboard/pages/{page}/links', [LinkController::class, 'store'])
        ->name('dashboard.pages.links.store');

    Route::put('dashboard/pages/{page}/links/{link}', [LinkController::class, 'update'])
        ->name('dashboard.pages.links.update');

    Route::delete('dashboard/pages/{page}/links/{link}', [LinkController::class, 'destroy'])
        ->name('dashboard.pages.links.destroy');

    Route::get('dashboard/pages/{page}/qr', [PageController::class, 'downloadQr'])
        ->name('dashboard.pages.qr.download');

    Route::get('/dashboard/analytics/sources', [AnalyticsController::class, 'sources'])
        ->name('dashboard.analytics.sources');

    Route::get('/dashboard/analytics/countries', [AnalyticsController::class, 'countries'])
        ->name('dashboard.analytics.countries');

    Route::get('/dashboard/analytics/devices', [AnalyticsController::class, 'devices'])
        ->name('dashboard.analytics.devices');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/dashboard', [AdminUserController::class, 'dashboard'])->name('users.dashboard');
    Route::patch('/users/{user}/toggle-ban', [AdminUserController::class, 'toggleBan'])->name('users.toggle-ban');
    Route::patch('/users/{user}/approve', [AdminUserController::class, 'approve'])->name('users.approve');

    Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/banned-users', [AdminBannedUserController::class, 'index'])->name('banned-users.index');

    Route::get('/requests', [AdminUserRequestController::class, 'index'])->name('requests.index');
    Route::patch('/requests/{userRequest}', [AdminUserRequestController::class, 'update'])->name('requests.update');

    Route::get('/comments', [AdminUserCommentController::class, 'index'])->name('comments.index');
    Route::post('/comments/{user}', [AdminUserCommentController::class, 'store'])->name('comments.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/{slug}', PublicPageController::class)->name('page.show');
