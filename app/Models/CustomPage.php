<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class CustomPage extends Model
{
    public const LOCALES = ['fa' => 'Persian', 'en' => 'English'];

    public const PATH_PATTERN = '/\A[\p{L}\p{N}]+(?:[-\/][\p{L}\p{N}]+)*\z/u';

    public const RESERVED_ROOT_PATTERN = '(?i:admin|blog|blog-images|blog-media|build|contact|css|en|faqs|filament|fonts|images|js|livewire(?:-[a-f0-9]+)?|project-images|project-media|projects|register|resume|resume-media|services|sharing-image|site-media|social-link-icons|social-link-images|social-link-media|storage|up)(?:/|$)';

    protected $fillable = ['title', 'path', 'locale', 'content', 'html_content', 'is_published'];

    protected $attributes = ['content' => ''];

    public function sanitizedHtmlContent(): HtmlString
    {
        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->allowRelativeLinks()
            ->allowAttribute('dir', ['div', 'p', 'table'])
            ->withMaxInputLength(500000);

        return new HtmlString((new HtmlSanitizer($config))->sanitize($this->html_content ?? ''));
    }

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function publicUrl(bool $absolute = true): string
    {
        return route($this->locale === 'en' ? 'en.custom-pages.show' : 'custom-pages.show', ['path' => $this->path], $absolute);
    }
}
