@props(['id', 'title', 'rows', 'heading', 'mode'])

@php
    $grid = match ($mode) {
        'benefits' => 'grid gap-3 sm:grid-cols-2 lg:grid-cols-3',
        'included', 'deliverables' => 'grid gap-x-8 sm:grid-cols-2',
        default => 'grid gap-1',
    };
    $tag = $mode === 'process' ? 'ol' : 'ul';
@endphp

<section aria-labelledby="{{ $id }}">
    <h2 id="{{ $id }}" class="{{ $heading }}">{{ $title }}</h2>
    <{{ $tag }} class="mt-5 {{ $grid }}">
        @foreach($rows as $row)
            <li class="{{ $mode === 'benefits' ? 'rounded-[20px] border border-(--home-line) bg-(--home-surface) p-5' : 'border-b border-(--home-line) py-4' }}">
                <div class="flex items-start gap-3">
                    @if(isset(\App\Models\Service::ICONS[$row['icon']]))
                        @svg('heroicon-o-'.$row['icon'], 'mt-0.5 size-5 shrink-0 text-(--home-focus)')
                    @elseif($mode === 'process')
                        <span class="grid size-7 shrink-0 place-items-center rounded-full border border-(--home-line) text-sm font-bold text-(--home-focus)" aria-hidden="true">{{ $loop->iteration }}</span>
                    @elseif(in_array($mode, ['included', 'deliverables'], true))
                        @svg('heroicon-o-check', 'mt-0.5 size-5 shrink-0 text-(--home-focus)')
                    @endif
                    <div class="min-w-0">
                        <h3 class="font-bold">{{ $row['title'] }}</h3>
                        @if(filled($row['text']))
                            <p class="mt-1 whitespace-pre-line leading-7 text-(--home-muted)">{{ $row['text'] }}</p>
                        @endif
                    </div>
                </div>
            </li>
        @endforeach
    </{{ $tag }}>
</section>
