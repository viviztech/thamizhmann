<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Issue;
use Illuminate\Http\JsonResponse;

class IssueController extends Controller
{
    public function index(): JsonResponse
    {
        $issues = Issue::published()
            ->latest('published_at')
            ->paginate(12);

        return response()->json([
            'data' => $issues->map(fn ($i) => $this->format($i)),
            'meta' => [
                'current_page' => $issues->currentPage(),
                'last_page' => $issues->lastPage(),
                'total' => $issues->total(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $issue = Issue::published()
            ->with(['articles.category'])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['data' => $this->format($issue, full: true)]);
    }

    public function pdf(string $slug): JsonResponse
    {
        $issue = Issue::published()->where('slug', $slug)->firstOrFail();

        $pdfUrl = $issue->getFirstMediaUrl('pdf') ?: $issue->pdf_path;

        if (!$pdfUrl) {
            return response()->json(['message' => 'PDF கிடைக்கவில்லை'], 404);
        }

        $issue->increment('downloads_count');

        return response()->json(['url' => $pdfUrl]);
    }

    private function format(Issue $issue, bool $full = false): array
    {
        $data = [
            'id' => $issue->id,
            'title' => $issue->title,
            'slug' => $issue->slug,
            'month' => $issue->month,
            'month_name' => $issue->month_name,
            'year' => $issue->year,
            'volume_number' => $issue->volume_number,
            'issue_number' => $issue->issue_number,
            'cover_image_url' => $issue->getFirstMediaUrl('cover_image') ?: null,
            'has_pdf' => (bool) ($issue->getFirstMediaUrl('pdf') ?: $issue->pdf_path),
            'downloads_count' => $issue->downloads_count,
            'published_at' => $issue->published_at?->toIso8601String(),
        ];

        if ($full) {
            $data['description'] = $issue->description;
            $data['articles'] = $issue->articles->map(fn ($a) => [
                'id' => $a->id,
                'title' => $a->title,
                'slug' => $a->slug,
                'excerpt' => $a->excerpt,
                'reading_time' => $a->reading_time,
                'category' => $a->category ? ['name' => $a->category->name, 'color' => $a->category->color] : null,
            ])->toArray();
        }

        return $data;
    }
}
