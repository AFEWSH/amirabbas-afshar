<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogImageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomPageController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectImageController;
use App\Http\Controllers\ResumeDownloadController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteAssetController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SocialLinkImageController;
use App\Http\Middleware\SetPublicLocale;
use App\Models\CustomPage;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sharing-image', SiteAssetController::class)->name('site.sharing-image');
Route::get('/project-images/{image}', ProjectImageController::class)->name('project-images.show');
Route::get('/blog-images/{post}', BlogImageController::class)->name('blog-images.show');
Route::get('/social-link-images/{socialLink}', SocialLinkImageController::class)->name('social-link-images.show');
Route::get('/social-link-icons/{socialLink}', SocialLinkImageController::class)->defaults('variant', 'icon')->name('social-link-icons.show');
Route::get('/resume/{language}', ResumeDownloadController::class)->name('resume.download');

foreach (['en' => 'en', 'fa' => ''] as $locale => $prefix) {
    Route::prefix($prefix)->name($prefix === '' ? '' : 'en.')->middleware(SetPublicLocale::class.':'.$locale)->group(function (): void {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/services', ServiceController::class)->name('services.index');
        Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
        Route::get('/services/{slug}/image', [ServiceController::class, 'image'])->name('services.image');
        Route::get('/services/{slug}/configure', [ServiceController::class, 'configuration'])->name('services.configuration');
        Route::post('/services/{slug}/configure', [ServiceController::class, 'configure'])
            ->middleware('throttle:120,1')->name('services.configure');
        Route::get('/faqs', FaqController::class)->name('faqs.index');
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
        Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
        Route::get('/{path}', CustomPageController::class)
            ->where('path', '(?!'.CustomPage::RESERVED_ROOT_PATTERN.')[^.]+')
            ->fallback()->name('custom-pages.show');
    });
}
