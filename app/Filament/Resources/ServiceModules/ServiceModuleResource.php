<?php

namespace App\Filament\Resources\ServiceModules;

use App\Filament\Resources\ServiceModules\Pages\ManageServiceModules;
use App\Models\Service;
use App\Models\ServiceModule;
use BackedEnum;
use Closure;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ServiceModuleResource extends Resource
{
    protected static ?string $model = ServiceModule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPuzzlePiece;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        $categoryFields = [
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('name_fa')->label('Name (Persian)')->maxLength(255),
            TextInput::make('sort_order')->integer()->minValue(0)->default(0)->required(),
        ];

        return $schema->components([
            Tabs::make('Module')->columnSpanFull()->tabs([
                Tab::make('Content')->columns(2)->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('name_fa')->label('Name (Persian)')->maxLength(255),
                    TextInput::make('slug')->required()->rule('alpha_dash:ascii')->unique(ignoreRecord: true)->maxLength(160),
                    Select::make('icon')->options(Service::ICONS)->in(array_keys(Service::ICONS)),
                    Select::make('service_module_category_id')->label('Category')->relationship('category', 'name')->searchable()->preload()
                        ->createOptionForm($categoryFields)->editOptionForm($categoryFields),
                    Toggle::make('is_active')->label('Active'),
                    ...self::textPair('summary', 'Short description'),
                    ...self::textPair('duration', 'Implementation note'),
                    Textarea::make('description')->maxLength(6000),
                    Textarea::make('description_fa')->label('Description (Persian)')->maxLength(6000),
                ]),
                Tab::make('Pricing')->columns(2)->schema([
                    Select::make('pricing_type')->options(ServiceModule::PRICE_TYPES)->in(array_keys(ServiceModule::PRICE_TYPES))
                        ->required()->default('fixed')->live(),
                    TextInput::make('amount')->label('Default amount (whole currency units)')->integer()->minValue(0)->maxValue(ServiceModule::MAX_AMOUNT)
                        ->disabled(fn (Get $get) => in_array($get('pricing_type'), ['free', 'quote'], true))
                        ->helperText('Leave blank to set a price on each service assignment.'),
                    Select::make('currency')->options(Service::CURRENCIES)->in(array_keys(Service::CURRENCIES))
                        ->required(fn (Get $get) => filled($get('amount')) && ! in_array($get('pricing_type'), ['free', 'quote'], true)),
                    TextInput::make('min_quantity')->label('Minimum quantity')->integer()->minValue(1)->maxValue(ServiceModule::MAX_QUANTITY)
                        ->default(1)->required(fn (Get $get) => $get('pricing_type') === 'quantity')->live(onBlur: true)
                        ->visible(fn (Get $get) => $get('pricing_type') === 'quantity')
                        ->dehydratedWhenHidden()->dehydrateStateUsing(fn ($state, Get $get) => $get('pricing_type') === 'quantity' ? $state : 1),
                    TextInput::make('max_quantity')->label('Maximum quantity')->integer()->minValue(fn (Get $get) => (int) $get('min_quantity'))
                        ->maxValue(ServiceModule::MAX_QUANTITY)->default(1)->required(fn (Get $get) => $get('pricing_type') === 'quantity')->live(onBlur: true)
                        ->visible(fn (Get $get) => $get('pricing_type') === 'quantity')
                        ->dehydratedWhenHidden()->dehydrateStateUsing(fn ($state, Get $get) => $get('pricing_type') === 'quantity' ? $state : 1),
                    TextInput::make('default_quantity')->integer()->minValue(fn (Get $get) => (int) $get('min_quantity'))
                        ->maxValue(fn (Get $get) => (int) $get('max_quantity'))->default(1)->required(fn (Get $get) => $get('pricing_type') === 'quantity')
                        ->visible(fn (Get $get) => $get('pricing_type') === 'quantity')
                        ->dehydratedWhenHidden()->dehydrateStateUsing(fn ($state, Get $get) => $get('pricing_type') === 'quantity' ? $state : 1),
                    ...self::textPair('unit', 'Quantity unit'),
                ]),
                Tab::make('Selection rules')->schema([
                    self::related('dependencies')->helperText('Assign these prerequisites to every service where this module is offered.'),
                    self::related('conflicts')->helperText('A conflict applies in both directions. Set it on either module.'),
                ]),
            ]),
        ]);
    }

    private static function textPair(string $key, string $label): array
    {
        return [
            TextInput::make($key)->label($label)->maxLength(255)->dehydrateStateUsing(fn (?string $state) => $state ?? ''),
            TextInput::make($key.'_fa')->label($label.' (Persian)')->maxLength(255),
        ];
    }

    private static function related(string $relation): Select
    {
        return Select::make($relation)->multiple()->relationship($relation, 'name',
            fn (Builder $query, ?ServiceModule $record) => $record ? $query->whereKeyNot($record->id) : $query
        )->searchable()->preload()->rule(fn (?ServiceModule $record, Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record, $get, $relation): void {
            if (! is_array($value)) {
                return;
            }

            $opposite = $relation === 'dependencies' ? 'conflicts' : 'dependencies';
            if (array_intersect($value, $get($opposite) ?? [])) {
                $fail('A module cannot be both a prerequisite and a conflict.');
            }

            if (! $record) {
                return;
            }

            if (in_array($record->id, $value)) {
                $fail('A module cannot reference itself.');
            }

            if ($relation === 'dependencies') {
                $edges = DB::table('service_module_dependencies')->get(['module_id', 'related_module_id'])->groupBy('module_id');
                $remaining = $value;
                $seen = [];
                while ($remaining !== []) {
                    $id = (int) array_pop($remaining);
                    if ($id === $record->id) {
                        $fail('These prerequisites create a circular dependency.');

                        return;
                    }
                    if (! isset($seen[$id])) {
                        $seen[$id] = true;
                        array_push($remaining, ...($edges->get($id)?->pluck('related_module_id')->all() ?? []));
                    }
                }
            }
        });
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(['name', 'name_fa'])->sortable(),
            TextColumn::make('category.name')->sortable(),
            TextColumn::make('pricing_type')->formatStateUsing(fn (string $state) => ServiceModule::PRICE_TYPES[$state]),
            IconColumn::make('is_active')->boolean(),
        ])->recordActions([EditAction::make()->databaseTransaction()])->defaultSort('name');
    }

    public static function getPages(): array
    {
        return ['index' => ManageServiceModules::route('/')];
    }
}
