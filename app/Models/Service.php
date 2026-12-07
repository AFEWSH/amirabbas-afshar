<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasPublicTranslations;

    protected $fillable = ['name', 'description', 'duration', 'price', 'name_fa', 'description_fa', 'duration_fa', 'price_fa', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->availableInPublicLocale('name')->availableInPublicLocale('description')->availableInPublicLocale('duration')->availableInPublicLocale('price')
            ->orderBy('sort_order')->orderBy('id');
    }
}
