@php
    $contactLabel = 'mb-1.5 block text-sm font-bold';
    $contactInput = 'w-full rounded-xl border border-(--home-line) bg-(--home-canvas) px-4 py-3 text-(--home-text) focus:border-(--home-focus) focus:outline-2 focus:outline-offset-2 focus:outline-(--home-focus) aria-invalid:border-red-500';
@endphp

<dialog id="contact-dialog" class="fixed inset-0 m-auto max-h-[90dvh] w-[calc(100%-32px)] max-w-xl overflow-y-auto rounded-[24px] border border-(--home-line) bg-(--home-surface) p-0 text-(--home-text) shadow-2xl backdrop:bg-home-dark-canvas/75 backdrop:backdrop-blur-sm" aria-labelledby="contact-dialog-title" wire:ignore.self @if($errors->any() || session('contact_error')) data-auto-open @endif>
    <div class="p-6 sm:p-8">
        <div class="flex items-center justify-between gap-4 [&>h2]:text-xl [&>h2]:font-bold">
            <h2 id="contact-dialog-title">{{ __('Send message') }}</h2>
            <button type="button" class="grid size-10 shrink-0 cursor-pointer place-items-center rounded-full border border-(--home-line) bg-(--home-subtle) text-2xl text-(--home-text) transition-colors duration-(--home-hover-duration) hover:border-(--home-focus)" data-contact-close aria-label="{{ __('Close') }}"><span aria-hidden="true">×</span></button>
        </div>
        <p class="mt-2 text-sm leading-7 text-(--home-muted)">{{ __('Have a question or a project in mind? Send a message.') }}</p>
        <form wire:submit="send" method="POST" action="{{ \App\Support\PublicUrl::route('contact.store') }}" class="mt-6 grid gap-4">
            @csrf
            <div class="sr-only" aria-hidden="true"><label for="website">{{ __('Website') }}</label><input id="website" name="website" wire:model="website" type="text" tabindex="-1" autocomplete="off"></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="{{ $contactLabel }}" for="contact-name">{{ __('Name') }}</label><input class="{{ $contactInput }}" id="contact-name" name="name" wire:model="name" type="text" maxlength="120" autocomplete="name" value="{{ is_string($name) ? $name : '' }}" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"></div>
                <div><label class="{{ $contactLabel }}" for="contact-email">{{ __('Email') }}</label><input class="{{ $contactInput }}" id="contact-email" name="email" wire:model="email" type="email" maxlength="254" autocomplete="email" value="{{ is_string($email) ? $email : '' }}" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"></div>
            </div>
            <div><label class="{{ $contactLabel }}" for="contact-subject">{{ __('Subject') }}</label><input class="{{ $contactInput }}" id="contact-subject" name="subject" wire:model="subject" type="text" maxlength="200" value="{{ is_string($subject) ? $subject : '' }}" required aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"></div>
            <div><label class="{{ $contactLabel }}" for="contact-message">{{ __('Message') }}</label><textarea class="{{ $contactInput }} min-h-32" id="contact-message" name="message" wire:model="message" maxlength="5000" required aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}">{{ is_string($message) ? $message : '' }}</textarea></div>
            @if($submissionError = $errors->first('submission') ?: session('contact_error'))
                <p class="rounded-xl border border-red-900/20 bg-red-50 p-4 font-medium text-red-900" role="alert">{{ $submissionError }}</p>
            @elseif($errors->any())
                <div class="rounded-xl border border-red-900/20 bg-red-50 p-4 text-red-900" role="alert">
                    <p>{{ __('Please correct the following:') }}</p>
                    <ul class="mt-2 list-disc ps-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <button class="inline-flex min-h-[50px] cursor-pointer items-center justify-center gap-2 rounded-full bg-home-highlight px-6 py-3 text-center text-sm font-bold text-home-on-highlight transition-[background-color,translate] duration-(--home-hover-duration) hover:bg-home-accent-300 motion-safe:hover:-translate-y-0.5 active:bg-home-accent-400 disabled:cursor-wait disabled:opacity-70 disabled:translate-y-0" type="submit" wire:loading.attr="disabled" wire:target="send">
                <span wire:loading.remove wire:target="send">{{ __('Send message') }}</span>
                <span wire:loading wire:target="send">{{ __('Sending message…') }}</span>
                <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6"></path>
                </svg>
            </button>
        </form>
    </div>
</dialog>
