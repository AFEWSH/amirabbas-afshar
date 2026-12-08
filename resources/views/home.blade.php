<x-layouts.public :title="__('Home')" :profile="$profile" :description="$profile?->publicText('introduction') ?: null" :canonical="\App\Support\PublicUrl::route('home')">
    <div class="site-container home-flow">
        <section class="home-hero" aria-labelledby="home-title">
            <div class="home-hero-grid">
                <div class="home-hero-stage">
                    <div class="home-reference-title" lang="fa" dir="rtl" aria-hidden="true">سلام مــــن<br>علــــی هستم</div>
                    <div class="home-hero-badge" aria-hidden="true"><span>PREMIUM QUALITY</span><strong>2</strong></div>
                    <div class="home-hero-art" aria-hidden="true">
                        <img src="{{ asset('images/illustrations/hero-portrait.png') }}" class="section-illustration hero-illustration" alt="" width="1254" height="1254" fetchpriority="high" decoding="async">
                    </div>
                </div>
                <div class="home-reference-skills" dir="rtl" lang="fa" aria-label="نمونه مهارت‌ها">
                    <p class="home-reference-label">نمونه نمایشی</p>
                    @foreach ([['Figma & UI/UX Systems', 'تخصصی', 96], ['WordPress & Core PHP', 'توسعه‌دهنده ارشد', 92], ['Tailwind CSS & Webflow', 'مسلط', 88], ['JavaScript & React Framework', 'پیشرفته', 85]] as [$name, $level, $percent])
                        <div class="home-reference-skill">
                            <span class="home-reference-ring" style="--progress: {{ $percent }}%"><span dir="ltr">{{ $percent }}%</span></span>
                            <div><strong dir="ltr">{{ $name }}</strong><small>{{ $level }}</small></div>
                        </div>
                    @endforeach
                </div>
                <div class="home-hero-copy">
                    <h1 id="home-title" class="home-identity">{{ $profile?->publicText('full_name') ?: (app()->getLocale() === 'fa' ? __('Portfolio') : 'Amir Abbas Afshar') }}</h1>
                    <p class="home-role">{{ $profile?->publicText('title') ?: __('Full-Stack Developer | Backend-Focused') }}</p>
                    <p class="home-specialization">{{ $profile?->publicText('specialization') ?: 'PHP & Laravel' }}</p>
                    <p class="home-introduction">
                        @if($profile?->publicText('introduction')){{ $profile->publicText('introduction') }}@else<span class="home-placeholder">{{ __('Placeholder introduction — add one in Profile settings.') }}</span>@endif
                    </p>
                    <div class="home-actions">
                        <a class="button-primary" href="{{ \App\Support\PublicUrl::route('projects.index') }}">{{ __('View projects') }} <span aria-hidden="true">↗</span></a>
                        <a class="button-secondary home-button-dark" href="#contact">{{ __('Get in touch') }}</a>
                    </div>
                    @if($resumes->isNotEmpty())
                        <div class="home-hero-links" aria-label="{{ __('Resumes') }}">
                            @foreach($resumes as $resume)
                                <a class="underline decoration-cyan-950/30 underline-offset-4 hover:decoration-cyan-950" href="{{ route('resume.download', $resume->language) }}">{{ __('Download resume') }} <span aria-hidden="true">↓</span></a>
                            @endforeach
                        </div>
                    @endif
                    @if($socialLinks->isNotEmpty())
                        <ul class="home-hero-links" aria-label="{{ __('Social links') }}">
                            @foreach($socialLinks as $link)
                                @if(preg_match('/^https?:\/\//i', $link->url))
                                    <li><a class="underline decoration-cyan-950/30 underline-offset-4 hover:decoration-cyan-950" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">{{ $link->publicText('label') }} <span aria-hidden="true">↗</span></a></li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </section>

        <div class="home-reference-content">
            <section id="about" class="home-reference-section home-about-reference" aria-labelledby="about-title">
                <div class="about-content">
                    <h2 id="about-title">{{ __('About me') }}</h2>
                    <div class="home-about-copy">
                        @if($profile?->publicText('approach'))<p class="whitespace-pre-line">{{ $profile->publicText('approach') }}</p>@endif
                        @if($profile?->publicText('background'))<p class="whitespace-pre-line">{{ $profile->publicText('background') }}</p>@endif
                        @if($profile?->publicText('expertise'))<p><strong class="text-paper">{{ __('Expertise') }}:</strong> {{ $profile->publicText('expertise') }}</p>@endif
                        @if($profile?->publicText('interests'))<p><strong class="text-paper">{{ __('Interests') }}:</strong> {{ $profile->publicText('interests') }}</p>@endif
                        @unless($profile?->publicText('approach') || $profile?->publicText('background') || $profile?->publicText('expertise') || $profile?->publicText('interests'))
                            <p class="home-placeholder">{{ __('Profile details have not been added yet.') }}</p>
                        @endunless
                    </div>
                    <a class="home-about-link" href="#experience">{{ __('Work experience') }} <span aria-hidden="true">↓</span></a>
                </div>
            </section>

            <section class="home-gallery" aria-labelledby="gallery-title">
                <h2 class="home-preview-label" id="gallery-title">{{ __('Gallery design samples') }}</h2>
                @foreach ([['about-code.webp', 'skills-stack.webp', 'hero-laptop.webp'], ['hero-laptop.webp', 'about-code.webp', 'skills-stack.webp']] as $row)
                    <div class="home-gallery-row" aria-hidden="true">
                        @foreach ([$row[2], ...$row] as $illustration)
                            <div class="home-gallery-window">
                                <div class="home-gallery-bar"><span></span><i></i><i></i><i></i></div>
                                <div class="home-gallery-scene">
                                    <div class="home-gallery-lines"><b></b><b></b><span></span><span></span><i></i></div>
                                    <img src="{{ asset('images/illustrations/'.$illustration) }}" width="320" height="220" alt="" loading="lazy" decoding="async">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </section>

            <section id="projects" class="home-section" aria-labelledby="projects-title">
                <div class="home-section-heading">
                    <div>
                        <p class="home-kicker"><span></span>{{ __('Selected work') }}</p>
                        <h2 id="projects-title">{{ __('Projects') }}</h2>
                        <p>{{ __('A few selected projects') }}</p>
                    </div>
                    <a class="button-secondary" href="{{ \App\Support\PublicUrl::route('projects.index') }}">{{ __('All projects') }} <span aria-hidden="true">{{ app()->getLocale() === 'fa' ? '←' : '→' }}</span></a>
                </div>
                @if($featuredProjects->isEmpty())
                    <p class="home-empty">{{ __('No featured projects have been published yet.') }}</p>
                @else
                    <div class="grid gap-5 lg:grid-cols-2">@foreach($featuredProjects as $project)<x-project-card :project="$project" variant="featured" />@endforeach</div>
                @endif
            </section>

            <section id="services" class="home-reference-section" aria-labelledby="services-title">
                <header class="home-reference-heading"><h2 id="services-title">{{ __('My services') }}</h2></header>
                <div class="home-service-list">
                    @forelse($services as $service)
                        <article class="home-service-row">
                            <span class="home-service-number" dir="ltr" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="home-service-copy">
                                <h3>{{ $service->publicText('name') }}</h3>
                                <p>{{ $service->publicText('description') }}</p>
                                @if($service->publicText('duration'))
                                    <p class="home-service-duration">{{ __('Implementation duration') }} · {{ $service->publicText('duration') }}</p>
                                @endif
                            </div>
                            @if($service->publicText('price'))
                                <p class="home-service-price"><span class="sr-only">{{ __('Price') }}</span>{{ $service->publicText('price') }}</p>
                            @endif
                        </article>
                    @empty
                        <p class="home-empty">{{ __('No services have been published yet.') }}</p>
                    @endforelse
                </div>
                <a class="button-secondary home-section-link" href="{{ \App\Support\PublicUrl::route('services.index') }}">{{ __('All services') }}</a>
            </section>

            <aside class="home-reference-section home-statement">
                <p>{{ __('We love to create.') }}</p>
            </aside>

            <section id="experience" class="home-reference-section home-timeline" aria-labelledby="experience-title">
                <div class="home-reference-heading">
                    <div>
                        <h2 id="experience-title">{{ __('Work experience') }}</h2>
                    </div>
                </div>
                <div class="experience-columns">
                    <div class="experience-list">
                        @forelse($workExperiences as $experience)
                            <article class="experience-entry">
                                <div class="experience-marker" aria-hidden="true"><span class="home-briefcase"></span></div>
                                <div>
                                    <p class="text-sm font-semibold text-white/80">{{ $experience->start_date->locale(app()->getLocale())->isoFormat('MMM YYYY') }}@if($experience->is_current) – {{ __('Present') }} @elseif($experience->end_date) – {{ $experience->end_date->locale(app()->getLocale())->isoFormat('MMM YYYY') }} @endif</p>
                                    <h3>{{ $experience->publicText('job_title') }}</h3>
                                    <p class="font-medium text-white/80">{{ $experience->publicText('company') }}@if($experience->publicText('employment_type')) · {{ $experience->publicText('employment_type') }}@endif @if($experience->publicText('location')) · {{ $experience->publicText('location') }}@endif</p>
                                    @foreach(['description', 'responsibilities', 'achievements'] as $field)
                                        @if($experience->publicText($field))<p class="mt-3 whitespace-pre-line text-sm leading-6 text-white/75">{{ $experience->publicText($field) }}</p>@endif
                                    @endforeach
                                </div>
                            </article>
                        @empty
                            <p class="home-empty">{{ __('No work experience is listed yet.') }}</p>
                        @endforelse
                    </div>
                    <div class="education-list">
                        <h3 class="mb-4 text-lg font-bold text-paper">{{ __('Education') }}</h3>
                        @forelse($educations as $education)
                            <article class="education-entry">
                                <p class="text-sm text-muted">@if($education->start_date){{ $education->start_date->locale(app()->getLocale())->isoFormat('YYYY') }}@if($education->end_date) – {{ $education->end_date->locale(app()->getLocale())->isoFormat('YYYY') }}@endif @endif</p>
                                <h4>{{ $education->publicText('institution') }}</h4>
                                @if($education->publicText('degree') || $education->publicText('field_of_study'))<p>{{ collect([$education->publicText('degree'), $education->publicText('field_of_study')])->filter()->join(' · ') }}</p>@endif
                                @if($education->publicText('description'))<p class="mt-2 text-sm leading-6 text-muted">{{ $education->publicText('description') }}</p>@endif
                            </article>
                        @empty
                            <p class="text-sm text-muted">{{ __('No education is listed yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="home-reference-section home-social-preview" aria-labelledby="social-preview-title">
                <header class="home-reference-heading"><h2 id="social-preview-title">{{ __('My social network') }}</h2></header>
                <p class="home-preview-label">{{ __('Sample preview') }}</p>
                <div class="home-social-preview-grid">
                    @foreach ([['skills-stack.webp', 'Design tools'], ['about-code.webp', 'Interface design'], ['hero-laptop.webp', 'Learning to code']] as [$image, $topic])
                        <figure class="home-social-preview-card">
                            <div class="home-social-preview-top"><img src="{{ asset('images/logo.png') }}" alt="" width="32" height="32" loading="lazy"><span>{{ __('Sample post') }}</span><span aria-hidden="true">•••</span></div>
                            <div class="home-social-preview-art">
                                <p>{{ __($topic) }}</p>
                                <img src="{{ asset('images/illustrations/'.$image) }}" alt="" width="320" height="240" loading="lazy" decoding="async">
                            </div>
                            <figcaption class="home-social-preview-bottom"><span aria-hidden="true">♡　◯　↗</span><span>{{ __($topic) }}</span></figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>

            <section id="articles" class="home-reference-section" aria-labelledby="articles-title">
                <header class="home-reference-heading"><h2 id="articles-title">{{ __('Latest articles') }}</h2></header>
                @if($latestPosts->isEmpty())
                    <p class="home-empty">{{ __('No articles have been published yet.') }}</p>
                @else
                    <div class="home-writing-grid">
                        @foreach($latestPosts as $post)
                            <article class="home-writing-card">
                                <div class="home-writing-visual">
                                    <div class="home-writing-image">
                                        @if($post->featured_image_path)
                                            <img src="{{ route('blog-images.show', $post) }}" alt="{{ $post->publicText('featured_image_alt') ?: $post->publicText('title') }}" width="1200" height="675" loading="lazy" decoding="async">
                                        @else
                                            @php($fallbackImage = ['about-code.webp', 'skills-stack.webp', 'hero-laptop.webp'][$loop->index % 3])
                                            <img class="home-writing-fallback" src="{{ asset('images/illustrations/'.$fallbackImage) }}" alt="" width="1024" height="683" loading="lazy" decoding="async">
                                        @endif
                                        <span>{{ $post->category?->publicText('name') ?: __('Article') }}</span>
                                    </div>
                                    <span class="home-writing-arrow" aria-hidden="true">{{ app()->getLocale() === 'fa' ? '↖' : '↗' }}</span>
                                </div>
                                <h3><a href="{{ \App\Support\PublicUrl::route('blog.show', $post->slug) }}">{{ $post->publicText('title') }}</a></h3>
                                <p class="home-writing-date">{{ $post->published_at->locale(app()->getLocale())->isoFormat('D MMMM YYYY') }}</p>
                                <p class="home-writing-excerpt">{{ $post->publicText('excerpt') }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
                <a class="button-secondary home-section-link" href="{{ \App\Support\PublicUrl::route('blog.index') }}">{{ __('All articles') }}</a>
            </section>

            <section id="faqs" class="home-reference-section home-reference-faq" aria-labelledby="faq-title">
                <div class="home-reference-heading"><h2 id="faq-title">{{ __('Frequently asked questions') }}</h2></div>
                <x-faq-list :faqs="$faqs" :open-first="true" />
                <a class="button-secondary home-section-link" href="{{ \App\Support\PublicUrl::route('faqs.index') }}">{{ __('All frequently asked questions') }}</a>
            </section>

            <section id="skills" class="home-band home-skills" aria-labelledby="skills-title">
                <div class="skills-art" aria-hidden="true">
                    <img src="{{ asset('images/illustrations/skills-stack.webp') }}" class="section-illustration skills-illustration" alt="" width="1024" height="936" loading="lazy" decoding="async">
                </div>
                <div class="skills-content">
                    <p class="home-kicker"><span></span>{{ __('Skills') }}</p>
                    <h2 id="skills-title">{{ __('Skills and technologies') }}</h2>
                    <p class="home-band-intro">{{ __('Technical areas and tools') }}</p>
                    @if($skillCategories->isEmpty())
                        <p class="home-empty home-empty-dark">{{ __('No visible skills have been added yet.') }}</p>
                    @else
                        <div class="skill-groups">
                            @foreach($skillCategories as $category)
                                <div class="skill-group">
                                    <h3>{{ $category->publicText('name') }}</h3>
                                    <ul>
                                        @foreach($category->skills as $skill)
                                            <li><span>{{ $skill->publicText('name') }}</span><span class="skill-level">{{ __(ucfirst($skill->proficiency)) }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section id="contact" class="home-reference-section home-contact-reference" aria-labelledby="contact-title">
                <div class="home-contact-panel">
                    <p class="home-contact-kicker"><span aria-hidden="true"></span>{{ __('Contact') }}</p>
                    <h2 id="contact-title">{{ __('Let’s connect') }}</h2>
                    <p class="home-contact-description">{{ __('Have a question or a project in mind? Send a message.') }}</p>
                    <button type="button" class="contact-open-button" data-contact-open aria-haspopup="dialog" aria-controls="contact-dialog">{{ __('Send message') }} <span aria-hidden="true">➤</span></button>

                    @if(session('contact_success'))<p class="mt-5 rounded-xl border border-cyan-950/20 bg-white/50 p-4 font-medium text-cyan-950" role="status">{{ session('contact_success') }}</p>@endif
                </div>
                <ul class="home-contact-links" aria-label="{{ __('Social links') }}">
                    @foreach($socialLinks as $link)
                        @if(preg_match('/^https?:\/\//i', $link->url))
                            <li><a class="contact-social" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link->publicText('label') }}" title="{{ $link->publicText('label') }}"><x-contact-icon :url="$link->url" :icon="$link->icon_key" /><span>{{ $link->publicText('label') }}</span><span class="home-contact-arrow" aria-hidden="true">↗</span></a></li>
                        @endif
                    @endforeach
                    @if($profile?->contact_email)
                        <li><a class="contact-social" href="mailto:{{ $profile->contact_email }}" aria-label="{{ __('Or email') }}" title="{{ $profile->contact_email }}"><x-contact-icon :url="'mailto:'.$profile->contact_email" /><span>{{ __('Or email') }}</span><span class="home-contact-arrow" aria-hidden="true">↗</span></a></li>
                    @endif
                </ul>
            </section>
        </div>

        <dialog id="contact-dialog" class="contact-dialog" aria-labelledby="contact-dialog-title" @if($errors->any() || session('contact_error')) data-auto-open @endif>
            <div class="contact-dialog-panel">
                <div class="contact-dialog-heading">
                    <h2 id="contact-dialog-title">{{ __('Send message') }}</h2>
                    <button type="button" class="contact-dialog-close" data-contact-close aria-label="{{ __('Close') }}"><span aria-hidden="true">×</span></button>
                </div>
                <p class="mt-2 text-sm leading-7 text-muted">{{ __('Have a question or a project in mind? Send a message.') }}</p>
                @if(session('contact_error'))<p class="mt-5 rounded-xl border border-red-900/20 bg-red-50/70 p-4 font-medium text-red-900" role="alert">{{ session('contact_error') }}</p>@endif
                @if($errors->any())<div class="mt-5 rounded-xl border border-red-900/20 bg-red-50/70 p-4 text-red-900" role="alert"><p>{{ __('Please correct the following:') }}</p><ul class="mt-2 list-disc ps-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <form method="POST" action="{{ \App\Support\PublicUrl::route('contact.store') }}" class="contact-form">
                    @csrf
                    <div class="sr-only" aria-hidden="true"><label for="website">{{ __('Website') }}</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="contact-label" for="contact-name">{{ __('Name') }}</label><input class="contact-input" id="contact-name" name="name" type="text" maxlength="120" autocomplete="name" value="{{ old('name') }}" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"></div>
                        <div><label class="contact-label" for="contact-email">{{ __('Email') }}</label><input class="contact-input" id="contact-email" name="email" type="email" maxlength="254" autocomplete="email" value="{{ old('email') }}" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"></div>
                    </div>
                    <div><label class="contact-label" for="contact-subject">{{ __('Subject') }}</label><input class="contact-input" id="contact-subject" name="subject" type="text" maxlength="200" value="{{ old('subject') }}" required aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"></div>
                    <div><label class="contact-label" for="contact-message">{{ __('Message') }}</label><textarea class="contact-input min-h-32" id="contact-message" name="message" maxlength="5000" required aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}">{{ old('message') }}</textarea></div>
                    <button class="button-primary" type="submit">{{ __('Send message') }} <span aria-hidden="true">↗</span></button>
                </form>
            </div>
        </dialog>
    </div>
</x-layouts.public>
