<?php

namespace App\Http\Controllers;

use App\Models\CustomPage;
use Illuminate\Contracts\View\View;

class CustomPageController
{
    public function __invoke(string $path): View
    {
        abort_unless(preg_match(CustomPage::PATH_PATTERN, $path), 404);

        $page = CustomPage::published()->where('locale', app()->getLocale())->where('path', $path)->firstOrFail();
        abort_unless($page->path === $path, 404);

        return view('custom-pages.show', compact('page'));
    }
}
