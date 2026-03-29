<?php

namespace App\Livewire\Frontend;

use App\Models\Article;
use App\Models\Issue;
use App\Services\MetaTagsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.magazine')]
class SearchPage extends Component
{
    #[Url(as: 'q')]
    public string $query = '';

    public function boot(MetaTagsService $metaTagsService): void
    {
        $metaTagsService->setSearchMeta($this->query);
    }

    public function render()
    {
        $articles = collect();
        $issues = collect();

        if (strlen($this->query) >= 2) {
            $articles = Article::published()
                ->with(['category', 'author'])
                ->where(function ($q) {
                    $q->where('title', 'like', "%{$this->query}%")
                      ->orWhere('excerpt', 'like', "%{$this->query}%")
                      ->orWhere('body', 'like', "%{$this->query}%");
                })
                ->take(20)
                ->get();

            $issues = Issue::published()
                ->where(function ($q) {
                    $q->where('title', 'like', "%{$this->query}%")
                      ->orWhere('description', 'like', "%{$this->query}%");
                })
                ->take(5)
                ->get();
        }

        return view('livewire.frontend.search-page', compact('articles', 'issues'));
    }
}
