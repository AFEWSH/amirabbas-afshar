<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceModuleAssignment extends Model
{
    protected $fillable = ['service_module_id', 'amount_override', 'included_quantity', 'is_required', 'is_default', 'is_recommended', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'amount_override' => 'integer', 'included_quantity' => 'integer', 'is_required' => 'boolean',
            'is_default' => 'boolean', 'is_recommended' => 'boolean', 'is_active' => 'boolean',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(ServiceModule::class, 'service_module_id');
    }
}
