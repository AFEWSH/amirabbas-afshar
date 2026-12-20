<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Model;

class ServiceModuleCategory extends Model
{
    use HasPublicTranslations;

    protected $fillable = ['name', 'name_fa', 'sort_order'];
}
