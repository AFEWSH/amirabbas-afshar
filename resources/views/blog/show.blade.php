<x-layouts.public :title="$post->publicText('seo_title') ?: $post->publicText('title')" :description="$post->publicText('seo_description') ?: $post->publicText('excerpt')" :canonical="\App\Support\PublicUrl::route('blog.show', $post->slug)" :image="$post->featured_image_path && \Illuminate\Support\Facades\Storage::disk('blog_images')->exists($post->featured_image_path) ? route('blog-images.show', $post) : null" type="article">
    <article class="site-container inner-page blog-page">
        <x-blog-hero :back-url="\App\Support\PublicUrl::route('blog.index')" :back-label="__('All articles')" :title="$post->publicText('title')">
            <p class="blog-meta">
                <span>{{ $post->category?->publicText('name') ?: __('Article') }}</span>
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale(app()->getLocale())->isoFormat('D MMMM YYYY') }}</time>
            </p>
            @if($post->publicText('excerpt'))
                <p class="blog-lead">{{ $post->publicText('excerpt') }}</p>
            @endif
        </x-blog-hero>

        @if($post->featured_image_path)
            <figure class="blog-cover" data-home-reveal>
                <img src="{{ route('blog-images.show', $post) }}" alt="{{ $post->publicText('featured_image_alt') ?: $post->publicText('title') }}" width="1200" height="675" loading="eager" decoding="async">
            </figure>
        @endif

        <div class="article-content blog-body">{{ \Filament\Forms\Components\RichEditor\RichContentRenderer::make($post->publicText('content')) }}</div>
    </article>
</x-layouts.public>
