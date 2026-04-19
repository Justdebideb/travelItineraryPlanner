<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('itineraries', ItineraryController::class);
    Route::get('/itineraries/{itinerary}/export-pdf', [ItineraryController::class, 'exportPdf'])->name('itineraries.export-pdf');
    Route::get('/itineraries/{itinerary}/full-details', [ItineraryController::class, 'getFullDetails']);

    // Destination routes (nested under itineraries)
    Route::get('/itineraries/{itinerary}/destinations/create', [App\Http\Controllers\DestinationController::class, 'create'])->name('destinations.create');
    Route::post('/itineraries/{itinerary}/destinations', [App\Http\Controllers\DestinationController::class, 'store'])->name('destinations.store');
    Route::get('/itineraries/{itinerary}/destinations/{destination}/edit', [App\Http\Controllers\DestinationController::class, 'edit'])->name('destinations.edit');
    Route::put('/itineraries/{itinerary}/destinations/{destination}', [App\Http\Controllers\DestinationController::class, 'update'])->name('destinations.update');
    Route::delete('/itineraries/{itinerary}/destinations/{destination}', [App\Http\Controllers\DestinationController::class, 'destroy'])->name('destinations.destroy');

    Route::get('/itineraries/{itinerary}/share', [ShareController::class, 'showShareForm'])->name('itineraries.share-form');
    Route::post('/itineraries/{itinerary}/share', [ShareController::class, 'share'])->name('itineraries.share');
    Route::delete('/itineraries/{itinerary}/share/{share}', [ShareController::class, 'revokeShare'])->name('itineraries.revoke-share');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
        Route::post('/admin/users/{user}/toggle-status', [App\Http\Controllers\AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle-status');
        Route::post('/admin/users/{user}/change-role', [App\Http\Controllers\AdminController::class, 'changeUserRole'])->name('admin.users.change-role');
        Route::delete('/admin/users/{user}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.delete');
        Route::get('/admin/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/admin/reports/popular-destinations', [ReportController::class, 'popularDestinations'])->name('reports.popular-destinations');
        Route::get('/admin/reports/monthly-trends', [ReportController::class, 'monthlyTrends'])->name('reports.monthly-trends');
        Route::get('/admin/reports/itinerary-summary', [ReportController::class, 'itinerarySummary'])->name('reports.itinerary-summary');
        Route::get('/admin/reports/shared-itineraries', [ReportController::class, 'sharedItineraries'])->name('reports.shared-itineraries');
        Route::get('/admin/reports/cost-overview', [ReportController::class, 'costOverview'])->name('reports.cost-overview');

        // PDF Export routes
        Route::get('/admin/reports/popular-destinations/export', [ReportController::class, 'popularDestinations'])->name('reports.popular-destinations.export');
        Route::get('/admin/reports/monthly-trends/export', [ReportController::class, 'monthlyTrends'])->name('reports.monthly-trends.export');
        Route::get('/admin/reports/itinerary-summary/export', [ReportController::class, 'itinerarySummary'])->name('reports.itinerary-summary.export');
        Route::get('/admin/reports/shared-itineraries/export', [ReportController::class, 'sharedItineraries'])->name('reports.shared-itineraries.export');
        Route::get('/admin/reports/cost-overview/export', [ReportController::class, 'costOverview'])->name('reports.cost-overview.export');
    });
});

Route::get('/shared/{token}', [ShareController::class, 'viewShared'])->name('shared.itinerary');
