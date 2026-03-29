<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoMeta extends Model
{
    protected $fillable = [
        'seoable_type',
        'seoable_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'twitter_card',
        'canonical_url',
        'robots',
        'schema_markup',
        'focus_keyword',
        'readability_score',
        'keyword_density',
        'ai_suggestions',
        'ai_generated',
    ];

    protected $casts = [
        'schema_markup' => 'array',
        'keyword_density' => 'array',
        'ai_suggestions' => 'array',
        'ai_generated' => 'boolean',
        'readability_score' => 'decimal:2',
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }
}
