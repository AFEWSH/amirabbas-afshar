<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServicePackage extends Model
{
    use HasPublicTranslations;

    protected $fillable = ['service_id', 'catalog_key', 'name', 'name_fa', 'summary', 'summary_fa', 'audience', 'audience_fa', 'duration', 'duration_fa', 'base_amount', 'inherit_service_price', 'value_proposition', 'value_proposition_fa', 'feature_groups', 'is_recommended', 'is_active', 'sort_order'];

    protected $attributes = ['inherit_service_price' => true];

    protected function casts(): array
    {
        return ['base_amount' => 'integer', 'inherit_service_price' => 'boolean', 'feature_groups' => 'array', 'is_recommended' => 'boolean', 'is_active' => 'boolean'];
    }

    public function resolvedBaseAmount(?int $serviceBaseAmount): ?int
    {
        return $this->base_amount ?? ($this->inherit_service_price ? $serviceBaseAmount : null);
    }

    public function publicFeatureGroups(): array
    {
        $suffix = app()->getLocale() === 'fa' ? '_fa' : '';
        $groups = [];

        foreach ($this->feature_groups ?? [] as $group) {
            $title = $group['title'.$suffix] ?? null;
            $items = array_column($group['items'] ?? [], 'label'.$suffix);

            if (filled($title) && $items !== []) {
                $groups[] = ['title' => $title, 'items' => $items];
            }
        }

        return $groups;
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ServicePackageModule::class);
    }
}
