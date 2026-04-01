<?php

use App\Http\Controllers\AdTrackingController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Frontend\ArticlePage;
use App\Livewire\Frontend\CategoryPage;
use App\Livewire\Frontend\HomePage;
use App\Livewire\Frontend\IssueDetailPage;
use App\Livewire\Frontend\IssuePage;
use App\Livewire\Frontend\SearchPage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', HomePage::class)->name('home');
Route::get('/kadurai/{slug}', ArticlePage::class)->name('articles.show');
Route::get('/pakam/{slug}', CategoryPage::class)->name('category.show');
Route::get('/idhazh', IssuePage::class)->name('issues.index');
Route::get('/idhazh/{slug}', IssueDetailPage::class)->name('issues.show');
Route::get('/theda', SearchPage::class)->name('search');

// Sitemap — serve static file, regenerate on-the-fly if missing
Route::get('/sitemap.xml', function () {
    $path = public_path('sitemap.xml');
    if (!file_exists($path)) {
        Artisan::call('sitemap:generate');
    }
    return response()->file($path, ['Content-Type' => 'application/xml']);
});

// Ad Tracking Routes
Route::post('/ads/{advertisement}/impression', [AdTrackingController::class, 'impression'])->name('ads.impression');
Route::get('/ads/{advertisement}/click', [AdTrackingController::class, 'click'])->name('ads.click');

// Auth Routes
Route::get('/dashboard', function () {
    return redirect('/thamizhmann-admin');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
