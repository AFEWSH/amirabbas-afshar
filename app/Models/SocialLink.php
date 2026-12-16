<?php

namespace App\Models;

use App\Models\Concerns\HasPublicTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasPublicTranslations;

    protected $fillable = ['label', 'url', 'icon_key', 'sort_order', 'is_visible', 'label_fa', 'show_above_footer', 'preview_image_path', 'carousel_icon_path'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean', 'show_above_footer' => 'boolean', 'sort_order' => 'integer'];
    }

    public static function resolveNetwork(string $url, ?string $icon = null): ?string
    {
        if (filled($icon)) {
            return $icon;
        }

        $host = strtolower(parse_url($url, PHP_URL_HOST) ?: '');
        $domains = [
            'github' => ['github.com'],
            'linkedin' => ['linkedin.com'],
            'instagram' => ['instagram.com'],
            'telegram' => ['t.me', 'telegram.me'],
            'whatsapp' => ['wa.me', 'whatsapp.com'],
            'x' => ['x.com', 'twitter.com'],
            'youtube' => ['youtube.com', 'youtu.be'],
            'bale' => ['ble.ir', 'bale.ai'],
            'eitaa' => ['eitaa.com'],
        ];

        foreach ($domains as $network => $hosts) {
            foreach ($hosts as $domain) {
                if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                    return $network;
                }
            }
        }

        return null;
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }
}
