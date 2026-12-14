<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SocialLinkImageController
{
    public function __invoke(SocialLink $socialLink, string $variant = 'preview'): StreamedResponse
    {
        $path = $variant === 'icon' ? $socialLink->carousel_icon_path : $socialLink->preview_image_path;
        abort_unless($socialLink->is_visible && $path, 404);

        $disk = Storage::disk('social_link_images');
        abort_unless($disk->exists($path), 404);

        $mime = $disk->mimeType($path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return $disk->response($path, null, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
