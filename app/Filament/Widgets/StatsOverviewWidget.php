<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Issue;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('கட்டுரைகள்', Article::count())
                ->description(Article::where('status', 'published')->count() . ' வெளியிடப்பட்டது')
                ->icon('heroicon-o-document-text')
                ->color('primary'),

            Stat::make('இதழ்கள்', Issue::count())
                ->description(Issue::where('status', 'published')->count() . ' வெளியிடப்பட்டது')
                ->icon('heroicon-o-book-open')
                ->color('success'),

            Stat::make('சந்தாதாரர்கள்', Subscriber::active()->count())
                ->description('மொத்தம் ' . Subscriber::count())
                ->icon('heroicon-o-envelope')
                ->color('info'),

            Stat::make('பதிவிறக்கங்கள்', Issue::sum('downloads_count'))
                ->description('PDF இதழ் பதிவிறக்கங்கள்')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('warning'),
        ];
    }
}
