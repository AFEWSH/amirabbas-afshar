<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectImage extends Model
{
    use HasPublicTranslations;

    protected $fillable = ['path', 'alt_text', 'sort_order', 'alt_text_fa', 'show_in_home_gallery'];

    protected function casts(): array
    {
        return ['show_in_home_gallery' => 'boolean'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
