<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\Frontend\ArticlePage;
use App\Livewire\Frontend\CategoryPage;
use App\Livewire\Frontend\HomePage;
use App\Livewire\Frontend\IssueDetailPage;
use App\Livewire\Frontend\IssuePage;
use App\Livewire\Frontend\SearchPage;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', HomePage::class)->name('home');
Route::get('/kadurai/{slug}', ArticlePage::class)->name('articles.show');
Route::get('/pakam/{slug}', CategoryPage::class)->name('category.show');
Route::get('/idhazh', IssuePage::class)->name('issues.index');
Route::get('/idhazh/{slug}', IssueDetailPage::class)->name('issues.show');
Route::get('/theda', SearchPage::class)->name('search');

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
