<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServiceModule extends Model
{
    use HasPublicTranslations;

    public const PRICE_TYPES = [
        'fixed' => 'Fixed price', 'quantity' => 'Per unit', 'starting' => 'Starting from',
        'monthly' => 'Monthly', 'free' => 'Free', 'quote' => 'Custom quote',
    ];

    public const MAX_AMOUNT = 1_000_000_000_000;

    public const MAX_QUANTITY = 1000;

    protected $fillable = [
        'name', 'name_fa', 'slug', 'summary', 'summary_fa', 'description', 'description_fa', 'unit', 'unit_fa',
        'duration', 'duration_fa', 'icon', 'service_module_category_id', 'pricing_type', 'amount', 'currency',
        'min_quantity', 'max_quantity', 'default_quantity', 'is_active',
    ];

    protected $attributes = ['summary' => '', 'unit' => '', 'duration' => '', 'min_quantity' => 1, 'max_quantity' => 1, 'default_quantity' => 1];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'min_quantity' => 'integer', 'max_quantity' => 'integer', 'default_quantity' => 'integer', 'is_active' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceModuleCategory::class, 'service_module_category_id');
    }

    public function dependencies(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'service_module_dependencies', 'module_id', 'related_module_id');
    }

    public function conflicts(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'service_module_conflicts', 'module_id', 'related_module_id');
    }
}
