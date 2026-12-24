<?php

namespace App\Http\Controllers;

use App\Actions\SubmitContactMessage;
use App\Models\Service;
use App\Models\ServiceModule;
use App\Support\PublicUrl;
use App\Support\ServiceEstimate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController
{
    public function __invoke(): View
    {
        return view('services.index', ['services' => Service::publiclyAvailable()->get()]);
    }

    public function show(string $slug): View
    {
        $service = $this->find($slug);
        request()->attributes->set('service.hasPersian', $service->hasPersianContent());

        $projects = $service->projects()->published()->availableInPublicLocale('title')->availableInPublicLocale('summary')
            ->with(['category', 'technologies', 'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')->orderByDesc('published_at')->orderBy('id')->get();

        return view('services.show', ['service' => $service, 'calculator' => new ServiceEstimate($service), 'projects' => $projects]);
    }

    public function configuration(Request $request, string $slug): View
    {
        $service = $this->find($slug);
        $request->attributes->set('service.hasPersian', $service->hasPersianContent());
        $calculator = new ServiceEstimate($service);
        $draft = session('service_draft.slug') === $slug ? session('service_draft') : null;
        $choosingPackage = $request->has('package');
        $packageId = $choosingPackage
            ? (filter_var($request->query('package'), FILTER_VALIDATE_INT) ?: 0)
            : ($draft['package_id'] ?? null);
        $selection = $choosingPackage ? null : ($draft['selected'] ?? null);
        $estimate = null;
        $configurationError = null;
        try {
            $estimate = $calculator->calculate($packageId, $selection, $choosingPackage);
            $selection = $estimate['selected'];
        } catch (ValidationException $exception) {
            $configurationError = $exception->errors()['configuration'][0];
        }

        return view('services.configure', compact('service', 'calculator', 'estimate', 'selection', 'packageId', 'configurationError'));
    }

    public function configure(Request $request, string $slug, SubmitContactMessage $submit): JsonResponse|RedirectResponse
    {
        $url = PublicUrl::route('services.configuration', $slug);
        $draft = ['slug' => $slug, 'package_id' => null, 'selected' => []];

        try {
            $input = $request->validate([
                'intent' => ['required', Rule::in(['estimate', 'package', 'reset', 'send', 'consultation'])],
                'package_id' => ['nullable', 'integer', 'min:1'],
                'modules' => ['sometimes', 'array', 'max:100'],
                'modules.*' => ['required', 'in:1'],
                'quantities' => ['sometimes', 'array', 'max:100'],
                'applied_package_id' => ['nullable', 'integer', 'min:1'],
                'fingerprint' => ['nullable', 'string', 'size:64'],
            ]);
            $packageId = $draft['package_id'] = isset($input['package_id']) ? (int) $input['package_id'] : null;
            $appliedPackageId = isset($input['applied_package_id']) ? (int) $input['applied_package_id'] : null;
            $applyDefaults = $input['intent'] === 'package' || (! $request->expectsJson() && $packageId !== $appliedPackageId);
            $selected = $draft['selected'] = in_array($input['intent'], ['reset', 'consultation'], true) ? [] : $this->selection($input);
            if (in_array($input['intent'], ['send', 'consultation'], true)) {
                DB::transaction(function () use ($request, $slug, $submit, $selected, $packageId, $applyDefaults, $input, &$draft): void {
                    $service = $this->find($slug);
                    $submit->guard($request->ip());
                    if (filled($request->input('website'))) {
                        return;
                    }

                    $calculator = new ServiceEstimate($service);
                    $estimate = $input['intent'] === 'consultation'
                        ? $calculator->consultation()
                        : $calculator->calculate($packageId, $selected, $applyDefaults);
                    $draft['selected'] = $estimate['selected'];
                    if ($input['intent'] === 'send' && isset($input['fingerprint']) && $input['fingerprint'] !== ServiceEstimate::fingerprint($estimate)) {
                        throw ValidationException::withMessages(['configuration' => __('services.changed')]);
                    }

                    $submit->store($request->only(['name', 'email', 'message', 'phone', 'business']) + [
                        'subject' => $service->publicText('name'),
                    ], [
                        'service_id' => $service->id, 'inquiry_status' => 'new', 'locale' => app()->getLocale(),
                        'currency' => $estimate['currency'], 'estimated_amount' => $estimate['one_time'],
                        'monthly_amount' => $estimate['monthly'], 'configuration' => $estimate,
                    ]);
                });

                return redirect()->to($url.'#inquiry')->with('service_success', __('services.success'));
            }

            $calculator = new ServiceEstimate($this->find($slug));
            $estimate = $input['intent'] === 'reset'
                ? $calculator->calculate()
                : $calculator->calculate($packageId, $selected, $applyDefaults);

            if ($request->expectsJson()) {
                return response()->json([
                    'summary' => view('services.summary', ['estimate' => $estimate])->render(),
                    'fingerprint' => ServiceEstimate::fingerprint($estimate),
                    'package_id' => $estimate['package_id'],
                    'selected' => (object) $estimate['selected'],
                    'automatic' => collect($estimate['items'])->filter(fn (array $item) => $item['required'] || $item['dependencies'])->pluck('id'),
                ]);
            }

            $draft['package_id'] = $estimate['package_id'];
            $draft['selected'] = $estimate['selected'];

            return redirect()->to($url.'#project-configurator')->with('service_draft', $draft)->withInput($request->only(['name', 'email', 'message', 'phone', 'business']));
        } catch (ValidationException $exception) {
            if ($request->expectsJson()) {
                throw $exception;
            }

            $errors = $exception->errors();
            $configurationErrors = array_diff_key($errors, array_flip(['name', 'email', 'phone', 'business', 'message', 'subject', 'submission']));
            if ($configurationErrors !== []) {
                $errors['configuration'] = reset($configurationErrors);
            }

            return redirect()->to($url.($configurationErrors === [] ? '#inquiry' : '#project-configurator'))
                ->withErrors($errors, 'service')->with('service_draft', $draft)
                ->withInput($request->only(['name', 'email', 'message', 'phone', 'business']));
        }
    }

    public function image(string $slug): StreamedResponse
    {
        $service = $this->find($slug);
        $disk = Storage::disk('site_assets');
        abort_unless($service->image_path && $disk->exists($service->image_path)
            && in_array($disk->mimeType($service->image_path), ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return $disk->response($service->image_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function find(string $slug): Service
    {
        return Service::publiclyAvailable()->matchingPublicSlug($slug)->firstOrFail();
    }

    private function selection(array $input): array
    {
        $selection = [];
        foreach (array_keys($input['modules'] ?? []) as $id) {
            if (! is_int($id) || $id < 1) {
                throw ValidationException::withMessages(['configuration' => __('services.invalid_module')]);
            }
            $quantity = filter_var($input['quantities'][$id] ?? 1, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => ServiceModule::MAX_QUANTITY],
            ]);
            if ($quantity === false) {
                throw ValidationException::withMessages(['configuration' => __('services.invalid_selection_quantity')]);
            }
            $selection[$id] = $quantity;
        }

        return $selection;
    }
}
