<?php

namespace App\Livewire\Frontend;

use App\Models\Article;
use App\Models\Issue;
use App\Services\MetaTagsService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.magazine')]
class HomePage extends Component
{
    public function boot(MetaTagsService $metaTagsService): void
    {
        $metaTagsService->setHomeMeta();
    }

    public function render()
    {
        $latestIssue = Issue::published()->latest('published_at')->first();

        $featuredArticle = Article::published()
            ->with(['category', 'author'])
            ->featured()
            ->latest('published_at')
            ->first();

        $recentArticles = Article::published()
            ->with(['category', 'author'])
            ->when($featuredArticle, fn ($q) => $q->where('id', '!=', $featuredArticle->id))
            ->latest('published_at')
            ->take(4)
            ->get();

        $trendingArticles = Article::published()
            ->with(['category'])
            ->orderBy('view_count', 'desc')
            ->take(5)
            ->get();

        $pastIssues = Issue::published()
            ->latest('published_at')
            ->skip(1)
            ->take(6)
            ->get();

        return view('livewire.frontend.home-page', compact(
            'latestIssue',
            'featuredArticle',
            'recentArticles',
            'trendingArticles',
            'pastIssues'
        ));
    }
}
