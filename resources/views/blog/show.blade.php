<x-layouts.public :title="$post->publicText('seo_title') ?: $post->publicText('title')" :description="$post->publicText('seo_description') ?: $post->publicText('excerpt')" :canonical="\App\Support\PublicUrl::route('blog.show', $post->slug)" :image="$post->featured_image_path && \Illuminate\Support\Facades\Storage::disk('blog_images')->exists($post->featured_image_path) ? route('blog-images.show', $post) : null" type="article">
    <article class="inner-page blog-page blog-reading">
        <a class="blog-reading-back" href="{{ \App\Support\PublicUrl::route('blog.index') }}">
            <span aria-hidden="true">{{ app()->getLocale() === 'fa' ? '→' : '←' }}</span>
            {{ __('All articles') }}
        </a>

        <header class="blog-reading-header" data-home-reveal>
            <p class="blog-meta">
                <span>{{ $post->category?->publicText('name') ?: __('Article') }}</span>
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale(app()->getLocale())->isoFormat('D MMMM YYYY') }}</time>
            </p>

            <h1>{{ $post->publicText('title') }}</h1>

            @if($post->publicText('excerpt'))
                <p class="blog-reading-lead">{{ $post->publicText('excerpt') }}</p>
            @endif
        </header>

        @if($post->featured_image_path)
            <figure class="blog-cover" data-home-reveal>
                <img src="{{ route('blog-images.show', $post) }}" alt="{{ $post->publicText('featured_image_alt') ?: $post->publicText('title') }}" width="1200" height="675" loading="eager" decoding="async">
            </figure>
        @endif

        <div class="article-content">{{ \Filament\Forms\Components\RichEditor\RichContentRenderer::make($post->publicText('content')) }}</div>
    </article>
</x-layouts.public>
