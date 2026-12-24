<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Models\WorkExperience;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLocaleRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_use_their_own_locale_direction_and_links(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('lang="fa" dir="rtl"', false)
            ->assertSee('href="'.route('en.home').'"', false);

        $this->get('/en')->assertOk()
            ->assertSee('lang="en" dir="ltr"', false)
            ->assertSee('href="'.route('home').'"', false);

        $this->get('/projects')->assertOk()
            ->assertSee('lang="fa" dir="rtl"', false)
            ->assertSee('href="'.route('projects.index').'"', false);

        $this->get('/en/projects')->assertOk()
            ->assertSee('lang="en" dir="ltr"', false)
            ->assertSee('href="'.route('en.projects.index').'"', false)
            ->assertSee('href="'.route('en.home').'#contact'.'"', false);

        $this->get('/blog')->assertOk()->assertSee('lang="fa" dir="rtl"', false);
        $this->get('/en/blog')->assertOk()->assertSee('lang="en" dir="ltr"', false);
    }

    public function test_home_mobile_navigation_shows_primary_links_and_moves_remaining_links_into_more(): void
    {
        $this->createHomeContent();

        foreach (['/' => 'تماس با من', '/en' => 'Contact me'] as $path => $contactLabel) {
            $response = $this->get($path)->assertOk();
            $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
            $nav = $document->querySelector('nav.home-mobile-nav');
            $this->assertNotNull($nav);
            $trigger = $nav->querySelector('button[aria-controls="home-more"]');
            $this->assertNotNull($trigger);
            $this->assertSame($nav->lastElementChild, $trigger);
            $this->assertNotNull($trigger->querySelector('svg'));
            $sheet = $document->querySelector('dialog#home-more');
            $this->assertNotNull($sheet);
            $this->assertFalse($sheet->hasAttribute('open'));

            $anchors = [];
            foreach ($nav->querySelectorAll('a') as $link) {
                $anchor = $link->getAttribute('href');
                $anchors[] = $anchor;
                $this->assertNotNull($document->querySelector('section'.$anchor));
                $this->assertNotNull($link->querySelector('svg path'));
            }

            $this->assertSame(['#services', '#projects', '#home', '#contact'], $anchors);
            $this->assertSame($contactLabel, trim($nav->querySelector('a[href="#contact"]')->textContent));

            $moreAnchors = [];
            foreach ($sheet->querySelectorAll('a') as $link) {
                $anchor = $link->getAttribute('href');
                $moreAnchors[] = $anchor;
                $this->assertNotNull($document->querySelector('section'.$anchor));
            }
            $this->assertSame(['#about', '#experience', '#faqs'], $moreAnchors);
        }

        foreach (['/projects' => 'home', '/en/projects' => 'en.home'] as $path => $homeRoute) {
            $response = $this->get($path)->assertOk();
            $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);

            $this->assertNotNull($document->querySelector('nav.home-mobile-nav a[href="'.route($homeRoute).'#contact"]'));
        }
    }

    public function test_home_footer_links_to_page_sections_in_both_locales(): void
    {
        $this->createHomeContent();

        foreach (['/', '/en'] as $path) {
            $response = $this->get($path)->assertOk();
            $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);

            $anchors = [];
            foreach ($document->querySelectorAll('footer nav a') as $link) {
                $anchors[] = $link->getAttribute('href');
            }

            $this->assertSame(['#contact', '#projects', '#about', '#articles', '#services', '#faqs'], $anchors);

            foreach ($anchors as $anchor) {
                $this->assertNotNull($document->querySelector('section'.$anchor));
            }
        }
    }

    public function test_home_hides_empty_sections_and_their_navigation_links(): void
    {
        Project::create(['title' => 'Draft project', 'slug' => 'draft', 'summary' => 'Draft', 'status' => 'draft', 'is_featured' => true]);

        foreach (['/', '/en'] as $path) {
            $response = $this->get($path)->assertOk();
            $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);

            foreach (['about', 'projects', 'services', 'experience', 'articles', 'faqs'] as $id) {
                $this->assertNull($document->querySelector('section#'.$id));
                $this->assertNull($document->querySelector('a[href="#'.$id.'"]'));
            }

            $this->assertNull($document->querySelector('#home-more'));
            $this->assertNotNull($document->querySelector('section#contact'));
            $this->assertNotNull($document->querySelector('nav.home-mobile-nav a[href="#contact"]'));
        }
    }

    public function test_detail_switch_keeps_slug_and_drafts_are_hidden_in_both_locales(): void
    {
        Project::create(['title' => 'Live project', 'title_fa' => 'پروژه زنده', 'summary_fa' => 'خلاصه', 'slug' => 'live-project', 'summary' => 'Summary', 'status' => 'published', 'published_at' => now()->subDay()]);
        Project::create(['title' => 'Draft project', 'slug' => 'draft-project', 'summary' => 'Summary', 'status' => 'draft']);
        BlogPost::create(['title' => 'Live post', 'title_fa' => 'مقاله زنده', 'excerpt_fa' => 'خلاصه', 'content_fa' => '<p>متن</p>', 'slug' => 'live-post', 'excerpt' => 'Excerpt', 'content' => '<p>Content</p>', 'status' => 'published', 'published_at' => now()->subDay()]);
        BlogPost::create(['title' => 'Draft post', 'slug' => 'draft-post', 'excerpt' => 'Excerpt', 'content' => '<p>Content</p>', 'status' => 'draft']);

        $this->get('/projects/live-project')->assertOk()->assertSee('href="'.route('en.projects.show', 'live-project').'"', false);
        $this->get('/en/projects/live-project')->assertOk()->assertSee('href="'.route('projects.show', 'live-project').'"', false);
        $this->get('/blog/live-post')->assertOk()->assertSee('href="'.route('en.blog.show', 'live-post').'"', false);
        $this->get('/en/blog/live-post')->assertOk()->assertSee('href="'.route('blog.show', 'live-post').'"', false);

        foreach (['/projects/draft-project', '/en/projects/draft-project', '/blog/draft-post', '/en/blog/draft-post'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_english_contact_stays_on_english_page_and_admin_stays_english(): void
    {
        $this->post('/en/contact', ['name' => 'Visitor', 'email' => 'visitor@example.test', 'subject' => 'Question', 'message' => 'Hello, I have a question.'])
            ->assertRedirect(route('en.home').'#contact');

        $this->get('/admin/login')->assertOk()->assertSee('lang="en"', false);
    }

    private function createHomeContent(): void
    {
        Profile::create(['id' => 1, 'full_name' => 'Name', 'approach' => 'Approach', 'approach_fa' => 'رویکرد']);
        WorkExperience::create(['company' => 'Company', 'company_fa' => 'شرکت', 'job_title' => 'Developer', 'job_title_fa' => 'توسعه‌دهنده', 'start_date' => '2024-01-01', 'is_visible' => true]);
        Project::create(['title' => 'Project', 'title_fa' => 'پروژه', 'summary' => 'Summary', 'summary_fa' => 'خلاصه', 'slug' => 'featured', 'status' => 'published', 'published_at' => now()->subDay(), 'is_featured' => true]);
        Service::create(['name' => 'Service', 'name_fa' => 'خدمت', 'duration' => 'One week', 'duration_fa' => 'یک هفته', 'price' => 'Fixed', 'price_fa' => 'ثابت', 'description' => 'Description', 'description_fa' => 'توضیحات', 'is_published' => true]);
        BlogPost::create(['title' => 'Article', 'title_fa' => 'مقاله', 'excerpt' => 'Excerpt', 'excerpt_fa' => 'خلاصه', 'content' => 'Content', 'content_fa' => 'متن', 'slug' => 'article', 'status' => 'published', 'published_at' => now()->subDay()]);
        Faq::create(['question' => 'Question', 'question_fa' => 'سؤال', 'answer' => 'Answer', 'answer_fa' => 'پاسخ', 'is_published' => true]);
    }
}
