<?php

namespace Tests\Feature;

use App\Filament\Resources\Services\Pages\ManageServices;
use App\Models\Service;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_filter_publication_and_translations_and_escape_content(): void
    {
        Service::create(['name' => 'Public service', 'duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable', 'description' => '<script>alert(1)</script>', 'name_fa' => 'خدمت عمومی', 'duration_fa' => 'حدود دو هفته', 'price_fa' => 'توافقی', 'description_fa' => 'توضیحات عمومی', 'is_published' => true]);
        Service::create(['name' => 'Draft secret', 'duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable', 'description' => 'Private description']);
        Service::create(['name' => 'English only', 'duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable', 'description' => 'English description', 'is_published' => true]);
        foreach (['/', '/services'] as $url) {
            $this->get($url)->assertOk()->assertSee('خدمت عمومی')->assertSee('توضیحات عمومی')->assertDontSee('Draft secret')->assertDontSee('English only');
        }
        foreach (['/en', '/en/services'] as $url) {
            $this->get($url)->assertOk()->assertSee('Public service')->assertSee('English only')->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('Draft secret');
        }
        $this->get('/services')->assertSee('حدود دو هفته')->assertSee('توافقی')->assertSee(route('en.services.index'));
        $this->get('/en/services')->assertSee('About 2 weeks')->assertSee('From $500 / negotiable');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/services');
    }

    public function test_home_is_limited_but_index_contains_all_services_in_order(): void
    {
        foreach (range(1, 7) as $i) {
            Service::create(['name' => "Service $i", 'duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable', 'description' => "Description $i", 'sort_order' => $i, 'is_published' => true]);
        }
        $this->get('/en')->assertOk()->assertSeeInOrder(['Service 1', 'Service 3'])->assertDontSee('Service 4');
        $this->get('/en/services')->assertOk()->assertSeeInOrder(['Service 1', 'Service 6', 'Service 7']);
    }

    public function test_demo_links_on_service_details_are_optional_and_localized(): void
    {
        $service = Service::create([
            'name' => 'Example service', 'description' => 'Example description',
            'name_fa' => 'خدمت آزمایشی', 'description_fa' => 'توضیحات آزمایشی',
            'slug' => 'demo-service', 'is_published' => true,
            'demo_url' => 'https://demo.example.test/', 'admin_demo_url' => 'http://admin.example.test/',
        ]);

        foreach (['/en/services/demo-service', '/services/demo-service'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('href="https://demo.example.test/"', false)
                ->assertSee('href="http://admin.example.test/"', false);
        }

        $this->get('/services/demo-service')->assertSee('مشاهدهٔ دموی پنل مدیریت');
        $this->get('/en/services/demo-service')->assertSee('View service demo');

        $service->update(['demo_url' => null, 'admin_demo_url' => 'javascript:alert(1)']);
        $this->get('/en/services/demo-service')->assertOk()
            ->assertDontSee('View service demo')->assertDontSee('View admin demo');
    }

    public function test_admin_access_and_create_edit_delete_and_validation(): void
    {
        $this->get('/admin/services')->assertRedirect('/admin/login');
        $user = User::create(['name' => 'User', 'email' => 'service@example.test', 'password' => 'password']);
        $this->actingAs($user)->get('/admin/services')->assertForbidden();
        $user->forceFill(['is_admin' => true])->save();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($user)->get('/admin/services')->assertOk();
        Livewire::test(ManageServices::class)->callAction('create', data: ['name' => '', 'duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable', 'description' => '', 'sort_order' => -1])->assertHasErrors();
        Livewire::test(ManageServices::class)->callAction('create', data: ['name' => 'New service', 'duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable', 'description' => 'New description', 'sort_order' => 1, 'is_published' => true])->assertHasNoErrors();
        $this->assertDatabaseHas('services', ['duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable']);
        Livewire::test(ManageServices::class)->callAction('create', data: ['name' => 'Invalid', 'description' => 'Description', 'duration' => '', 'price' => str_repeat('x', 256), 'sort_order' => 0])->assertHasErrors();
        $service = Service::firstOrFail();
        Livewire::test(ManageServices::class)->callTableAction('edit', $service, ['name' => 'Updated service', 'duration' => 'About 2 weeks', 'price' => 'From $500 / negotiable', 'description' => 'Updated description', 'name_fa' => 'خدمت', 'duration_fa' => 'حدود دو هفته', 'price_fa' => 'توافقی', 'description_fa' => 'توضیحات', 'sort_order' => 2, 'is_published' => false])->assertHasNoErrors();
        $this->assertDatabaseHas('services', ['name' => 'Updated service', 'is_published' => false]);
        Livewire::test(ManageServices::class)->callTableAction('edit', $service, [
            'demo_url' => 'ftp://demo.example.test/', 'admin_demo_url' => 'javascript:alert(1)',
        ])->assertHasErrors();
        Livewire::test(ManageServices::class)->callTableAction('edit', $service, [
            'demo_url' => 'https://demo.example.test/', 'admin_demo_url' => 'https://admin.example.test/',
        ])->assertHasNoErrors();
        $this->assertDatabaseHas('services', [
            'id' => $service->id, 'demo_url' => 'https://demo.example.test/', 'admin_demo_url' => 'https://admin.example.test/',
        ]);
        Livewire::test(ManageServices::class)->callTableAction('delete', $service)->assertHasNoErrors();
        $this->assertDatabaseCount('services', 0);
    }
}
