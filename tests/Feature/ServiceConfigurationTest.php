<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Filament\Resources\ServiceModules\Pages\ManageServiceModules;
use App\Filament\Resources\ServicePackages\Pages\ManageServicePackages;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceModule;
use App\Models\ServiceModuleAssignment;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceConfigurationTest extends TestCase
{
    use RefreshDatabase;

    private const NAME = 'Example Service';

    private const URL = '/en/services/example-service';

    private const INQUIRY = [
        'name' => 'Example visitor', 'email' => 'visitor@example.test',
        'phone' => '+98 123 456 7890', 'business' => 'Example business',
        'message' => 'I would like to discuss the project scope and schedule.',
    ];

    public function test_bilingual_detail_links_metadata_and_catalog_only_content(): void
    {
        $service = $this->service([
            'detail_sections' => ['benefits' => [['title' => 'Example benefit', 'title_fa' => 'مزیت آزمایشی', 'icon' => 'check-circle']]],
            'seo_title' => 'Example SEO title', 'overview' => 'Example overview', 'image_path' => 'services/example.png', 'image_alt' => 'Example photo',
        ]);
        Storage::fake('site_assets');
        Storage::disk('site_assets')->put('services/example.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0IQAAAAASUVORK5CYII='));
        $faq = Faq::create(['question' => 'Example detail FAQ', 'answer' => 'Example detail answer', 'is_published' => true]);
        $draftFaq = Faq::create(['question' => 'Draft FAQ', 'answer' => 'Private']);
        $service->faqs()->attach([$faq->id, $draftFaq->id]);
        $project = Project::create(['title' => 'Public related project', 'title_fa' => 'پروژهٔ مرتبط', 'slug' => 'related-project', 'summary' => 'Project summary', 'summary_fa' => 'خلاصهٔ پروژه', 'live_url' => 'https://project.example.test/', 'status' => 'published', 'published_at' => now()->subDay()]);
        $draft = Project::create(['title' => 'Private related project', 'slug' => 'private-project', 'summary' => 'Private project summary']);
        $service->projects()->attach([$project->id, $draft->id]);
        $legacy = Service::create(['name' => 'Legacy offer', 'description' => 'Legacy details', 'price' => 'By agreement', 'duration' => 'About a week', 'is_published' => true]);
        $service->relatedServices()->attach($legacy);
        Service::create(['name' => 'Private service', 'description' => 'Unpublished', 'slug' => 'private-service']);

        $this->get('/en')->assertOk()->assertSee(self::URL);
        $this->get('/en/services')->assertOk()->assertSee(self::URL)->assertSee('Legacy offer');
        $this->get(self::URL)->assertOk()
            ->assertSee('Example SEO title')->assertSee('2 weeks')
            ->assertSee('<b>Example service description</b>')->assertDontSee('<b>Example service description</b>', false)
            ->assertDontSee('Example photo')->assertDontSee('Example benefit')
            ->assertDontSee('Example overview')->assertDontSee('Example detail FAQ')->assertDontSee('Draft FAQ')
            ->assertSee('Public related project')->assertSee('href="https://project.example.test/"', false)->assertDontSee('Private related project')->assertDontSee('Legacy offer')
            ->assertSee('BreadcrumbList')->assertSee('hreflang="fa-IR"', false)->assertSee('rel="canonical"', false)
            ->assertDontSee('data-service-configurator', false)->assertDontSee('service-package-grid', false);
        $this->get('/services/example-service')->assertOk()->assertSee('dir="rtl"', false)
            ->assertSee('دو هفته')->assertSee('پروژهٔ مرتبط')->assertSee('href="https://project.example.test/"', false)->assertDontSee('مزیت آزمایشی')->assertDontSee('Example overview')->assertDontSee('Example detail FAQ');
        $this->get(self::URL.'/image')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get('/en/services/private-service')->assertNotFound();
        $this->get('/en/services/private-service/image')->assertNotFound();
        $this->get('/en/services/private-service/configure')->assertNotFound();
        $this->get('/en/services/'.$legacy->publicSlug())->assertOk()->assertSee('About a week')->assertDontSee('hreflang="fa-IR"', false);
        $this->get('/services/'.$legacy->publicSlug())->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee(self::URL)->assertSee('/services/example-service')->assertDontSee('private-service');
    }

    public function test_bilingual_package_features_and_custom_quote_without_modules(): void
    {
        $service = $this->service();
        $package = $service->packages()->create([
            'catalog_key' => 'example-essential',
            'name' => 'Essential', 'name_fa' => 'فروشگاه پایه',
            'value_proposition' => 'Run your online store', 'value_proposition_fa' => 'مدیریت فروشگاه اینترنتی',
            'feature_groups' => [
                [
                    'title' => 'Orders', 'title_fa' => 'سفارش‌ها',
                    'items' => [['label' => '<em>PDF invoices</em>', 'label_fa' => 'فاکتور PDF']],
                ],
                ['title' => 'Store launch', 'title_fa' => 'راه‌اندازی فروشگاه', 'items' => []],
                ['title' => 'Training', 'title_fa' => 'آموزش مدیریت فروشگاه'],
            ],
            'is_active' => true, 'is_recommended' => true, 'inherit_service_price' => false,
        ]);
        $service->packages()->create(['name' => 'Draft package', 'name_fa' => 'پکیج خصوصی', 'is_active' => false]);
        $service->packages()->create(['name' => 'English-only package', 'is_active' => true, 'sort_order' => 1]);

        $this->get(self::URL)->assertOk()
            ->assertSee('Run your online store')->assertSee('<em>PDF invoices</em>')
            ->assertSeeTextInOrder(['Orders', 'Store launch', 'Training'])
            ->assertSeeTextInOrder(['Essential', 'English-only package'])
            ->assertSee('data-recommended', false)->assertSee(self::URL.'/configure?package='.$package->id)
            ->assertDontSee('Draft package')->assertDontSee('data-service-configurator', false)->assertDontSee('data-featured-projects', false)
            ->assertDontSee('راه‌اندازی فروشگاه')
            ->assertDontSee('<em>PDF invoices</em>', false)->assertDontSee('فاکتور PDF');
        $this->get('/services/example-service')->assertOk()
            ->assertSee('مدیریت فروشگاه اینترنتی')->assertSee('فاکتور PDF')->assertDontSee('PDF invoices')
            ->assertSeeTextInOrder(['سفارش‌ها', 'راه‌اندازی فروشگاه', 'آموزش مدیریت فروشگاه'])
            ->assertSee('انتخاب فروشگاه پایه')
            ->assertDontSee('پکیج خصوصی')->assertDontSee('English-only package')->assertDontSee('Store launch');

        $this->postJson(self::URL.'/configure', ['intent' => 'package', 'package_id' => $package->id])
            ->assertOk()->assertJsonPath('package_id', $package->id)
            ->assertJsonPath('summary', fn (string $html) => ! str_contains($html, '1,000 USD'));
        $this->assertDatabaseCount('service_package_modules', 0);
    }

    public function test_service_details_show_active_module_cards_and_prices_below_packages(): void
    {
        $service = $this->service();
        $service->packages()->create(['name' => 'Store package', 'name_fa' => 'پکیج فروشگاه', 'is_active' => true]);
        $this->assign($service, 'Monthly support', 'monthly', 100, ['amount_override' => 1250]);
        $this->assign($service, 'Extra pages', 'quantity', 50, ['included_quantity' => 1]);
        $this->assign($service, 'Basic setup', 'fixed', 80, ['included_quantity' => 1]);
        $this->assign($service, 'Free feature', 'free', null);
        $this->assign($service, 'Custom integration', 'quote', null);
        $this->assign($service, 'Inactive assignment', 'free', null, ['is_active' => false]);
        $this->assign($service, 'Inactive module', 'free', null)->module->update(['is_active' => false]);

        $this->get(self::URL)->assertOk()
            ->assertSeeTextInOrder(['Store package', 'Service modules', 'Monthly support', '1,250 USD / month',
                'Extra pages', '50 USD per unit', '1 included', 'Basic setup', 'Included', 'Free feature', 'Free',
                'Custom integration', 'Custom quote'])
            ->assertDontSee('Inactive assignment')->assertDontSee('Inactive module');

        $this->get('/services/example-service')->assertOk()
            ->assertSeeTextInOrder(['پکیج فروشگاه', 'ماژول‌های سرویس', 'ماهانه ۱٬۲۵۰ دلار آمریکا']);

        $service->assignments()->update(['is_active' => false]);
        $this->get(self::URL)->assertOk()->assertDontSee('service-modules-heading');
    }

    public function test_package_pricing_inclusions_dependencies_and_monthly_snapshot(): void
    {
        $service = $this->service();
        $accounts = $this->assign($service, 'Accounts', 'fixed', 100, ['included_quantity' => 1]);
        $pages = $this->assign($service, 'Extra pages', 'quantity', 80, ['amount_override' => 50]);
        $hosting = $this->assign($service, 'Support plan', 'monthly', 70);
        $integration = $this->assign($service, 'Integration', 'starting', 120);
        $review = $this->assign($service, 'Special integration', 'quote', null);
        $free = $this->assign($service, 'Launch checklist', 'free', null);
        $pages->module->dependencies()->attach($accounts->service_module_id);
        $package = $service->packages()->create(['name' => 'Example package', 'name_fa' => 'پکیج آزمایشی', 'base_amount' => 900, 'duration' => '2–4 weeks', 'is_active' => true]);
        $package->items()->create(['service_module_assignment_id' => $pages->id, 'quantity' => 3, 'included_quantity' => 2]);

        $this->get(self::URL)->assertOk()->assertSee('Extra pages')->assertSee('From 900 USD')
            ->assertDontSee('Support plan');
        $this->get(self::URL.'/configure?package='.$package->id)->assertOk()->assertSee('name="modules['.$pages->id.']"', false)
            ->assertSee('name="applied_package_id" value="'.$package->id.'"', false)
            ->assertSee('950 USD')
            ->assertSee('name="quantities['.$pages->id.']"', false);
        $this->get(self::URL.'/configure?package[]=1')->assertOk()->assertSee('That package is no longer available.');

        $url = self::URL.'/configure';
        $chosen = array_fill_keys([$hosting->id, $integration->id, $review->id, $free->id], 1);
        $this->postJson($url, ['intent' => 'package', 'package_id' => $package->id, 'modules' => $chosen])
            ->assertOk()->assertJsonPath('selected.'.$pages->id, 3)->assertJsonPath('selected.'.$hosting->id, 1)
            ->assertJsonPath('package_id', $package->id)->assertJsonPath('summary', fn (string $html) => str_contains($html, 'From 1,070 USD'));

        $chosen[$pages->id] = 1;
        $payload = ['package_id' => $package->id, 'applied_package_id' => $package->id, 'modules' => $chosen, 'quantities' => [$pages->id => 4]];
        $preview = $this->postJson($url, ['intent' => 'estimate'] + $payload)->assertOk();
        $this->assertStringContainsString('From 1,120 USD', $preview->json('summary'));
        $this->assertStringContainsString('70 USD / month', $preview->json('summary'));
        $this->assertStringContainsString('Added for: Extra pages', $preview->json('summary'));
        $this->assertStringContainsString('2 included', $preview->json('summary'));
        $this->post($url, [
            'intent' => 'send', 'fingerprint' => $preview->json('fingerprint'), 'estimated_amount' => 1, 'monthly_amount' => 1, 'currency' => 'GBP',
        ] + $payload + self::INQUIRY)->assertRedirect(url($url.'#inquiry'))->assertSessionHas('service_success');

        $saved = ContactMessage::sole();
        $this->assertSame(1120, $saved->estimated_amount);
        $this->assertSame(70, $saved->monthly_amount);
        $this->assertSame('USD', $saved->currency);
        $this->assertSame('new', $saved->inquiry_status);
        $this->assertSame('en', $saved->locale);
        $this->assertSame('2–4 weeks', $saved->configuration['duration']);
        $this->assertTrue($saved->configuration['requires_review']);
        $this->assertTrue($saved->configuration['starting']);
        $this->assertEquals([0, 100, 70, 120, null, 0], array_column($saved->configuration['items'], 'amount'));

        $package->update(['base_amount' => 2500]);
        $pages->update(['amount_override' => 150]);
        $this->assertSame(1120, $saved->fresh()->estimated_amount);
        $this->assertSame(900, $saved->fresh()->configuration['base']);
    }

    public function test_selection_errors_block_unavailable_cross_service_conflicting_and_cyclic_choices(): void
    {
        $service = $this->service();
        $main = $this->assign($service, 'Page expansion', 'quantity', 20);
        $dependency = $this->assign($service, 'Prerequisite', 'fixed', 10);
        $conflict = $this->assign($service, 'Exclusive choice', 'free', null);
        $foreign = $this->assign($this->service(['slug' => 'another-service']), 'Foreign module', 'fixed', 80);
        $dependency->module->conflicts()->attach($conflict->service_module_id);
        $main->module->dependencies()->attach($dependency->service_module_id);
        $url = self::URL.'/configure';
        $options = ['intent' => 'estimate', 'modules' => [$main->id => 1], 'quantities' => [$main->id => 3]];

        $this->postJson($url, ['package_id' => 999] + $options)->assertUnprocessable()->assertJsonValidationErrors('configuration');
        $this->postJson($url, ['modules' => [$foreign->id => 1]] + $options)->assertUnprocessable()->assertJsonValidationErrors('configuration');
        $this->postJson($url, ['quantities' => [$main->id => 999]] + $options)->assertUnprocessable()->assertJsonValidationErrors('configuration');
        $this->postJson($url, ['quantities' => [$main->id => [3]]] + $options)->assertUnprocessable()->assertJsonValidationErrors('configuration');
        $this->postJson($url, ['modules' => [$main->id => 1, $conflict->id => 1]] + $options)
            ->assertUnprocessable()->assertJsonPath('errors.configuration.0', 'Prerequisite and Exclusive choice cannot be selected together.');

        $dependency->module->dependencies()->attach($main->service_module_id);
        $this->postJson($url, $options)->assertUnprocessable()->assertJsonValidationErrors('configuration');
        $dependency->module->dependencies()->detach();
        $dependency->module->update(['is_active' => false]);
        $this->postJson($url, $options)->assertUnprocessable()->assertJsonValidationErrors('configuration');
        $this->post($url, ['intent' => 'send'] + $options + self::INQUIRY)
            ->assertSessionHasErrorsIn('service', ['configuration']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_no_javascript_preview_and_inquiry_revalidation_spam_and_locale(): void
    {
        $service = $this->service();
        $module = $this->assign($service, 'Supported feature', 'fixed', 30);
        $path = '/services/example-service';
        $url = $path.'/configure';
        $payload = ['modules' => [$module->id => 1]];
        $this->post($url, ['intent' => 'estimate'] + $payload + self::INQUIRY)
            ->assertRedirect(url($url.'#project-configurator'));
        $this->get($url)->assertOk()->assertSee('۱٬۰۳۰ دلار آمریکا')->assertSee('Example visitor');

        $service->update(['base_amount' => 1200]);
        $this->post($url, ['intent' => 'send', 'fingerprint' => str_repeat('0', 64)] + $payload + self::INQUIRY)
            ->assertSessionHasErrorsIn('service', ['configuration']);
        $this->post($url, ['intent' => 'send', 'email' => 'invalid'] + $payload + self::INQUIRY)
            ->assertSessionHasErrorsIn('service', ['email']);
        $this->post($url, ['intent' => 'send', 'website' => 'https://example.test'] + $payload + self::INQUIRY)
            ->assertSessionHas('service_success');
        $this->assertDatabaseCount('contact_messages', 0);

        $this->post($url, ['intent' => 'send'] + $payload + self::INQUIRY)->assertSessionHas('service_success');
        $this->assertDatabaseHas('contact_messages', ['service_id' => $service->id, 'estimated_amount' => 1230, 'locale' => 'fa']);
        $this->post($url, ['intent' => 'send', 'website' => 'https://example.test'] + self::INQUIRY)->assertSessionHas('service_success');
        $this->post($url, ['intent' => 'send'] + self::INQUIRY)->assertSessionHasErrorsIn('service', ['submission']);
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_required_package_items_are_automatic_and_consultation_works_when_configuration_is_invalid(): void
    {
        $service = $this->service();
        $required = $this->assign($service, 'Package prerequisite', 'fixed', 100);
        $package = $service->packages()->create(['name' => 'Example package', 'base_amount' => 1300, 'is_active' => true]);
        $package->items()->create(['service_module_assignment_id' => $required->id, 'quantity' => 1, 'included_quantity' => 1, 'is_required' => true]);
        $url = self::URL.'/configure';

        $this->postJson($url, ['intent' => 'package', 'package_id' => $package->id])->assertOk()
            ->assertJsonMissingPath('selected.'.$required->id)->assertJsonPath('automatic.0', $required->id);
        $this->postJson($url, ['intent' => 'estimate'])->assertOk()
            ->assertJsonPath('summary', fn (string $html) => str_contains($html, '1,000 USD') && ! str_contains($html, 'Package prerequisite'));

        $required->module->update(['is_active' => false]);
        $this->post($url, ['intent' => 'send', 'package_id' => $package->id] + self::INQUIRY)->assertSessionHasErrorsIn('service', ['configuration']);
        $this->post($url, ['intent' => 'consultation', 'package_id' => $package->id] + self::INQUIRY)->assertSessionHas('service_success');
        $message = ContactMessage::sole();
        $this->assertNull($message->estimated_amount);
        $this->assertTrue($message->configuration['requires_review']);
    }

    public function test_admin_manages_service_sections_modules_packages_and_inquiries(): void
    {
        $user = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password']);
        $this->actingAs($user)->get('/admin/service-modules')->assertForbidden();
        $user->forceFill(['is_admin' => true])->save();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->get('/admin/service-modules')->assertOk();
        $this->get('/admin/service-packages')->assertOk();

        Livewire::test(ManageServiceModules::class)->callAction('create', data: [
            'name' => 'Example quantity module', 'name_fa' => 'ماژول آزمایشی', 'slug' => 'example-quantity-module', 'pricing_type' => 'quantity',
            'min_quantity' => 1, 'max_quantity' => 8, 'default_quantity' => 2, 'amount' => 80, 'currency' => 'USD', 'is_active' => true,
        ])->assertHasNoErrors();
        $module = ServiceModule::sole();

        Livewire::test(ManageServices::class)->callAction('create', data: [
            'name' => self::NAME, 'name_fa' => 'خدمت آزمایشی', 'description' => 'Example service description', 'description_fa' => 'توضیح آزمایشی',
            'slug' => 'example-service', 'is_published' => true, 'online_pricing' => true, 'base_amount' => 1000, 'currency' => 'USD',
            'detail_sections' => ['included' => [['title' => 'Example included item', 'title_fa' => 'امکان آزمایشی']]],
            'assignments' => [['service_module_id' => $module->id, 'amount_override' => 50, 'included_quantity' => 1, 'is_active' => true]],
        ])->assertHasNoErrors();
        $service = Service::sole();
        $assignment = $service->assignments()->sole();
        $this->assertSame('Example included item', $service->section('included')[0]['title']);

        Livewire::test(ManageServicePackages::class)->callAction('create', data: [
            'service_id' => $service->id, 'name' => 'Example package', 'is_active' => true,
            'catalog_key' => 'admin-example', 'inherit_service_price' => false,
            'feature_groups' => [[
                'title' => 'Orders', 'title_fa' => 'سفارش‌ها',
                'items' => [['label' => 'Track orders', 'label_fa' => 'پیگیری سفارش']],
            ]],
            'items' => [['service_module_assignment_id' => $assignment->id, 'quantity' => 3, 'included_quantity' => 2]],
        ])->assertHasNoErrors();
        $package = $service->packages()->sole();
        $this->assertSame(2, $package->items()->sole()->included_quantity);
        $this->assertSame('admin-example', $package->catalog_key);
        $this->assertFalse($package->inherit_service_price);
        $this->assertSame('پیگیری سفارش', $package->feature_groups[0]['items'][0]['label_fa']);
        $related = $this->assign($service, 'Dependent module', 'free', null);
        $related->module->dependencies()->attach($module->id);
        Livewire::test(ManageServiceModules::class)->callTableAction('edit', $module, ['dependencies' => [$related->service_module_id]])
            ->assertHasErrors();

        $this->post(self::URL.'/configure', ['intent' => 'send'] + self::INQUIRY)->assertSessionHas('service_success');
        $message = ContactMessage::sole();
        $infolist = Livewire::test(ManageContactMessages::class)->mountTableAction('view', $message)->instance()->getSchema('mountedActionSchema0');
        $this->assertNotNull($infolist);
        $this->assertStringContainsString('Example quantity module', $infolist->toHtml());
        Livewire::test(ManageContactMessages::class)->callTableAction('updateInquiryStatus', $message, ['inquiry_status' => 'reviewing'])->assertHasNoErrors();
        $this->assertSame('reviewing', $message->fresh()->inquiry_status);
    }

    public function test_admin_can_create_a_package_with_an_empty_feature_group(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $service = $this->service();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $form = Livewire::test(ManageServicePackages::class)
            ->mountAction('create')
            ->setActionData(['service_id' => $service->id, 'name' => 'Example package'])
            ->callAction(TestAction::make('add')->schemaComponent('feature_groups'));

        $groupsPath = 'mountedActions.0.data.feature_groups';
        $groupKey = array_key_first($form->get($groupsPath));
        $form->assertSet($groupsPath.'.'.$groupKey.'.items', [])
            ->set($groupsPath.'.'.$groupKey.'.title', 'Orders')
            ->set($groupsPath.'.'.$groupKey.'.title_fa', 'سفارش‌ها')
            ->callMountedAction()
            ->assertHasNoErrors();

        $this->assertSame([
            ['title' => 'Orders', 'title_fa' => 'سفارش‌ها', 'items' => []],
        ], $service->packages()->sole()->feature_groups);
    }

    private function service(array $attributes = []): Service
    {
        return Service::create($attributes + [
            'name' => self::NAME, 'description' => '<b>Example service description</b>', 'slug' => 'example-service',
            'name_fa' => 'خدمت آزمایشی', 'description_fa' => 'توضیح آزمایشی', 'base_amount' => 1000, 'online_pricing' => true,
            'duration' => '2 weeks', 'duration_fa' => 'دو هفته', 'currency' => 'USD', 'is_published' => true,
        ]);
    }

    private function assign(Service $service, string $name, string $type, ?int $price, array $attributes = []): ServiceModuleAssignment
    {
        $module = ServiceModule::create([
            'name' => $name, 'name_fa' => 'امکان آزمایشی', 'slug' => str()->slug($name), 'pricing_type' => $type,
            'amount' => $price, 'currency' => 'USD', 'max_quantity' => $type === 'quantity' ? 8 : 1, 'is_active' => true,
        ]);

        return $service->assignments()->create($attributes + ['service_module_id' => $module->id, 'is_active' => true]);
    }
}
