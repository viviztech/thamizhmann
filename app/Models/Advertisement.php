<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $fillable = [
        'name', 'slot', 'type', 'url', 'image_url', 'html_code', 'alt_text',
        'size', 'is_active', 'priority', 'starts_at', 'ends_at',
        'open_in_new_tab', 'impressions', 'clicks',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'open_in_new_tab' => 'boolean',
        'starts_at'    => 'date',
        'ends_at'      => 'date',
        'impressions'  => 'integer',
        'clicks'       => 'integer',
        'priority'     => 'integer',
    ];

    public static array $slots = [
        'header_banner'      => 'Header Banner (Leaderboard)',
        'sidebar_top'        => 'Sidebar Top',
        'sidebar_bottom'     => 'Sidebar Bottom',
        'article_inline'     => 'Article Inline (Mid-content)',
        'article_after'      => 'Article After Content',
        'between_articles'   => 'Between Article Cards',
        'footer_banner'      => 'Footer Banner',
    ];

    public static array $sizes = [
        'leaderboard'        => 'Leaderboard (728×90)',
        'billboard'          => 'Billboard (970×90)',
        'medium_rectangle'   => 'Medium Rectangle (300×250)',
        'large_rectangle'    => 'Large Rectangle (336×280)',
        'half_page'          => 'Half Page (300×600)',
        'mobile_banner'      => 'Mobile Banner (320×50)',
        'custom'             => 'Custom (HTML)',
    ];

    public static array $sizeDimensions = [
        'leaderboard'        => ['width' => 728,  'height' => 90],
        'billboard'          => ['width' => 970,  'height' => 90],
        'medium_rectangle'   => ['width' => 300,  'height' => 250],
        'large_rectangle'    => ['width' => 336,  'height' => 280],
        'half_page'          => ['width' => 300,  'height' => 600],
        'mobile_banner'      => ['width' => 320,  'height' => 50],
        'custom'             => ['width' => null,  'height' => null],
    ];

    // Scope: active ads for a given slot
    public function scopeForSlot(Builder $query, string $slot): Builder
    {
        return $query->where('slot', $slot)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', today()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))
            ->orderByDesc('priority');
    }

    public function getCtrAttribute(): float
    {
        if ($this->impressions === 0) {
            return 0;
        }
        return round(($this->clicks / $this->impressions) * 100, 2);
    }

    public function isExpired(): bool
    {
        return $this->ends_at && $this->ends_at->isPast();
    }
}
