<?php

namespace Tests\Feature;

use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Models\Faq;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_filter_publication_and_translations_and_escape_content(): void
    {
        Faq::create(['question' => 'Public question', 'answer' => '<script>alert(1)</script>', 'question_fa' => 'سوال عمومی', 'answer_fa' => 'پاسخ عمومی', 'is_published' => true]);
        Faq::create(['question' => 'Draft secret', 'answer' => 'Private answer']);
        Faq::create(['question' => 'English only', 'answer' => 'English answer', 'is_published' => true]);
        foreach (['/', '/faqs'] as $url) {
            $this->get($url)->assertOk()->assertSee('سوال عمومی')->assertSee('پاسخ عمومی')->assertDontSee('Draft secret')->assertDontSee('English only');
        }
        foreach (['/en', '/en/faqs'] as $url) {
            $this->get($url)->assertOk()->assertSee('Public question')->assertSee('English only')->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('Draft secret');
        }
        $this->get('/faqs')->assertSee('data-faq-search', false)->assertSee('type="search"', false)->assertSee(route('en.faqs.index'));
        $this->get('/sitemap.xml')->assertOk()->assertSee('/faqs');
    }

    public function test_home_is_limited_but_index_contains_all_questions_in_order(): void
    {
        foreach (range(1, 7) as $i) {
            Faq::create(['question' => "Question $i", 'answer' => "Answer $i", 'sort_order' => $i, 'is_published' => true]);
        }
        $this->get('/en')->assertOk()->assertSeeInOrder(['Question 1', 'Question 5'])->assertDontSee('Question 6');
        $this->get('/en/faqs')->assertOk()->assertSeeInOrder(['Question 1', 'Question 6', 'Question 7']);
    }

    public function test_admin_access_and_create_edit_delete_and_validation(): void
    {
        $this->get('/admin/faqs')->assertRedirect('/admin/login');
        $user = User::create(['name' => 'User', 'email' => 'faq@example.test', 'password' => 'password']);
        $this->actingAs($user)->get('/admin/faqs')->assertForbidden();
        $user->forceFill(['is_admin' => true])->save();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($user)->get('/admin/faqs')->assertOk();
        Livewire::test(ManageFaqs::class)->callAction('create', data: ['question' => '', 'answer' => '', 'sort_order' => -1])->assertHasErrors();
        Livewire::test(ManageFaqs::class)->callAction('create', data: ['question' => 'New question', 'answer' => 'New answer', 'sort_order' => 1, 'is_published' => true])->assertHasNoErrors();
        $faq = Faq::firstOrFail();
        Livewire::test(ManageFaqs::class)->callTableAction('edit', $faq, ['question' => 'Updated question', 'answer' => 'Updated answer', 'question_fa' => 'سوال', 'answer_fa' => 'پاسخ', 'sort_order' => 2, 'is_published' => false])->assertHasNoErrors();
        $this->assertDatabaseHas('faqs', ['question' => 'Updated question', 'is_published' => false]);
        Livewire::test(ManageFaqs::class)->callTableAction('delete', $faq)->assertHasNoErrors();
        $this->assertDatabaseCount('faqs', 0);
    }
}
