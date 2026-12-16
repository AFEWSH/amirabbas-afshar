<?php

namespace Tests\Feature;

use App\Filament\Pages\EditProfile;
use App\Filament\Resources\SkillCategories\Pages\ManageSkillCategories;
use App\Filament\Resources\Skills\Pages\ManageSkills;
use App\Filament\Resources\SocialLinks\Pages\ManageSocialLinks;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileAndSkillsTest extends TestCase
{
    use RefreshDatabase;

    public function test_social_icons_appear_in_contact_and_in_all_public_footers(): void
    {
        $telegram = SocialLink::create(['label' => 'Telegram', 'label_fa' => 'تلگرام', 'url' => 'https://t.me/portfolio_test', 'icon_key' => 'telegram', 'is_visible' => true, 'show_above_footer' => true]);
        SocialLink::create(['label' => 'Hidden', 'label_fa' => 'پنهان', 'url' => 'https://example.test/hidden-network', 'is_visible' => false, 'show_above_footer' => true]);

        $socialIcons = static function (string $html, string $scope): int {
            $document = new DOMDocument;
            @$document->loadHTML($html);

            return (int) (new DOMXPath($document))->evaluate(
                'count('.$scope.'//a[@href="https://t.me/portfolio_test"][.//*[local-name()="svg"]])',
            );
        };

        $home = $this->get('/')->assertOk()->assertSee('aria-label="تلگرام"', false)
            ->assertDontSee('https://example.test/hidden-network');
        $this->assertSame(1, $socialIcons($home->getContent(), '//*[@id="contact"]'));
        $this->assertSame(1, $socialIcons($home->getContent(), '//footer'));
        $telegram->update(['show_above_footer' => false]);
        $homeWithoutCard = $this->get('/')->assertOk()->getContent();
        $this->assertSame(0, $socialIcons($homeWithoutCard, '//*[@id="contact"]'));
        $this->assertSame(1, $socialIcons($homeWithoutCard, '//footer'));
        foreach (['/projects', '/blog', '/en/projects', '/en/blog'] as $route) {
            $response = $this->get($route)->assertOk()->assertDontSee('https://example.test/hidden-network');
            $this->assertSame(1, $socialIcons($response->getContent(), '//footer'));
        }
    }

    public function test_bale_and_eitaa_use_their_network_icons_and_contact_card_colors(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::create(['name' => 'Admin', 'email' => 'social-admin@example.test', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        foreach (['bale' => 'https://ble.ir/sample', 'eitaa' => 'https://eitaa.com/sample'] as $network => $url) {
            Livewire::test(ManageSocialLinks::class)
                ->callAction('create', data: [
                    'label' => ucfirst($network),
                    'url' => $url,
                    'icon_key' => $network,
                    'is_visible' => true,
                    'show_above_footer' => true,
                    'sort_order' => 0,
                ])
                ->assertHasNoErrors();
            $this->assertDatabaseHas('social_links', ['url' => $url, 'icon_key' => $network]);
        }

        SocialLink::where('icon_key', 'eitaa')->update(['icon_key' => null]);

        $response = $this->get('/en')->assertOk();
        $document = new DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new DOMXPath($document);

        foreach ([
            'https://ble.ir/sample' => ['from-[#008f74]', 'M11.425 23.987'],
            'https://eitaa.com/sample' => ['from-[#c45c0c]', 'M5.968 23.942'],
        ] as $url => [$color, $pathStart]) {
            $card = '//*[@id="contact"]//a[@href="'.$url.'"]';
            $this->assertStringContainsString($color, $xpath->evaluate('string('.$card.'/@class)'));
            $this->assertStringStartsWith($pathStart, $xpath->evaluate('string('.$card.'/span/*[local-name()="svg"]/*[local-name()="path"]/@d)'));
        }
    }

    public function test_admin_can_upload_and_replace_social_carousel_images_and_icons(): void
    {
        Storage::fake('social_link_images');
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::create(['name' => 'Admin', 'email' => 'portfolio-admin@example.test', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        $fields = ['label' => 'Instagram', 'url' => 'https://instagram.com/portfolio', 'is_visible' => true, 'sort_order' => 1];
        foreach ([
            UploadedFile::fake()->create('preview.svg', 1, 'image/svg+xml'),
            UploadedFile::fake()->image('small.jpg', 100, 100),
        ] as $invalidUpload) {
            Livewire::test(ManageSocialLinks::class)
                ->callAction('create', data: $fields + ['preview_image_path' => [$invalidUpload]])
                ->assertHasErrors();
        }

        Livewire::test(ManageSocialLinks::class)
            ->callAction('create', data: $fields + ['carousel_icon_path' => [UploadedFile::fake()->create('icon.svg', 1, 'image/svg+xml')]])
            ->assertHasErrors();

        Livewire::test(ManageSocialLinks::class)
            ->callAction('create', data: $fields + [
                'preview_image_path' => [UploadedFile::fake()->image('preview.jpg', 480, 720)],
                'carousel_icon_path' => [UploadedFile::fake()->image('icon.png', 96, 96)],
            ])
            ->assertHasNoErrors();

        $link = SocialLink::firstOrFail();
        $original = $link->preview_image_path;
        $originalIcon = $link->carousel_icon_path;
        Storage::disk('social_link_images')->assertExists([$original, $originalIcon]);

        Livewire::test(ManageSocialLinks::class)
            ->callTableAction('edit', $link, data: $fields + [
                'preview_image_path' => [UploadedFile::fake()->image('replacement.png', 640, 480)],
                'carousel_icon_path' => [UploadedFile::fake()->image('replacement-icon.png', 128, 128)],
            ])
            ->assertHasNoErrors();

        $this->assertNotSame($original, $link->refresh()->preview_image_path);
        $this->assertNotSame($originalIcon, $link->carousel_icon_path);
        Storage::disk('social_link_images')->assertExists([$link->preview_image_path, $link->carousel_icon_path]);
    }

    public function test_carousel_images_are_only_served_for_visible_links_with_valid_files(): void
    {
        Storage::fake('social_link_images');
        $image = UploadedFile::fake()->image('preview.png', 480, 720)->store('', 'social_link_images');
        $icon = UploadedFile::fake()->image('icon.png', 96, 96)->store('icons', 'social_link_images');
        $link = SocialLink::create(['label' => 'Instagram', 'label_fa' => 'اینستاگرام', 'url' => 'https://instagram.com/portfolio',
            'is_visible' => true, 'preview_image_path' => $image, 'carousel_icon_path' => $icon]);
        SocialLink::create(['label' => 'No upload', 'url' => 'https://example.test/no-upload', 'is_visible' => true, 'preview_image_path' => 'missing.png']);
        $url = route('social-link-images.show', $link, absolute: false);
        $iconUrl = route('social-link-icons.show', $link, absolute: false);

        $this->get('/')->assertOk()->assertSee($url)->assertSee($iconUrl);
        $home = $this->get('/en')->assertOk()->assertSee($url)->assertSee($iconUrl)->assertDontSee('data-social-next');
        $document = new DOMDocument;
        @$document->loadHTML($home->getContent());
        $xpath = new DOMXPath($document);
        $this->assertSame(1.0, $xpath->evaluate('count(//*[@data-social-card])'));
        $this->assertSame(1.0, $xpath->evaluate('count(//*[@data-social-card]//img)'));
        $this->assertSame('', $xpath->evaluate('normalize-space(//*[@data-social-card])'));
        $this->assertSame('https://instagram.com/portfolio', $xpath->evaluate('string(//*[@data-social-follow]/@href)'));
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get($iconUrl)->assertOk()->assertHeader('Content-Type', 'image/png')->assertHeader('X-Content-Type-Options', 'nosniff');

        $link->update(['is_visible' => false]);
        $this->get('/en')->assertOk()->assertDontSee($url)->assertDontSee($iconUrl);
        $this->get($url)->assertNotFound();
        $this->get($iconUrl)->assertNotFound();

        Storage::disk('social_link_images')->put('not-an-image.jpg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
        $link->update(['is_visible' => true, 'preview_image_path' => 'not-an-image.jpg', 'carousel_icon_path' => 'not-an-image.jpg']);
        $this->get($url)->assertNotFound();
        $this->get($iconUrl)->assertNotFound();

        $link->update(['preview_image_path' => null]);
        $this->get('/en')->assertOk()->assertDontSee($url)->assertSee('Instagram');
        $this->get($url)->assertNotFound();
    }

    public function test_home_shows_configured_visible_records_only_in_order(): void
    {
        Profile::create(['id' => 1, 'full_name' => 'Configured Name', 'title' => 'Configured Title', 'introduction' => 'Configured introduction', 'background' => 'Configured background', 'contact_email' => 'owner@example.test']);
        SocialLink::create(['label' => 'Visible Link', 'url' => 'https://example.test/profile', 'sort_order' => 2, 'is_visible' => true]);
        SocialLink::create(['label' => 'Hidden Link', 'url' => 'https://example.test/hidden', 'is_visible' => false]);
        $visible = SkillCategory::create(['name' => 'Visible Category', 'slug' => 'visible', 'is_visible' => true]);
        $hidden = SkillCategory::create(['name' => 'Hidden Category', 'slug' => 'hidden', 'is_visible' => false]);
        Skill::create(['skill_category_id' => $visible->id, 'name' => 'Visible Skill', 'proficiency' => 'advanced', 'is_visible' => true]);
        Skill::create(['skill_category_id' => $visible->id, 'name' => 'Hidden Skill', 'proficiency' => 'familiar', 'is_visible' => false]);
        Skill::create(['skill_category_id' => $hidden->id, 'name' => 'Private Skill', 'proficiency' => 'intermediate', 'is_visible' => true]);

        $this->get('/en')->assertOk()
            ->assertSee('Configured Name')
            ->assertSee('Configured introduction')
            ->assertSee('Configured background')
            ->assertSee('Visible Link')
            ->assertSee('Visible Category')
            ->assertSee('Visible Skill')
            ->assertSee('Advanced')
            ->assertDontSee('Hidden Link')
            ->assertDontSee('Hidden Skill')
            ->assertDontSee('Private Skill')
            ->assertDontSee('Hidden Category');
    }

    public function test_hero_shows_the_first_four_public_skills_with_configured_percentages(): void
    {
        $later = SkillCategory::create(['name' => 'Later Category', 'slug' => 'later', 'sort_order' => 2, 'is_visible' => true]);
        $first = SkillCategory::create(['name' => 'First Category', 'slug' => 'first', 'sort_order' => 1, 'is_visible' => true]);

        foreach ([
            [$later, 'Fourth Skill', 0, 100, true],
            [$later, 'Fifth Skill', 1, 53, true],
            [$first, 'Third Skill', 3, null, true],
            [$first, 'Second Skill', 2, 0, true],
            [$first, 'First Skill', 1, 87, true],
            [$first, 'Hidden Skill', 0, 99, false],
        ] as [$category, $name, $order, $percentage, $visible]) {
            $category->skills()->create([
                'name' => $name,
                'proficiency' => 'advanced',
                'sort_order' => $order,
                'percentage' => $percentage,
                'is_visible' => $visible,
            ]);
        }

        $response = $this->get('/en')->assertOk()->assertSee('Fifth Skill')->assertDontSee('Hidden Skill');
        $document = new DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new DOMXPath($document);
        $cards = $xpath->query('//main/section/ul[@aria-label="Skills"]/li');

        $this->assertSame(4, $cards->length);
        $this->assertSame(['First Skill', 'Second Skill', 'Third Skill', 'Fourth Skill'], array_map(
            fn ($card) => $xpath->evaluate('string(.//strong)', $card),
            iterator_to_array($cards),
        ));
        $this->assertSame(['87%', '0%', '', '100%'], array_map(
            fn ($card) => $xpath->evaluate('string(.//span[@dir="ltr"])', $card),
            iterator_to_array($cards),
        ));
    }

    public function test_empty_home_has_graceful_profile_and_skill_states(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('اطلاعات پروفایل هنوز ثبت نشده است.')
            ->assertSee('هنوز مهارتی برای نمایش ثبت نشده است.');
    }

    public function test_configured_identity_is_shared_across_public_page_shells(): void
    {
        Profile::create(['full_name' => 'Configured Name', 'title' => 'Configured Title']);

        $this->get('/en/projects')->assertOk()->assertSee('Configured Name')->assertSee('Configured Title');
        $this->get('/en/blog')->assertOk()->assertSee('Configured Name')->assertSee('Configured Title');
    }

    public function test_only_admin_can_access_profile_and_collection_pages(): void
    {
        foreach (['/admin/edit-profile', '/admin/social-links', '/admin/skill-categories', '/admin/skills'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }

        $regular = User::create(['name' => 'Regular', 'email' => 'regular@example.test', 'password' => 'password']);
        foreach (['/admin/edit-profile', '/admin/social-links', '/admin/skill-categories', '/admin/skills'] as $url) {
            $this->actingAs($regular)->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_change_and_hide_the_localized_home_work_status(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-work-status', false)->assertDontSee('data-contact-work-status', false);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        Livewire::test(EditProfile::class)
            ->set('data.work_status', 'available')
            ->call('save')->assertHasNoErrors();

        $this->get('/')->assertSeeInOrder(['data-contact-work-status', 'text-emerald-300', 'آماده همکاری'], false);
        $this->get('/en')->assertSee('Open to work');

        Livewire::test(EditProfile::class)
            ->set('data.work_status', 'employed')
            ->call('save')->assertHasNoErrors();

        $this->get('/en')->assertSeeInOrder(['data-contact-work-status', 'text-sky-300', 'Currently employed'], false)->assertDontSee('Open to work');

        Livewire::test(EditProfile::class)
            ->set('data.work_status', 'invalid')
            ->call('save')->assertHasErrors(['data.work_status' => 'in']);
        $this->assertDatabaseHas('profiles', ['id' => 1, 'work_status' => 'employed']);

        Livewire::test(EditProfile::class)
            ->set('data.work_status', null)
            ->call('save')->assertHasNoErrors();

        $this->assertDatabaseHas('profiles', ['id' => 1, 'work_status' => null]);
        $this->get('/en')->assertDontSee('data-work-status', false)->assertDontSee('data-contact-work-status', false);
    }

    public function test_admin_can_save_singleton_profile_and_manage_collections(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        Livewire::test(EditProfile::class)
            ->set('data.full_name', 'Owner Name')
            ->set('data.contact_email', 'owner@example.test')
            ->call('save')->assertHasNoErrors();
        Livewire::test(EditProfile::class)
            ->set('data.title', 'Owner Title')
            ->call('save')->assertHasNoErrors();
        $this->assertSame(1, Profile::count());
        $this->assertSame('Owner Title', Profile::find(1)->title);

        Livewire::test(ManageSkillCategories::class)
            ->callAction('create', data: ['name' => 'Backend', 'slug' => 'backend', 'sort_order' => 1, 'is_visible' => true])
            ->assertHasNoErrors();
        $category = SkillCategory::firstOrFail();
        Livewire::test(ManageSkills::class)
            ->callAction('create', data: ['skill_category_id' => $category->id, 'name' => 'PHP', 'proficiency' => 'advanced', 'percentage' => 87, 'sort_order' => 1, 'is_visible' => true])
            ->assertHasNoErrors();
        Livewire::test(ManageSocialLinks::class)
            ->callAction('create', data: ['label' => 'GitHub', 'url' => 'https://github.com/example', 'icon_key' => 'github', 'sort_order' => 1, 'is_visible' => true, 'show_above_footer' => true])
            ->assertHasNoErrors();

        $this->assertDatabaseHas('skills', ['name' => 'PHP', 'skill_category_id' => $category->id, 'percentage' => 87]);
        $this->assertDatabaseHas('social_links', ['label' => 'GitHub', 'icon_key' => 'github', 'show_above_footer' => true]);
    }

    public function test_admin_can_edit_and_delete_records_and_invalid_values_are_rejected(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::create(['name' => 'Admin', 'email' => 'admin2@example.test', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        $category = SkillCategory::create(['name' => 'Backend', 'slug' => 'backend', 'is_visible' => true]);
        $skill = Skill::create(['skill_category_id' => $category->id, 'name' => 'PHP', 'proficiency' => 'familiar', 'is_visible' => true]);
        $link = SocialLink::create(['label' => 'Website', 'url' => 'https://example.test', 'is_visible' => true]);

        foreach ([-1, 101, 80.5] as $percentage) {
            Livewire::test(ManageSkills::class)
                ->callTableAction('edit', $skill, ['percentage' => $percentage])
                ->assertHasErrors();
        }

        Livewire::test(ManageSkills::class)
            ->callTableAction('edit', $skill, ['skill_category_id' => $category->id, 'name' => 'Laravel', 'proficiency' => 'intermediate', 'sort_order' => 0, 'is_visible' => true])
            ->assertHasNoErrors();
        $this->assertDatabaseHas('skills', ['id' => $skill->id, 'name' => 'Laravel', 'proficiency' => 'intermediate']);

        Livewire::test(ManageSocialLinks::class)
            ->callTableAction('edit', $link, ['label' => 'Unsafe', 'url' => 'javascript:alert(1)', 'sort_order' => 0, 'is_visible' => true])
            ->assertHasErrors();
        $this->assertDatabaseHas('social_links', ['id' => $link->id, 'url' => 'https://example.test']);

        Livewire::test(ManageSkills::class)->callTableAction('delete', $skill);
        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
        Livewire::test(ManageSkillCategories::class)->callTableAction('delete', $category);
        $this->assertDatabaseMissing('skill_categories', ['id' => $category->id]);
        Livewire::test(ManageSocialLinks::class)->callTableAction('delete', $link);
        $this->assertDatabaseMissing('social_links', ['id' => $link->id]);
    }
}
