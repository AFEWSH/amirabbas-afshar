<?php

namespace App\Providers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ResumeFile;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\WorkExperience;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('components.layouts.public', function (ViewInstance $view): void {
            $data = $view->getData();
            $profile = $data['profile'] ?? Profile::find(1);
            $view->with('profile', $profile);

            if (($data['variant'] ?? null) !== 'home') {
                $view->with('visibleHomeSections', [
                    'Home' => true,
                    'About' => filled($profile?->publicAboutContent())
                        || ResumeFile::where('language', app()->getLocale())->get()->contains(fn (ResumeFile $resume) => $resume->isAvailable()),
                    'Projects' => Project::published()->availableInPublicLocale('title')->availableInPublicLocale('summary')->where('is_featured', true)->exists(),
                    'Services' => Service::publiclyAvailable()->exists(),
                    'Experience' => WorkExperience::visible()->availableInPublicLocale('company')->availableInPublicLocale('job_title')->exists(),
                    'Articles' => BlogPost::published()->availableInPublicLocale('title')->availableInPublicLocale('excerpt')->availableInPublicLocale('content')->exists(),
                    'FAQ' => Faq::publiclyAvailable()->exists(),
                    'Contact' => true,
                ]);
            }

            $view->with('settings', SiteSetting::find(1));
            $view->with('footerSocialLinks', SocialLink::visible()->availableInPublicLocale('label')->orderBy('sort_order')->orderBy('id')->get());
        });
    }
}
