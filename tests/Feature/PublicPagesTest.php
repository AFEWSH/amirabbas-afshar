<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_shells_render_with_labeled_placeholders(): void
    {
        $this->get('/')->assertOk()->assertSee('دربارهٔ من')->assertDontSee('متن معرفی موقت است');
        $this->get('/blog')->assertOk()->assertSee('هنوز مقاله‌ای منتشر نشده است.');
        $this->get('/projects')->assertOk()->assertSee('هنوز پروژه‌ای منتشر نشده است.');
    }

    public function test_sample_project_is_gone_and_unknown_slugs_do_not_render(): void
    {
        $this->get('/projects/sample-project')->assertNotFound();
        $this->get('/projects/unknown')->assertNotFound();
        $this->get('/blog/sample-article')->assertNotFound();
        $this->get('/blog/unknown')->assertNotFound();
    }

    public function test_home_contains_accessible_navigation_and_page_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('پرش به محتوا')
            ->assertSee('aria-label="ناوبری اصلی"', false)
            ->assertSee('href="'.route('projects.index').'"', false)
            ->assertSee('href="'.route('blog.index').'"', false);
    }

    public function test_internal_pages_share_the_home_header_footer_and_mobile_navigation(): void
    {
        Service::create([
            'name' => 'Example service',
            'name_fa' => 'خدمت نمونه',
            'duration' => 'Two weeks',
            'price' => 'Negotiable',
            'duration_fa' => 'دو هفته',
            'price_fa' => 'توافقی',
            'description' => 'Example description',
            'description_fa' => 'توضیح نمونه',
            'is_published' => true,
        ]);

        foreach (['' => 'home', '/en' => 'en.home'] as $prefix => $homeRoute) {
            $this->get($prefix ?: '/')->assertOk()->assertSee('href="#services"', false);

            foreach (['projects', 'blog', 'services', 'faqs'] as $page) {
                $this->get($prefix.'/'.$page)
                    ->assertOk()
                    ->assertSee('data-home-header', false)
                    ->assertSee('home-mobile-nav grid', false)
                    ->assertSee('data-footer-socials', false)
                    ->assertSee('data-footer-bubbles', false)
                    ->assertSee('href="'.route($homeRoute).'#services"', false)
                    ->assertSee('href="'.route($homeRoute).'#contact"', false);
            }
        }
    }
}
