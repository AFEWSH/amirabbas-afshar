<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasPublicTranslations;

    protected $fillable = ['question', 'answer', 'question_fa', 'answer_fa', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopePubliclyAvailable(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->availableInPublicLocale('question')->availableInPublicLocale('answer')
            ->orderBy('sort_order')->orderBy('id');
    }
}
