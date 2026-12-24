<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasPublicTranslations;

    public const CURRENCIES = [
        'IRT' => 'Iranian toman (IRT)', 'IRR' => 'Iranian rial (IRR)', 'USD' => 'US dollar (USD)',
        'EUR' => 'Euro (EUR)', 'GBP' => 'British pound (GBP)', 'CAD' => 'Canadian dollar (CAD)',
        'AED' => 'UAE dirham (AED)',
    ];

    public const ICONS = [
        'code-bracket' => 'Code', 'cube' => 'Cube', 'puzzle-piece' => 'Puzzle', 'shield-check' => 'Shield',
        'chart-bar' => 'Chart', 'globe-alt' => 'Globe', 'bolt' => 'Bolt', 'check-circle' => 'Check',
    ];

    protected $fillable = [
        'name', 'description', 'duration', 'price', 'name_fa', 'description_fa', 'duration_fa', 'price_fa',
        'is_published', 'sort_order', 'slug', 'base_amount', 'currency', 'online_pricing', 'image_path', 'icon',
        'demo_url', 'admin_demo_url',
        'subtitle', 'subtitle_fa', 'value_proposition', 'value_proposition_fa', 'overview', 'overview_fa',
        'image_alt', 'image_alt_fa', 'seo_title', 'seo_title_fa', 'seo_description', 'seo_description_fa', 'detail_sections',
    ];

    protected $attributes = ['duration' => '', 'price' => ''];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean', 'sort_order' => 'integer', 'base_amount' => 'integer',
            'online_pricing' => 'boolean', 'detail_sections' => 'array',
        ];
    }

    public function scopeTranslated(Builder $query): Builder
    {
        return $query->whereNotNull('name_fa')->where('name_fa', '!=', '')
            ->whereNotNull('description_fa')->where('description_fa', '!=', '');
    }

    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->when(app()->getLocale() === 'fa', fn (Builder $query) => $query->translated())
            ->orderBy('sort_order')->orderBy('id');
    }

    public function scopeMatchingPublicSlug(Builder $query, string $slug): Builder
    {
        if (preg_match('/^service-([1-9][0-9]{0,18})$/D', $slug, $matches)) {
            return $query->whereNull('slug')->whereKey($matches[1]);
        }

        return $query->where('slug', $slug);
    }

    public function hasPersianContent(): bool
    {
        return filled($this->name_fa) && filled($this->description_fa);
    }

    public function publicSlug(): string
    {
        return $this->slug ?? 'service-'.$this->id;
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ServiceModuleAssignment::class)->orderBy('sort_order')->orderBy('id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'service_project');
    }

    public function faqs(): BelongsToMany
    {
        return $this->belongsToMany(Faq::class, 'service_faq');
    }

    public function relatedServices(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'service_related_service', 'service_id', 'related_service_id');
    }

    public function section(string $key): array
    {
        $suffix = app()->getLocale() === 'fa' ? '_fa' : '';
        $rows = [];

        foreach ($this->detail_sections[$key] ?? [] as $row) {
            if (filled($row['title'.$suffix] ?? null)) {
                $rows[] = ['title' => $row['title'.$suffix], 'text' => $row['text'.$suffix] ?? null, 'icon' => $row['icon'] ?? null];
            }
        }

        return $rows;
    }
}
