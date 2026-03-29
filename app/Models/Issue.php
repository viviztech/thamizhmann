<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Issue extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, HasSlug, InteractsWithMedia;

    protected $fillable = [
        'title',
        'slug',
        'volume_number',
        'issue_number',
        'month',
        'year',
        'pdf_path',
        'pdf_preview_pages',
        'description',
        'status',
        'published_at',
        'downloads_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'month' => 'integer',
        'year' => 'integer',
        'volume_number' => 'integer',
        'issue_number' => 'integer',
        'pdf_preview_pages' => 'integer',
        'downloads_count' => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover_image')->singleFile();
        $this->addMediaCollection('pdf')->singleFile();
    }

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class);
    }

    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    public function scopeByYear($query, int $year)
    {
        return $query->where('year', $year);
    }

    public function getMonthNameAttribute(): string
    {
        $months = [
            1 => 'ஜனவரி', 2 => 'பிப்ரவரி', 3 => 'மார்ச்',
            4 => 'ஏப்ரல்', 5 => 'மே', 6 => 'ஜூன்',
            7 => 'ஜூலை', 8 => 'ஆகஸ்ட்', 9 => 'செப்டம்பர்',
            10 => 'அக்டோபர்', 11 => 'நவம்பர்', 12 => 'டிசம்பர்',
        ];

        return $months[$this->month] ?? '';
    }
}
