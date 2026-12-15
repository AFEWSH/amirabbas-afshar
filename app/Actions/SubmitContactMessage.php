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
        if (RateLimiter::increment('contact:'.($ip ?: 'unknown')) > 5) {
            throw ValidationException::withMessages([
                'submission' => __('Please wait before sending another message.'),
            ]);
        }

        if (filled($input['website'] ?? null)) {
            return;
        }

        // Livewire sends field values inside its snapshot, outside TrimStrings.
        foreach (['name', 'email', 'subject', 'message'] as $field) {
            if (is_string($input[$field] ?? null)) {
                $input[$field] = Str::trim($input[$field]);
            }
        }

        ContactMessage::create(Validator::make($input, [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ])->validate());
    }
}
