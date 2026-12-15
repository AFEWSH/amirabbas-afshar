<?php

namespace App\Http\Controllers;

use App\Actions\SubmitContactMessage;
use App\Support\PublicUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContactController
{
    public function store(Request $request, SubmitContactMessage $submit): RedirectResponse
    {
        $contact = PublicUrl::route('home').'#contact';

        try {
            $submit($request->only(['name', 'email', 'subject', 'message', 'website']), $request->ip());
        } catch (ValidationException $exception) {
            if ($message = $exception->errors()['submission'][0] ?? null) {
                return redirect()->to($contact)->with('contact_error', $message);
            }

            throw $exception;
        }

        return redirect()->to($contact)->with('contact_success', __('Your message has been received.'));
    }
}
