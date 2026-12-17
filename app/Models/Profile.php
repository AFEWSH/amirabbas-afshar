<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasPublicTranslations;

    public const WORK_STATUSES = [
        'available' => 'Open to work',
        'employed' => 'Currently employed',
        'freelance' => 'Available for freelance projects',
        'unavailable' => 'Unavailable for new work',
    ];

    protected $fillable = ['full_name', 'title', 'specialization', 'introduction', 'background', 'expertise', 'interests', 'approach', 'contact_email', 'work_status', 'full_name_fa', 'title_fa', 'specialization_fa', 'introduction_fa', 'background_fa', 'expertise_fa', 'interests_fa', 'approach_fa'];

    public function publicAboutContent(): ?string
    {
        return collect(['approach', 'background', 'expertise', 'interests'])
            ->map(fn (string $field) => $this->publicText($field))
            ->first(fn ($text) => filled($text));
    }
}
