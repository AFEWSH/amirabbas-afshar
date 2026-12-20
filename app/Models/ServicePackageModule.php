<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePackageModule extends Model
{
    protected $fillable = ['service_module_assignment_id', 'quantity', 'included_quantity', 'is_required'];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'included_quantity' => 'integer', 'is_required' => 'boolean'];
    }
}
