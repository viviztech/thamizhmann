<?php

namespace App\Livewire\Frontend;

use App\Models\Article;
use App\Models\ArticleView;
use App\Services\MetaTagsService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.magazine')]
class ArticlePage extends Component
{
    public Article $article;

    public function boot(MetaTagsService $metaTagsService): void
    {
        if ($this->article->exists) {
            $metaTagsService->setArticleMeta($this->article);
        }
    }

    public function mount(string $slug): void
    {
        $this->article = Article::published()
            ->with(['category', 'author', 'issue', 'tags', 'seoMeta'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Track view
        ArticleView::create([
            'article_id' => $this->article->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'session_id' => session()->getId(),
            'viewed_at' => now(),
        ]);

        $this->article->increment('view_count');
    }

    public function render()
    {
        $relatedArticles = Article::published()
            ->with(['category', 'author'])
            ->where('category_id', $this->article->category_id)
            ->where('id', '!=', $this->article->id)
            ->take(3)
            ->get();

        return view('livewire.frontend.article-page', compact('relatedArticles'));
    }
}
