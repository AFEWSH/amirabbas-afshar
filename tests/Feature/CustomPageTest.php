<?php

namespace Tests\Feature;

use App\Filament\Resources\CustomPages\Pages\ManageCustomPages;
use App\Models\CustomPage;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CustomPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_html_source_with_rtl_tables_and_separators(): void
    {
        $admin = User::forceCreate(['name' => 'Admin', 'email' => 'html@example.test', 'password' => 'password', 'is_admin' => true]);
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ManageCustomPages::class)->callAction('create', data: [
            'title' => 'شرایط پشتیبانی',
            'path' => 'support-terms',
            'html_content' => '<div dir="rtl"><h2>پشتیبانی</h2><hr><table style="width: 100%"><thead><tr><th>هزینه</th></tr></thead><tbody><tr><td>۱۵,۰۰۰,۰۰۰ تومان</td></tr></tbody></table><script>alert(1)</script></div>',
            'is_published' => true,
        ])->assertHasNoErrors();

        $this->get('/support-terms')->assertOk()
            ->assertSee('<div dir="rtl">', false)
            ->assertSee('<hr />', false)
            ->assertSee('<th>هزینه</th>', false)
            ->assertSee('<td>۱۵,۰۰۰,۰۰۰ تومان</td>', false)
            ->assertDontSee('alert(1)', false);
    }

    public function test_admin_can_create_a_draft_publish_it_and_change_its_url(): void
    {
        $this->get('/admin/pages')->assertRedirect('/admin/login');

        $user = User::create(['name' => 'Page editor', 'email' => 'editor@example.test', 'password' => 'password']);
        $this->actingAs($user)->get('/admin/pages')->assertForbidden();
        $user->forceFill(['is_admin' => true])->save();
        $this->get('/admin/pages')->assertOk();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ManageCustomPages::class)->callAction('create', data: [
            'title' => 'راهنمای آزمایشی',
            'path' => 'راهنما/شروع',
            'content' => '<h2>عنوان بخش</h2><p>این متن <strong>پررنگ</strong> است.</p>',
        ])->assertHasNoErrors();

        $page = CustomPage::firstOrFail();
        $this->assertSame('fa', $page->locale);
        $this->assertFalse($page->is_published);
        $this->get($page->publicUrl())->assertNotFound();

        Livewire::test(ManageCustomPages::class)
            ->callAction(TestAction::make('edit')->table($page), data: ['is_published' => true])
            ->assertHasNoErrors();

        $this->get($page->publicUrl())->assertOk()
            ->assertSee('lang="fa" dir="rtl"', false)
            ->assertSee('<h2>عنوان بخش</h2>', false)
            ->assertSee('<strong>پررنگ</strong>', false)
            ->assertSee('<link rel="canonical" href="'.$page->publicUrl().'">', false);

        Livewire::test(ManageCustomPages::class)
            ->callAction(TestAction::make('edit')->table($page), data: ['path' => 'راهنما/مقدمه'])
            ->assertHasNoErrors();

        $this->get($page->publicUrl())->assertNotFound();
        $this->get($page->refresh()->publicUrl())->assertOk();

        Livewire::test(ManageCustomPages::class)
            ->callAction(TestAction::make('edit')->table($page), data: ['is_published' => false])
            ->assertHasNoErrors();
        $this->get($page->publicUrl())->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertDontSee($page->publicUrl());
    }

    public function test_url_validation_protects_existing_routes_and_enforces_uniqueness_within_a_language(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $pageData = ['title' => 'Test page', 'content' => '<p>Test body</p>', 'locale' => 'fa'];
        CustomPage::create($pageData + ['path' => 'guides/start']);

        foreach (['guides/start', 'admin/new', 'Blog/other', 'en/guide', 'build/file', 'https://example.test', 'guide/../other'] as $path) {
            Livewire::test(ManageCustomPages::class)
                ->callAction('create', data: $pageData + ['path' => $path])->assertHasFormErrors(['path']);
        }

        Livewire::test(ManageCustomPages::class)
            ->callAction('create', data: array_replace($pageData, ['locale' => 'en', 'path' => 'guides/start']))
            ->assertHasNoErrors();
        $this->assertDatabaseCount('custom_pages', 2);

        $this->get('/blog')->assertOk();
        $this->get('/contact')->assertMethodNotAllowed();
        $this->get('/en/admin/new')->assertNotFound();
    }

    public function test_public_page_is_localized_and_sanitized_and_appears_in_the_sitemap(): void
    {
        $page = CustomPage::create([
            'title' => 'Test & example',
            'path' => 'guides/getting-started',
            'locale' => 'en',
            'content' => '<p>Read the <a href="/en/blog">blog</a>.</p><script>alert(1)</script><p><a href="javascript:alert(2)">Unsafe link</a></p>',
            'is_published' => true,
        ]);

        $this->get('/en/guides/getting-started')->assertOk()
            ->assertSee('lang="en" dir="ltr"', false)
            ->assertSee('Test &amp; example', false)
            ->assertSee('href="/en/blog"', false)
            ->assertDontSee('alert(1)', false)
            ->assertDontSee('javascript:alert', false)
            ->assertSee('href="'.route('home').'" lang="fa"', false);
        $this->get('/guides/getting-started')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee('<loc>'.$page->publicUrl().'</loc>', false);
    }
}
