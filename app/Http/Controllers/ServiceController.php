<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServiceController
{
    public function __invoke(): View
    {
        return view('services.index', ['services' => Service::publiclyAvailable()->get()]);
    }
}
