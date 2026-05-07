<?php
// app/Models/PageContent.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageContent extends Model
{
    protected $fillable = [
        'type',
        'category_id', 'city_id', 'service_id',

        // Hero
        'hero_heading', 'hero_sub', 'hero_badge',

        // SEO
        'meta_title', 'meta_desc',
        'intro_paragraph',

        // Sections
        'handle_heading',
        'services_heading', 'services_sub',
        'hiw_heading', 'hiw_sub', 'hiw_cta_label',
        'diff_heading', 'diff_sub',
        'pricing_heading', 'pricing_sub', 'pricing_note',
        'why_heading', 'why_sub',
        'cta_heading', 'cta_sub', 'cta_btn_primary', 'cta_btn_secondary',
        'app_heading', 'app_sub', 'app_badge_label',
    ];

    // ── Page type constants ──────────────────────────────────────────────────
    const TYPE_HOME     = 'home';
    const TYPE_CATEGORY = 'category';
    const TYPE_CITY     = 'city';
    const TYPE_SERVICE  = 'service';

    // ── Relationships ────────────────────────────────────────────────────────
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function howItWorksSteps(): HasMany
    {
        return $this->hasMany(HowItWorksStep::class)->orderBy('sort_order');
    }

    public function differenceCards(): HasMany
    {
        return $this->hasMany(DifferenceCard::class)->orderBy('sort_order');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────
    public function scopeHome($query)
    {
        return $query->where('type', self::TYPE_HOME);
    }

    public function scopeForCategory($query, $categoryId)
    {
        return $query->where('type', self::TYPE_CATEGORY)
                     ->where('category_id', $categoryId);
    }

    public function scopeForCity($query, $categoryId, $cityId)
    {
        return $query->where('type', self::TYPE_CITY)
                     ->where('category_id', $categoryId)
                     ->where('city_id', $cityId);
    }
}