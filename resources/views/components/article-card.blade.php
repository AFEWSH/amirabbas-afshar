@props(['post'])

<article class="blog-card" data-home-reveal>
    <div class="blog-card-media">
        @if($post->featured_image_path)
            <img src="{{ route('blog-images.show', $post) }}" alt="{{ $post->publicText('featured_image_alt') ?: '' }}" width="1200" height="675" loading="lazy" decoding="async">
        @else
            <x-blog-icon />
        @endif
    </div>

    <div class="blog-card-copy">
        <p class="blog-meta">
            <span>{{ $post->category?->publicText('name') ?: __('Article') }}</span>
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale(app()->getLocale())->isoFormat('D MMMM YYYY') }}</time>
        </p>
        <h2><a href="{{ \App\Support\PublicUrl::route('blog.show', $post->slug) }}">{{ $post->publicText('title') }}</a></h2>

        @if($post->publicText('excerpt'))
            <p class="blog-card-excerpt">{{ $post->publicText('excerpt') }}</p>
        @endif

        <span class="blog-card-action" aria-hidden="true">
            {{ __('Read article') }}
            <span class="blog-card-arrow">{{ app()->getLocale() === 'fa' ? '↖' : '↗' }}</span>
        </span>
    </div>
</article>
