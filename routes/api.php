<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\IssueController;
use App\Http\Controllers\Api\NewsletterController;
use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;

// Public API routes
Route::prefix('v1')->group(function () {
    // Articles
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/{slug}', [ArticleController::class, 'show']);
    Route::get('/featured', [ArticleController::class, 'featured']);

    // Issues
    Route::get('/issues', [IssueController::class, 'index']);
    Route::get('/issues/{slug}', [IssueController::class, 'show']);
    Route::get('/issues/{slug}/pdf', [IssueController::class, 'pdf']);

    // Categories & Tags
    Route::get('/categories', [CategoryController::class, 'index']);

    // Search
    Route::get('/search', [SearchController::class, 'search']);

    // Newsletter (public)
    Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);

    // Auth
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
    });
});
