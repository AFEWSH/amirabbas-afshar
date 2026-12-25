@php
    $hasHtml = filled($page->html_content);
    $content = $hasHtml ? $page->sanitizedHtmlContent() : \Filament\Forms\Components\RichEditor\RichContentRenderer::make($page->content);
    $description = $hasHtml
        ? \Illuminate\Support\Str::squish(strip_tags(preg_replace('~</(?:h[1-6]|p|li|th|td|div)>~i', '$0 ', $content->toHtml())))
        : $content->toText();
@endphp

<x-layouts.public :title="$page->title" :description="$description" :canonical="$page->publicUrl()">
    <article class="mt-16 mx-auto w-[calc(100%-24px)] min-[576px]:max-w-[516px] min-[768px]:max-w-[696px] min-[992px]:max-w-[936px] min-[1200px]:max-w-[1116px] min-[1400px]:max-w-[1296px]">
        <h1 class="border-b border-(--home-line) pb-6 text-[clamp(2rem,4.6vw,3.5rem)] leading-tight font-black sm:pb-8">{{ $page->title }}</h1>

        <div @class(['article-content', 'custom-page-html' => $hasHtml])>{{ $content }}</div>
    </article>
</x-layouts.public>
