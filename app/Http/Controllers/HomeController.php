<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Education;
use App\Models\Faq;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\ResumeFile;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\WorkExperience;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class HomeController
{
    public function __invoke(): View
    {
        $socialLinks = SocialLink::visible()->availableInPublicLocale('label')->orderBy('sort_order')->orderBy('id')->get();
        $socialImageDisk = Storage::disk('social_link_images');

        return view('home', [
            'contactPhone' => SiteSetting::find(1)?->contact_phone,
            'services' => Service::publiclyAvailable()->limit(3)->get(),
            'faqs' => Faq::publiclyAvailable()->limit(5)->get(),
            'galleryImages' => ProjectImage::query()
                ->where('show_in_home_gallery', true)
                ->whereHas('project', fn ($query) => $query->published())
                ->orderBy('project_id')->orderBy('sort_order')->orderBy('id')->get()
                ->filter(fn (ProjectImage $image): bool => Storage::disk('project_images')->exists($image->path))
                ->values(),
            'profile' => Profile::find(1),
            'socialLinks' => $socialLinks,
            'socialPreviews' => $socialLinks->filter(fn (SocialLink $link): bool => preg_match('/^https?:\/\//i', $link->url) === 1
                && filled($link->preview_image_path)
                && $socialImageDisk->exists($link->preview_image_path))->values(),
            'skillCategories' => SkillCategory::visible()
                ->availableInPublicLocale('name')
                ->whereHas('skills', fn ($query) => $query->visible()->availableInPublicLocale('name'))
                ->with(['skills' => fn ($query) => $query->visible()->availableInPublicLocale('name')->orderBy('sort_order')->orderBy('id')])
                ->orderBy('sort_order')->orderBy('id')->get(),
            'workExperiences' => WorkExperience::visible()->availableInPublicLocale('company')->availableInPublicLocale('job_title')->orderBy('sort_order')->orderByDesc('start_date')->orderBy('id')->get(),
            'educations' => Education::visible()->availableInPublicLocale('institution')->orderBy('sort_order')->orderByDesc('start_date')->orderBy('id')->get(),
            'featuredProjects' => Project::published()->availableInPublicLocale('title')->availableInPublicLocale('summary')->where('is_featured', true)
                ->with(['category', 'technologies', 'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
                ->orderBy('sort_order')->orderByDesc('published_at')->orderBy('id')->limit(6)->get(),
            'latestPosts' => BlogPost::published()->availableInPublicLocale('title')->availableInPublicLocale('excerpt')->availableInPublicLocale('content')->with('category')->orderByDesc('published_at')->orderByDesc('id')->limit(3)->get(),
            'resumes' => ResumeFile::where('language', app()->getLocale())->get()->filter(fn (ResumeFile $resume): bool => $resume->isAvailable()),
        ]);
    }
}
