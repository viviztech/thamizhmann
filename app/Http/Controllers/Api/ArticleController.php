<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Article::published()->with(['category', 'author']);

        if ($request->has('category')) {
            $query->byCategory($request->category);
        }

        if ($request->has('issue')) {
            $query->byIssue($request->issue);
        }

        if ($request->has('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('excerpt', 'like', "%{$term}%");
            });
        }

        $articles = $query->latest('published_at')->paginate(12);

        return response()->json([
            'data' => $articles->map(fn ($a) => $this->format($a)),
            'meta' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'total' => $articles->total(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $article = Article::published()
            ->with(['category', 'author', 'tags', 'issue', 'seoMeta'])
            ->where('slug', $slug)
            ->firstOrFail();

        $article->increment('view_count');

        return response()->json(['data' => $this->format($article, full: true)]);
    }

    public function featured(): JsonResponse
    {
        $articles = Article::published()
            ->with(['category', 'author'])
            ->featured()
            ->latest('published_at')
            ->take(5)
            ->get();

        return response()->json(['data' => $articles->map(fn ($a) => $this->format($a))]);
    }

    private function format(Article $article, bool $full = false): array
    {
        $data = [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt,
            'featured_image_url' => $article->getFirstMediaUrl('featured_image') ?: null,
            'reading_time' => $article->reading_time,
            'view_count' => $article->view_count,
            'is_featured' => $article->is_featured,
            'published_at' => $article->published_at?->toIso8601String(),
            'category' => $article->category ? [
                'id' => $article->category->id,
                'name' => $article->category->name,
                'slug' => $article->category->slug,
                'color' => $article->category->color,
            ] : null,
            'author' => $article->author ? [
                'id' => $article->author->id,
                'name' => $article->author->name,
            ] : null,
        ];

        if ($full) {
            $data['body'] = $article->body;
            $data['tags'] = $article->tags->map(fn ($t) => ['id' => $t->id, 'name' => $t->name, 'slug' => $t->slug])->toArray();
            $data['issue'] = $article->issue ? [
                'id' => $article->issue->id,
                'title' => $article->issue->title,
                'slug' => $article->issue->slug,
            ] : null;
        }

        return $data;
    }
}
