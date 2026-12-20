<?php

namespace App\Actions;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubmitContactMessage
{
    public function __invoke(array $input, ?string $ip): void
    {
        $this->guard($ip);

        if (filled($input['website'] ?? null)) {
            return;
        }

        $this->store($input);
    }

    public function guard(?string $ip): void
    {
        if (RateLimiter::increment('contact:'.($ip ?: 'unknown')) > 5) {
            throw ValidationException::withMessages([
                'submission' => __('Please wait before sending another message.'),
            ]);
        }
    }

    public function store(array $input, array $inquiry = []): ContactMessage
    {
        // Livewire sends field values inside its snapshot, outside TrimStrings.
        foreach (['name', 'email', 'subject', 'message'] as $field) {
            if (is_string($input[$field] ?? null)) {
                $input[$field] = Str::trim($input[$field]);
            }
        }

        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];

        if ($inquiry !== []) {
            // The subject is the published service name, set by the controller.
            $rules['subject'] = ['required', 'string', 'max:255'];
            $rules['phone'] = ['nullable', 'string', 'max:40', 'regex:/^(?=.*\p{Nd})[+\p{Nd}\s().-]+$/u'];
            $rules['business'] = ['nullable', 'string', 'max:160'];
        }

        return ContactMessage::create(Validator::make($input, $rules, ['phone.regex' => __('services.validation.phone')], $inquiry === [] ? [] : [
            'name' => __('services.name'), 'email' => __('services.email'), 'phone' => __('services.phone'),
            'business' => __('services.business'), 'message' => __('services.message'),
        ])->validate() + $inquiry);
    }
}
