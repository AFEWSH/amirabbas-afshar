<?php

namespace App\Support;

use App\Models\Service;
use App\Models\ServiceModuleAssignment;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ServiceEstimate
{
    /** @var Collection<int, ServiceModuleAssignment> */
    public readonly Collection $modules;

    public readonly Collection $packages;

    public function __construct(private readonly Service $service)
    {
        $service->load([
            'assignments' => fn ($query) => $query->where('is_active', true)
                ->with(['module.category', 'module.dependencies:id', 'module.conflicts:id']),
            'packages' => fn ($query) => $query->where('is_active', true)->availableInPublicLocale('name')->with('items'),
        ]);

        $this->modules = $service->assignments->filter(
            fn (ServiceModuleAssignment $item) => $item->module->is_active && $item->module->publicText('name') !== null
        )->keyBy('id');
        $this->packages = $service->packages->keyBy('id');
    }

    public function online(): bool
    {
        return $this->service->online_pricing && filled($this->service->currency);
    }

    public function unitAmount(ServiceModuleAssignment $assignment): ?int
    {
        if (! $this->online()) {
            return null;
        }

        return $assignment->amount_override
            ?? ($assignment->module->currency === $this->service->currency ? $assignment->module->amount : null);
    }

    public function modulePriceLabel(ServiceModuleAssignment $assignment): string
    {
        $type = $assignment->module->pricing_type;
        $amount = self::money($this->unitAmount($assignment), $this->service->currency);

        return match (true) {
            $assignment->included_quantity === $assignment->module->max_quantity => __('services.included'),
            $type === 'free' => __('services.types.free'),
            $type === 'quote', $amount === null => __('services.custom_quote'),
            $type === 'monthly' => __('services.per_month', ['amount' => $amount]),
            $type === 'quantity' => __('services.per_unit', ['amount' => $amount]),
            $type === 'starting' => __('services.from_amount', ['amount' => $amount]),
            default => $amount,
        };
    }

    public function calculate(?int $packageId = null, ?array $selection = null, bool $applyPackageDefaults = false): array
    {
        $package = $packageId === null ? null : $this->packages->get($packageId);
        if ($packageId !== null && ! $package) {
            $this->invalid(__('services.invalid_package'));
        }

        $packageItems = $package?->items->keyBy('service_module_assignment_id') ?? collect();
        $availableByModule = $this->modules->keyBy('service_module_id');
        $selection ??= $this->modules->where('is_default', true)
            ->map(fn (ServiceModuleAssignment $item) => $item->module->default_quantity)->all();

        foreach ($selection as $id => $quantity) {
            $module = $this->modules->get($id)?->module;
            if (! $module) {
                $this->invalid(__('services.invalid_module'));
            }
            if ($quantity < $module->min_quantity || $quantity > $module->max_quantity) {
                $this->invalid(__('services.invalid_quantity', ['name' => $module->publicText('name')]));
            }
        }

        if ($applyPackageDefaults) {
            foreach ($packageItems as $id => $item) {
                if (! $item->is_required) {
                    $selection[$id] ??= $item->quantity;
                }
            }
        }

        $effective = $selection;
        $included = [];
        $required = [];
        foreach ($packageItems as $id => $item) {
            $module = $this->modules->get($id)?->module;
            if (! $module || $item->quantity < $module->min_quantity || $item->quantity > $module->max_quantity || $item->included_quantity > $item->quantity) {
                $this->invalid(__('services.unavailable_package'));
            }
        }
        foreach ($this->modules as $id => $assignment) {
            $item = $packageItems->get($id);
            $module = $assignment->module;
            $included[$id] = max($assignment->included_quantity ?? 0, $item?->included_quantity ?? 0);
            if ($included[$id] > $module->max_quantity) {
                $this->invalid(__('services.invalid_quantity', ['name' => $module->publicText('name')]));
            }

            // Service inclusions are part of the baseline. Optional package inclusions only
            // discount units if selected and can be removed after applying the package.
            $minimum = max($assignment->included_quantity ?? 0, $item?->is_required ? $item->quantity : 0);
            if ($assignment->is_required) {
                $minimum = max($minimum, $module->default_quantity);
            }
            if ($minimum > 0) {
                $effective[$id] = max($effective[$id] ?? 0, $minimum, $module->min_quantity);
                $required[$id] = true;
            }
        }

        $visit = [];
        $dependencies = [];
        $resolve = function (int $id) use (&$resolve, &$visit, &$effective, &$dependencies, $availableByModule): void {
            if (($visit[$id] ?? null) === 'visiting') {
                $this->invalid(__('services.circular_dependencies'));
            }
            if (isset($visit[$id])) {
                return;
            }

            $visit[$id] = 'visiting';
            $module = $this->modules->get($id)->module;
            foreach ($module->dependencies as $dependency) {
                $target = $availableByModule->get($dependency->id);
                if (! $target) {
                    $this->invalid(__('services.missing_dependency', ['name' => $module->publicText('name')]));
                }
                $dependencies[$target->id][] = $module->publicText('name');
                $effective[$target->id] ??= $target->module->min_quantity;
                $resolve($target->id);
            }
            $visit[$id] = 'visited';
        };
        foreach (array_keys($effective) as $id) {
            $resolve($id);
        }

        $base = $this->online()
            ? ($package ? $package->resolvedBaseAmount($this->service->base_amount) : $this->service->base_amount)
            : null;
        $oneTime = $base;
        $monthly = 0;
        $review = $base === null || $this->service->assignments->contains(
            fn (ServiceModuleAssignment $item) => ! $this->modules->has($item->id) && ($item->is_required || $item->included_quantity > 0)
        );
        $starting = false;
        $items = [];

        foreach ($this->modules->toBase()->only(array_keys($effective)) as $id => $assignment) {
            $module = $assignment->module;
            foreach ($module->conflicts as $conflict) {
                $other = $availableByModule->get($conflict->id);
                if ($other && isset($effective[$other->id])) {
                    $this->invalid(__('services.conflict', ['first' => $module->publicText('name'), 'second' => $other->module->publicText('name')]));
                }
            }

            $quantity = $effective[$id];
            $covered = min($quantity, $included[$id]);
            $billable = $quantity - $covered;
            $type = $module->pricing_type;
            $unitAmount = $this->unitAmount($assignment);
            $needsQuote = $billable > 0 && $type !== 'free' && ($type === 'quote' || $unitAmount === null);
            $amount = $billable === 0 || $type === 'free' ? 0 : ($needsQuote ? null : $billable * $unitAmount);
            $review = $review || $needsQuote;
            $starting = $starting || ($type === 'starting' && $billable > 0 && $amount !== null);
            if ($type === 'monthly') {
                $monthly += $amount ?? 0;
            } elseif ($oneTime !== null || $amount > 0) {
                $oneTime = ($oneTime ?? 0) + ($amount ?? 0);
            }

            $items[] = [
                'id' => $id,
                'module' => $module->slug,
                'name' => $module->publicText('name'),
                'quantity' => $quantity,
                'included' => $covered,
                'required' => isset($required[$id]),
                'dependencies' => $dependencies[$id] ?? [],
                'type' => $type,
                'unit_amount' => $type === 'free' ? 0 : ($type === 'quote' ? null : $unitAmount),
                'amount' => $amount,
            ];
        }

        return [
            'service' => $this->service->publicText('name'),
            'slug' => $this->service->publicSlug(),
            'package_id' => $package?->id,
            'package' => $package?->publicText('name'),
            'currency' => $this->online() ? $this->service->currency : null,
            'base' => $base,
            'one_time' => $oneTime,
            'monthly' => $monthly > 0 ? $monthly : null,
            'duration' => $package?->publicText('duration') ?? $this->service->publicText('duration'),
            'requires_review' => $review,
            'starting' => $starting,
            'items' => $items,
            'selected' => $selection,
        ];
    }

    public function consultation(): array
    {
        return [
            'service' => $this->service->publicText('name'), 'slug' => $this->service->publicSlug(),
            'package_id' => null, 'package' => null, 'currency' => null, 'base' => null, 'one_time' => null, 'monthly' => null,
            'duration' => null, 'requires_review' => true, 'starting' => false, 'items' => [], 'selected' => [],
        ];
    }

    public static function fingerprint(array $estimate): string
    {
        unset($estimate['selected']);

        return hash('sha256', json_encode($estimate, JSON_THROW_ON_ERROR));
    }

    public static function money(?int $amount, ?string $currency): ?string
    {
        if ($amount === null || $currency === null) {
            return null;
        }

        return self::number($amount).' '.__('services.currencies.'.$currency);
    }

    public static function number(int $amount): string
    {
        $grouped = preg_replace('/\B(?=(\d{3})+(?!\d))/u', app()->getLocale() === 'fa' ? '٬' : ',', (string) $amount);

        return app()->getLocale() === 'fa'
            ? strtr($grouped, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹'])
            : $grouped;
    }

    public static function label(array $item, ?string $currency): string
    {
        if ($item['included'] === $item['quantity']) {
            return __('services.included');
        }
        if ($item['amount'] === null) {
            return __('services.custom_quote');
        }
        if ($item['type'] === 'free') {
            return __('services.types.free');
        }

        $amount = self::money($item['amount'], $currency);

        return match ($item['type']) {
            'monthly' => __('services.per_month', ['amount' => $amount]),
            'starting' => __('services.from_amount', ['amount' => $amount]),
            default => $amount,
        };
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['configuration' => $message]);
    }
}
