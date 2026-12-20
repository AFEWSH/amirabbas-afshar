<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServicePackage extends Model
{
    use HasPublicTranslations;

    protected $fillable = ['service_id', 'name', 'name_fa', 'summary', 'summary_fa', 'audience', 'audience_fa', 'duration', 'duration_fa', 'base_amount', 'is_recommended', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['base_amount' => 'integer', 'is_recommended' => 'boolean', 'is_active' => 'boolean'];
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
