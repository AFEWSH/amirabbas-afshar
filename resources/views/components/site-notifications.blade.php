@props(['success' => null])

<div data-site-notifications @if($success) data-success="{{ $success }}" @endif
    class="pointer-events-none fixed top-[max(1rem,env(safe-area-inset-top))] left-[max(1rem,env(safe-area-inset-left))] z-[70] w-[min(23rem,calc(100%-max(1rem,env(safe-area-inset-left))-max(1rem,env(safe-area-inset-right))))]">
    <div role="status" class="sr-only"></div>
    <div role="alert" class="sr-only"></div>
    <div data-notification-stack class="grid gap-2.5"></div>
    <template>
        <div class="site-notification group pointer-events-auto isolate relative flex items-center gap-3 overflow-hidden rounded-[20px] border border-(--notification-line) bg-(--notification-surface) p-3 text-(--notification-text) shadow-[0_12px_36px_-14px_color-mix(in_oklab,var(--notification-accent)_60%,transparent)]">
            <span class="absolute inset-y-3 start-0 w-0.5 rounded-full bg-(--notification-accent)" aria-hidden="true"></span>
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-(--notification-subtle) text-(--notification-accent)" aria-hidden="true">
                <svg class="hidden size-5 group-data-[type=success]:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6" /></svg>
                <svg class="hidden size-5 group-data-[type=error]:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 7v5m0 4h.01" /><circle cx="12" cy="12" r="9" /></svg>
                <svg class="hidden size-5 group-data-[type=info]:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 17v-5m0-4h.01" /><circle cx="12" cy="12" r="9" /></svg>
            </span>
            <p data-notification-message class="min-w-0 grow text-sm leading-6 font-bold wrap-anywhere"></p>
            <button type="button" aria-label="{{ __('Close notification') }}"
                class="grid size-10 shrink-0 cursor-pointer place-items-center rounded-full text-(--notification-text) transition-colors hover:bg-(--notification-subtle) focus-visible:outline-2 focus-visible:outline-(--notification-accent)">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </div>
    </template>
</div>
