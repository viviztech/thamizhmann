<?php

namespace App\Services;

use Anthropic\Client as AnthropicClient;
use App\Models\Article;
use App\Models\Issue;
use Exception;
use Illuminate\Support\Facades\Log;

class AiSeoService
{
    private string $model;

    public function __construct()
    {
        $this->model = env('ANTHROPIC_MODEL', 'claude-sonnet-4-6');
    }

    public function generateArticleSeo(Article $article): array
    {
        $body = strip_tags($article->body ?? '');
        $excerpt = mb_substr($body, 0, 1000);
        $title = $article->title;
        $categoryName = $article->category?->name ?? 'Unknown';

        $prompt = <<<PROMPT
You are an SEO expert specializing in Tamil-language content for a monthly magazine called "தமிழ்மண்" (Thamizhmann).

Analyze this Tamil magazine article and generate SEO metadata. Respond ONLY with valid JSON, no other text.

Article Title: {$title}
Category: {$categoryName}
Excerpt: {$excerpt}

Generate the following SEO fields:
1. meta_title: Max 60 characters. Include the article title and "தமிழ்மண்". Tamil preferred.
2. meta_description: Max 155 characters. Compelling summary in Tamil that includes the focus keyword naturally.
3. meta_keywords: 5-8 relevant Tamil keywords, comma-separated.
4. og_title: Open Graph title, can be slightly different/longer than meta_title. Max 95 chars.
5. og_description: Open Graph description. Max 200 chars. Engaging Tamil text.
6. focus_keyword: Single most important keyword (Tamil word or phrase) for this article.
7. readability_score: Score from 0-100 based on Tamil text complexity (higher = more readable for general audience).
8. readability_suggestions: Array of 2-3 Tamil-language readability improvement suggestions.
9. keyword_density: Object with top 5 keywords and their estimated density percentage (e.g. {"keyword": 2.5}).

Respond with this exact JSON structure:
{
  "meta_title": "...",
  "meta_description": "...",
  "meta_keywords": "...",
  "og_title": "...",
  "og_description": "...",
  "focus_keyword": "...",
  "readability_score": 75,
  "readability_suggestions": ["...", "..."],
  "keyword_density": {"keyword1": 2.5, "keyword2": 1.8}
}
PROMPT;

        return $this->callClaude($prompt);
    }

    public function generateIssueSeo(Issue $issue): array
    {
        $description = $issue->description ?? '';
        $issueTitle = $issue->title;
        $monthName = $issue->month_name;
        $year = $issue->year;
        $volumeNumber = $issue->volume_number;
        $issueNumber = $issue->issue_number;

        $prompt = <<<PROMPT
You are an SEO expert specializing in Tamil-language content for "தமிழ்மண்" (Thamizhmann), a Tamil monthly magazine.

Analyze this magazine issue and generate SEO metadata. Respond ONLY with valid JSON, no other text.

Issue Title: {$issueTitle}
Month/Year: {$monthName} {$year}
Volume: {$volumeNumber}, Issue: {$issueNumber}
Description: {$description}

Generate the following SEO fields:
1. meta_title: Max 60 characters. Include the issue details and "தமிழ்மண்". Tamil preferred.
2. meta_description: Max 155 characters. Compelling Tamil description that mentions the month and year.
3. meta_keywords: 5-8 relevant Tamil keywords for this issue, comma-separated.
4. og_title: Open Graph title for social sharing. Max 95 chars.
5. og_description: Engaging description for social sharing. Max 200 chars in Tamil.
6. focus_keyword: Single most important keyword for this issue.
7. readability_score: Score from 0-100 for the issue description readability.
8. readability_suggestions: Array of 1-2 suggestions for the issue description.
9. keyword_density: Object with top 5 keywords and estimated density percentage.

Respond with this exact JSON structure:
{
  "meta_title": "...",
  "meta_description": "...",
  "meta_keywords": "...",
  "og_title": "...",
  "og_description": "...",
  "focus_keyword": "...",
  "readability_score": 85,
  "readability_suggestions": ["...", "..."],
  "keyword_density": {"keyword1": 2.5, "keyword2": 1.8}
}
PROMPT;

        return $this->callClaude($prompt);
    }

    private function callClaude(string $prompt): array
    {
        try {
            $client = new AnthropicClient(
                apiKey: config('services.anthropic.key'),
            );

            $response = $client->messages->create([
                'model' => $this->model,
                'max_tokens' => 1024,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            $content = $response->content[0]->text ?? '';
            $content = trim($content);

            // Strip markdown code blocks if present
            if (str_starts_with($content, '```')) {
                $content = preg_replace('/^```(?:json)?\n?/', '', $content);
                $content = preg_replace('/\n?```$/', '', $content);
            }

            $data = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('AiSeoService: Invalid JSON from Claude', ['content' => $content]);
                return [];
            }

            return $data;
        } catch (Exception $e) {
            Log::error('AiSeoService: Claude API error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    public function applyToArticle(Article $article, array $seoData): void
    {
        if (empty($seoData)) {
            return;
        }

        $article->seoMeta()->updateOrCreate(
            ['seoable_id' => $article->id, 'seoable_type' => Article::class],
            [
                'meta_title' => $seoData['meta_title'] ?? null,
                'meta_description' => $seoData['meta_description'] ?? null,
                'meta_keywords' => $seoData['meta_keywords'] ?? null,
                'og_title' => $seoData['og_title'] ?? null,
                'og_description' => $seoData['og_description'] ?? null,
                'focus_keyword' => $seoData['focus_keyword'] ?? null,
                'readability_score' => $seoData['readability_score'] ?? null,
                'keyword_density' => $seoData['keyword_density'] ?? null,
                'ai_suggestions' => $seoData['readability_suggestions'] ?? null,
                'ai_generated' => true,
            ]
        );
    }

    public function applyToIssue(Issue $issue, array $seoData): void
    {
        if (empty($seoData)) {
            return;
        }

        $issue->seoMeta()->updateOrCreate(
            ['seoable_id' => $issue->id, 'seoable_type' => Issue::class],
            [
                'meta_title' => $seoData['meta_title'] ?? null,
                'meta_description' => $seoData['meta_description'] ?? null,
                'meta_keywords' => $seoData['meta_keywords'] ?? null,
                'og_title' => $seoData['og_title'] ?? null,
                'og_description' => $seoData['og_description'] ?? null,
                'focus_keyword' => $seoData['focus_keyword'] ?? null,
                'readability_score' => $seoData['readability_score'] ?? null,
                'keyword_density' => $seoData['keyword_density'] ?? null,
                'ai_suggestions' => $seoData['readability_suggestions'] ?? null,
                'ai_generated' => true,
            ]
        );
    }
}
