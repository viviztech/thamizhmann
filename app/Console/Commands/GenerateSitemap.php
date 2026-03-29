<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\Issue;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate XML sitemap for all public pages';

    public function handle(): void
    {
        $sitemap = Sitemap::create();

        // Homepage
        $sitemap->add(
            Url::create('/')
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(1.0)
        );

        // Issues list
        $sitemap->add(
            Url::create(route('issues.index'))
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.8)
        );

        // Published articles
        Article::published()
            ->with('category')
            ->orderBy('published_at', 'desc')
            ->each(function (Article $article) use ($sitemap) {
                $sitemap->add(
                    Url::create(route('articles.show', $article->slug))
                        ->setLastModificationDate($article->updated_at)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority($article->is_featured ? 0.9 : 0.7)
                );
            });

        // Published issues
        Issue::published()
            ->orderBy('published_at', 'desc')
            ->each(function (Issue $issue) use ($sitemap) {
                $sitemap->add(
                    Url::create(route('issues.show', $issue->slug))
                        ->setLastModificationDate($issue->updated_at)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority(0.8)
                );
            });

        // Active categories
        Category::active()->each(function (Category $category) use ($sitemap) {
            $sitemap->add(
                Url::create(route('category.show', $category->slug))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.6)
            );
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated: ' . public_path('sitemap.xml'));
    }
}
