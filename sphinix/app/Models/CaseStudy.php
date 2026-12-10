<?php

namespace App\Models;

use App\Http\Controllers\SitemapController;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class CaseStudy extends Model
{
    protected static function booted(): void
    {
        static::saved(static fn () => SitemapController::forgetCache());
        static::deleted(static fn () => SitemapController::forgetCache());
    }
    public const CATEGORY_LABELS = [
        'iot' => 'Tech & Product',
        'healthcare' => 'Healthcare & Services',
        'ecommerce' => 'Retail & E-Commerce',
        'industrial' => 'Manufacturing & Trade',
        'jewelry' => 'Jewelry & Lifestyle',
    ];

    public const SERVICE_LABELS = [
        'social-media' => 'Social Media Marketing',
        'seo' => 'SEO & Organic',
        'google-ads' => 'Google Ads',
        'branding' => 'Branding & Design',
        'video' => 'Video Production',
        'ecommerce' => 'E-Commerce Management',
        'email' => 'Email Marketing',
        'dev' => 'Web & App Development',
    ];

    protected $fillable = [
        'slug',
        'name',
        'categories',
        'industry',
        'services_delivered',
        'description',
        'summary',
        'cover_image',
        'client_logo_path',
        'video_url',
        'video_poster_path',
        'has_dot_mark',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'has_dot_mark' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function slides(): HasMany
    {
        return $this->hasMany(CaseStudySlide::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeForService(Builder $query, string $serviceSlug): Builder
    {
        return $query->whereExists(function ($sub) use ($serviceSlug): void {
            $sub->selectRaw('1')
                ->from('case_study_service')
                ->whereColumn('case_study_service.case_study_id', 'case_studies.id')
                ->where('case_study_service.service_slug', $serviceSlug);
        });
    }

    /**
     * @return array<int, string>
     */
    public function getServiceSlugsAttribute(): array
    {
        if (! $this->exists) {
            return [];
        }

        return DB::table('case_study_service')
            ->where('case_study_id', $this->id)
            ->pluck('service_slug')
            ->all();
    }

    /**
     * @param  array<int, string>  $serviceSlugs
     */
    public function syncServices(array $serviceSlugs): void
    {
        if (! $this->exists) {
            return;
        }

        $clean = array_values(array_unique(array_filter(array_map('strval', $serviceSlugs))));

        DB::table('case_study_service')->where('case_study_id', $this->id)->delete();

        if ($clean === []) {
            return;
        }

        $rows = array_map(fn (string $slug): array => [
            'case_study_id' => $this->id,
            'service_slug' => $slug,
        ], $clean);

        DB::table('case_study_service')->insert($rows);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return Media::url($this->cover_image);
    }

    public function getClientLogoUrlAttribute(): ?string
    {
        return Media::url($this->client_logo_path);
    }

    public function getVideoPosterUrlAttribute(): ?string
    {
        return Media::url($this->video_poster_path);
    }

    public function getVideoSourceUrlAttribute(): ?string
    {
        return Media::url($this->video_url);
    }
}
