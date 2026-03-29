<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use App\Models\Issue;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\TwitterCard;

class MetaTagsService
{
    private string $siteName = 'தமிழ்மண்';
    private string $siteUrl;
    private string $defaultDescription = 'தமிழர்களின் மாத இதழ். அரசியல், சமூகம், கலை மற்றும் இலக்கியம் பற்றிய ஆழமான கட்டுரைகள்.';

    public function __construct()
    {
        $this->siteUrl = config('app.url');
    }

    public function setHomeMeta(): void
    {
        $title = $this->siteName . ' — தமிழ் மாத இதழ்';

        SEOMeta::setTitle($title);
        SEOMeta::setTitleSeparator(' | ');
        SEOMeta::setTitleDefault($this->siteName);
        SEOMeta::setDescription($this->defaultDescription);
        SEOMeta::setCanonical(url('/'));
        SEOMeta::setRobots('index,follow');
        SEOMeta::addMeta('og:locale', 'ta_IN');

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($this->defaultDescription);
        OpenGraph::setUrl(url('/'));
        OpenGraph::setType('website');
        OpenGraph::setSiteName($this->siteName);

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($this->defaultDescription);

        JsonLd::setType('WebSite');
        JsonLd::setTitle($title);
        JsonLd::setDescription($this->defaultDescription);
        JsonLd::addValue('url', url('/'));
        JsonLd::addValue('inLanguage', 'ta');
        JsonLd::addValue('potentialAction', [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => url('/theda') . '?q={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ]);
    }

    public function setArticleMeta(Article $article): void
    {
        $seoMeta = $article->relationLoaded('seoMeta') ? $article->seoMeta : $article->load('seoMeta')->seoMeta;

        $title = $seoMeta?->meta_title ?? $article->title;
        $description = $seoMeta?->meta_description
            ?? $article->excerpt
            ?? substr(strip_tags($article->body ?? ''), 0, 160);
        $canonical = $seoMeta?->canonical_url ?? route('articles.show', $article->slug);
        $robots = $seoMeta?->robots ?? 'index,follow';

        SEOMeta::setTitle($title);
        SEOMeta::setTitleSeparator(' | ');
        SEOMeta::setTitleDefault($this->siteName);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical($canonical);
        SEOMeta::setRobots($robots);
        SEOMeta::addMeta('og:locale', 'ta_IN');

        if ($seoMeta?->meta_keywords) {
            SEOMeta::setKeywords($seoMeta->meta_keywords);
        }

        $ogTitle = $seoMeta?->og_title ?? $title;
        $ogDescription = $seoMeta?->og_description ?? $description;
        $imageUrl = $article->getFirstMediaUrl('featured_image') ?: null;

        OpenGraph::setTitle($ogTitle);
        OpenGraph::setDescription($ogDescription);
        OpenGraph::setUrl($canonical);
        OpenGraph::setType('article');
        OpenGraph::setSiteName($this->siteName);

        if ($imageUrl) {
            OpenGraph::addImage($imageUrl);
        }

        $author = $article->relationLoaded('author') ? $article->author : $article->load('author')->author;
        $category = $article->relationLoaded('category') ? $article->category : $article->load('category')->category;
        $tags = $article->relationLoaded('tags') ? $article->tags : $article->load('tags')->tags;

        OpenGraph::setArticle([
            'published_time' => $article->published_at?->toIso8601String(),
            'modified_time' => $article->updated_at->toIso8601String(),
            'author' => $author?->name,
            'section' => $category?->name,
            'tag' => $tags->pluck('name')->toArray(),
        ]);

        TwitterCard::setType($seoMeta?->twitter_card ?? 'summary_large_image');
        TwitterCard::setTitle($ogTitle);
        TwitterCard::setDescription($ogDescription);

        if ($imageUrl) {
            TwitterCard::setImage($imageUrl);
        }

        $this->setArticleSchema($article, $title, $description, $canonical, $imageUrl, $author, $category);
    }

    public function setIssueMeta(Issue $issue): void
    {
        $seoMeta = $issue->relationLoaded('seoMeta') ? $issue->seoMeta : $issue->load('seoMeta')->seoMeta;

        $defaultTitle = $issue->title . ' — ' . $issue->month_name . ' ' . $issue->year . ' | ' . $this->siteName;
        $title = $seoMeta?->meta_title ?? $defaultTitle;
        $description = $seoMeta?->meta_description
            ?? $issue->description
            ?? $issue->title . ' — ' . $this->siteName . ' ' . $issue->month_name . ' ' . $issue->year . ' இதழ்.';
        $canonical = $seoMeta?->canonical_url ?? route('issues.show', $issue->slug);
        $coverUrl = $issue->getFirstMediaUrl('cover_image') ?: null;

        SEOMeta::setTitle($title);
        SEOMeta::setTitleSeparator(' | ');
        SEOMeta::setTitleDefault($this->siteName);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical($canonical);
        SEOMeta::setRobots($seoMeta?->robots ?? 'index,follow');
        SEOMeta::addMeta('og:locale', 'ta_IN');

        if ($seoMeta?->meta_keywords) {
            SEOMeta::setKeywords($seoMeta->meta_keywords);
        }

        $ogTitle = $seoMeta?->og_title ?? $title;
        $ogDescription = $seoMeta?->og_description ?? $description;

        OpenGraph::setTitle($ogTitle);
        OpenGraph::setDescription($ogDescription);
        OpenGraph::setUrl($canonical);
        OpenGraph::setType('book');
        OpenGraph::setSiteName($this->siteName);

        if ($coverUrl) {
            OpenGraph::addImage($coverUrl);
        }

        TwitterCard::setType($seoMeta?->twitter_card ?? 'summary_large_image');
        TwitterCard::setTitle($ogTitle);
        TwitterCard::setDescription($ogDescription);

        if ($coverUrl) {
            TwitterCard::setImage($coverUrl);
        }

        $this->setIssueSchema($issue, $title, $description, $canonical, $coverUrl);
    }

    public function setCategoryMeta(Category $category): void
    {
        $title = $category->name . ' கட்டுரைகள் | ' . $this->siteName;
        $description = $category->description
            ?? $category->name . ' பிரிவில் உள்ள அனைத்து கட்டுரைகளும். ' . $this->siteName . ' மாத இதழிலிருந்து.';
        $canonical = route('category.show', $category->slug);

        SEOMeta::setTitle($title);
        SEOMeta::setTitleSeparator(' | ');
        SEOMeta::setTitleDefault($this->siteName);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical($canonical);
        SEOMeta::setRobots('index,follow');
        SEOMeta::addMeta('og:locale', 'ta_IN');

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl($canonical);
        OpenGraph::setType('website');
        OpenGraph::setSiteName($this->siteName);

        TwitterCard::setType('summary');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);

        JsonLd::setType('CollectionPage');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        JsonLd::addValue('url', $canonical);
        JsonLd::addValue('inLanguage', 'ta');
        JsonLd::addValue('isPartOf', [
            '@type' => 'WebSite',
            'name' => $this->siteName,
            'url' => $this->siteUrl,
        ]);
    }

    public function setIssuesListMeta(): void
    {
        $title = 'இதழ்கள் | ' . $this->siteName;
        $description = $this->siteName . ' இதழ்களின் முழு தொகுப்பு. மாதாந்திர PDF இதழ்களை படிக்கவும் பதிவிறக்கவும்.';
        $canonical = route('issues.index');

        SEOMeta::setTitle($title);
        SEOMeta::setTitleSeparator(' | ');
        SEOMeta::setTitleDefault($this->siteName);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical($canonical);
        SEOMeta::setRobots('index,follow');
        SEOMeta::addMeta('og:locale', 'ta_IN');

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl($canonical);
        OpenGraph::setType('website');
        OpenGraph::setSiteName($this->siteName);

        TwitterCard::setType('summary');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);

        JsonLd::setType('CollectionPage');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        JsonLd::addValue('url', $canonical);
        JsonLd::addValue('inLanguage', 'ta');
    }

    public function setSearchMeta(string $query = ''): void
    {
        $title = $query ? "'{$query}' தேடல் முடிவுகள் | {$this->siteName}" : "தேடல் | {$this->siteName}";
        $description = $query
            ? "'{$query}' என்பதற்கான தேடல் முடிவுகள் — {$this->siteName}"
            : $this->siteName . ' இல் தேடுக.';

        SEOMeta::setTitle($title);
        SEOMeta::setTitleSeparator(' | ');
        SEOMeta::setTitleDefault($this->siteName);
        SEOMeta::setDescription($description);
        SEOMeta::setRobots('noindex,follow');
        SEOMeta::addMeta('og:locale', 'ta_IN');

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setSiteName($this->siteName);

        TwitterCard::setType('summary');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
    }

    protected function setArticleSchema(
        Article $article,
        string $title,
        string $description,
        string $canonical,
        ?string $imageUrl,
        $author,
        $category,
    ): void {
        JsonLd::setType('Article');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        JsonLd::addValue('headline', $title);
        JsonLd::addValue('inLanguage', 'ta');
        JsonLd::addValue('datePublished', $article->published_at?->toIso8601String());
        JsonLd::addValue('dateModified', $article->updated_at->toIso8601String());
        JsonLd::addValue('url', $canonical);

        if ($imageUrl) {
            JsonLd::addValue('image', [
                '@type' => 'ImageObject',
                'url' => $imageUrl,
            ]);
        }

        JsonLd::addValue('author', [
            '@type' => 'Person',
            'name' => $author?->name ?? $this->siteName,
        ]);

        JsonLd::addValue('publisher', [
            '@type' => 'Organization',
            'name' => $this->siteName,
            'url' => $this->siteUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo.png'),
            ],
        ]);

        JsonLd::addValue('mainEntityOfPage', [
            '@type' => 'WebPage',
            '@id' => $canonical,
        ]);

        if ($article->reading_time) {
            JsonLd::addValue('timeRequired', 'PT' . $article->reading_time . 'M');
        }

        if ($category) {
            JsonLd::addValue('articleSection', $category->name);
        }
    }

    protected function setIssueSchema(
        Issue $issue,
        string $title,
        string $description,
        string $canonical,
        ?string $coverUrl,
    ): void {
        JsonLd::setType('PublicationIssue');
        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        JsonLd::addValue('name', $title);
        JsonLd::addValue('inLanguage', 'ta');
        JsonLd::addValue('issueNumber', $issue->issue_number);
        JsonLd::addValue('datePublished', $issue->published_at?->toIso8601String());
        JsonLd::addValue('url', $canonical);

        if ($coverUrl) {
            JsonLd::addValue('image', [
                '@type' => 'ImageObject',
                'url' => $coverUrl,
            ]);
        }

        JsonLd::addValue('isPartOf', [
            '@type' => 'Periodical',
            'name' => $this->siteName,
            'url' => $this->siteUrl,
            'inLanguage' => 'ta',
            'publisher' => [
                '@type' => 'Organization',
                'name' => $this->siteName,
                'url' => $this->siteUrl,
            ],
        ]);
    }
}
