<x-layouts.public :title="__('Frequently asked questions')" :description="__('Find answers to frequently asked questions.')">
    <div class="site-container inner-page" data-faq-search>
        <header class="listing-hero">
            <div class="listing-hero-copy">
                <a class="listing-back-link" href="{{ \App\Support\PublicUrl::route('home') }}">{{ __('Home') }}</a>
                <h1>{{ __('Frequently asked questions') }}<span>.</span></h1>
                <p>{{ __('Find answers to frequently asked questions.') }}</p>
            </div>
        </header>
        <div class="faq-search" data-faq-search-controls hidden>
            <label for="faq-search">{{ __('Search questions and answers') }}</label>
            <input id="faq-search" type="search" maxlength="255" autocomplete="off" placeholder="{{ __('Type to search…') }}" aria-controls="faq-results">
        </div>
        <div id="faq-results"><x-faq-list :faqs="$faqs" /></div>
        <p class="inner-empty" data-faq-no-results role="status" aria-live="polite" hidden>{{ __('No matching questions found.') }}</p>
    </div>
</x-layouts.public>
