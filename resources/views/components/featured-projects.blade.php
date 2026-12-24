@props(['projects', 'heading'])

@if($projects->isNotEmpty())
    <section id="projects" {{ $attributes->class('mx-auto w-[calc(100%-20px)] max-w-[1140px] min-w-0') }} aria-labelledby="projects-title">
        <h2 id="projects-title" class="home-heading-shimmer mb-8 text-center text-[clamp(2rem,4vw,3.125rem)] font-extrabold leading-tight text-balance">{{ $heading }}</h2>
        <div class="group/grid isolate grid min-w-0 gap-8 pb-1" data-featured-projects>
            @foreach($projects as $project)
                <x-project-card :project="$project" variant="featured" />
            @endforeach
        </div>
    </section>
@endif
