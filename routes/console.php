<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Spatie\Sitemap\SitemapGenerator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Publish scheduled articles
Schedule::call(function () {
    \App\Models\Article::where('status', 'scheduled')
        ->where('published_at', '<=', now())
        ->update(['status' => 'published']);
})->everyMinute();

// Clear response cache daily
Schedule::command('responsecache:clear')->daily();

// Generate sitemap daily
Schedule::command('sitemap:generate')->daily();
