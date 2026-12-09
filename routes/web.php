<?php

use App\Http\Controllers\Admin\CauseController as AdminCauseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PledgeController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationPledgeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

// ─── Public pages ────────────────────────────────────────────────
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/causes', [PageController::class, 'causes'])->name('causes');
Route::get('/causes/{slug}', [PageController::class, 'causeDetail'])->name('causes.show');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/events', [PageController::class, 'events'])->name('events');
Route::get('/events/{slug}', [PageController::class, 'eventDetail'])->name('events.show');
Route::get('/programs', [PageController::class, 'programs'])->name('programs');
Route::get('/leadership', [PageController::class, 'leadership'])->name('leadership');
Route::get('/get-involved', [PageController::class, 'getInvolved'])->name('get-involved');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/donate', [PageController::class, 'donate'])->name('donate');

// ─── Public form submissions ─────────────────────────────────────
Route::post('/donate/pledge', [DonationPledgeController::class, 'store'])->name('pledge.store');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe.store');

// ─── Auth ────────────────────────────────────────────────────────
Route::get('/admin/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');

// ─── Admin panel ─────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('slides', HeroSlideController::class)->except(['show']);
    Route::resource('causes', AdminCauseController::class)->except(['show']);
    Route::resource('events', AdminEventController::class)->except(['show']);
    Route::resource('team', TeamMemberController::class)->except(['show'])->parameters(['team' => 'team']);

    Route::get('gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
    Route::post('gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
    Route::put('gallery/{photo}', [AdminGalleryController::class, 'update'])->name('gallery.update');
    Route::delete('gallery/{photo}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

    Route::get('pledges', [PledgeController::class, 'index'])->name('pledges.index');
    Route::get('pledges/{pledge}', [PledgeController::class, 'show'])->name('pledges.show');
    Route::patch('pledges/{pledge}/status', [PledgeController::class, 'updateStatus'])->name('pledges.status');
    Route::delete('pledges/{pledge}', [PledgeController::class, 'destroy'])->name('pledges.destroy');

    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('subscribers.index');
    Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');

    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('settings/test-email', [SettingsController::class, 'testEmail'])->name('settings.test-email');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');
});
