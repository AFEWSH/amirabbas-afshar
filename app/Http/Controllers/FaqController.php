<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Contracts\View\View;

class FaqController
{
    public function __invoke(): View
    {
        return view('faqs.index', ['faqs' => Faq::publiclyAvailable()->get()]);
    }
}
