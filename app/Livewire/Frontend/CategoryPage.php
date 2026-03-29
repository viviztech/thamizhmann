<?php

namespace App\Livewire\Frontend;

use App\Models\Article;
use App\Models\Category;
use App\Services\MetaTagsService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.magazine')]
class CategoryPage extends Component
{
    use WithPagination;

    public Category $category;

    public function boot(MetaTagsService $metaTagsService): void
    {
        if ($this->category->exists) {
            $metaTagsService->setCategoryMeta($this->category);
        }
    }

    public function mount(string $slug): void
    {
        $this->category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function render()
    {
        $articles = Article::published()
            ->with(['category', 'author'])
            ->where('category_id', $this->category->id)
            ->latest('published_at')
            ->paginate(config('thamizhmann.pagination.articles', 12));

        return view('livewire.frontend.category-page', compact('articles'));
    }
}
