@props(['faqs', 'openFirst' => false])
<div class="faq-list">
    @forelse($faqs as $faq)
        <details class="faq-item" data-faq-item @if($openFirst && $loop->first) open @endif>
            <summary>{{ $faq->publicText('question') }}</summary>
            <div class="faq-answer">{{ $faq->publicText('answer') }}</div>
        </details>
    @empty
        <p class="inner-empty">{{ __('No frequently asked questions have been published yet.') }}</p>
    @endforelse
</div>
