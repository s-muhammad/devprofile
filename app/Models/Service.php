<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'tagline',
        'summary',
        'image',
        'meta_title',
        'meta_description',
        'description',
        'chips',
        'features',
        'deliverables',
        'process',
        'faqs',
        'related',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'chips' => 'array',
        'features' => 'array',
        'deliverables' => 'array',
        'process' => 'array',
        'faqs' => 'array',
        'related' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Only services that are visible on the public site.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Keep the order chosen in the admin panel.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function routeUrl(): string
    {
        return route('services.show', $this->slug);
    }

    public function imageUrl(): string
    {
        return asset($this->image ?: 'images/services/default.svg');
    }

    /**
     * Intro paragraphs are stored as one text column, separated by a blank line.
     */
    public function paragraphs(): array
    {
        $text = trim((string) $this->description);

        if ($text === '') {
            return [];
        }

        return array_values(array_filter(
            preg_split('/\r?\n\s*\r?\n/', $text) ?: [],
            fn ($paragraph) => trim($paragraph) !== ''
        ));
    }
}
