<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Issue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $q = $request->string('q')->trim();

        if ($q->length() < 2) {
            return response()->json(['data' => ['articles' => [], 'issues' => []]]);
        }

        $articles = Article::published()
            ->with(['category'])
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('excerpt', 'like', "%{$q}%");
            })
            ->take(10)
            ->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'title' => $a->title,
                'slug' => $a->slug,
                'excerpt' => $a->excerpt,
                'category' => $a->category?->name,
                'featured_image_url' => $a->getFirstMediaUrl('featured_image') ?: null,
            ]);

        $issues = Issue::published()
            ->where('title', 'like', "%{$q}%")
            ->take(3)
            ->get()
            ->map(fn ($i) => [
                'id' => $i->id,
                'title' => $i->title,
                'slug' => $i->slug,
                'cover_image_url' => $i->getFirstMediaUrl('cover_image') ?: null,
            ]);

        return response()->json([
            'data' => [
                'articles' => $articles,
                'issues' => $issues,
            ],
        ]);
    }
}
