<x-layouts.public :title="$posts->currentPage() === 1 ? __('Articles') : __('Articles').' — '.__('Page :page', ['page' => $posts->currentPage()])" :description="$posts->currentPage() === 1 ? __('Read published articles about development and software engineering.') : __('Read published articles about development and software engineering.').' '.__('Page :page', ['page' => $posts->currentPage()]).'.'" :canonical="$posts->currentPage() === 1 ? \App\Support\PublicUrl::route('blog.index') : $posts->url($posts->currentPage())">
    <div class="site-container inner-page blog-page">
        <x-blog-hero :back-url="\App\Support\PublicUrl::route('home')" :back-label="__('Home')" :title="__('Articles')">
            <p class="blog-lead">{{ __('Read published articles about development and software engineering.') }}</p>
        </x-blog-hero>

        @if($posts->isEmpty())
            <p class="blog-empty" data-home-reveal>{{ __('No articles have been published yet.') }}</p>
        @else
            <div class="blog-grid">
                @foreach($posts as $post)
                    <x-article-card :post="$post" />
                @endforeach
            </div>

            @if($posts->hasPages())
                <div class="blog-pagination">{{ $posts->links() }}</div>
            @endif
        @endif
    </div>
</x-layouts.public>
