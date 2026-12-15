<?php

namespace App\Livewire;

use App\Actions\SubmitContactMessage;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ContactForm extends Component
{
    #[Locked]
    public string $locale;

    public $name = '';

    public $email = '';

    public $subject = '';

    public $message = '';

    public $website = '';

    public function mount(): void
    {
        $this->locale = app()->getLocale();

        foreach (['name', 'email', 'subject', 'message'] as $field) {
            $value = old($field);
            if (is_string($value)) {
                $this->{$field} = $value;
            }
        }
    }

    public function hydrate(): void
    {
        app()->setLocale($this->locale);
    }

    public function send(SubmitContactMessage $submit): void
    {
        $this->resetValidation();
        $fields = ['name', 'email', 'subject', 'message', 'website'];

        $submit($this->only($fields), request()->ip());

        $this->reset($fields);
        $this->dispatch('contact-sent');
        $this->dispatch('site-notify', type: 'success', message: __('Your message has been received.'));
    }

    public function render(): View
    {
        return view('livewire.contact-form');
    }
}
