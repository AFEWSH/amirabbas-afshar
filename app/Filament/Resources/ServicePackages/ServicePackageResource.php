<?php

namespace App\Filament\Resources\ServicePackages;

use App\Filament\Resources\ServicePackages\Pages\ManageServicePackages;
use App\Models\ServiceModule;
use App\Models\ServiceModuleAssignment;
use App\Models\ServicePackage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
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
use Illuminate\Validation\Rule;

class ServicePackageResource extends Resource
{
    protected static ?string $model = ServicePackage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    public static function form(Schema $schema): Schema
    {
        $fields = [
            Select::make('service_id')->relationship('service', 'name')->searchable()->preload()->required()
                ->disabled(fn (?ServicePackage $record) => $record?->exists ?? false)->live(),
        ];
        foreach (['name' => 'Name', 'summary' => 'Summary', 'audience' => 'Target audience', 'duration' => 'Implementation duration'] as $field => $label) {
            $fields[] = TextInput::make($field)->label($label)->maxLength(255)->required($field === 'name');
            $fields[] = TextInput::make($field.'_fa')->label($label.' (Persian)')->maxLength(255);
        }

        return $schema->components([
            Tabs::make('Package')->columnSpanFull()->tabs([
                Tab::make('Package')->columns(2)->schema([
                    ...$fields,
                    TextInput::make('base_amount')->label('Base amount in the service currency')->integer()->minValue(0)->maxValue(ServiceModule::MAX_AMOUNT)
                        ->helperText('Leave blank to inherit the service base amount.'),
                    TextInput::make('sort_order')->integer()->minValue(0)->default(0)->required(),
                    Toggle::make('is_recommended')->label('Recommended'),
                    Toggle::make('is_active')->label('Active'),
                ]),
                Tab::make('Modules')->schema([
                    Repeater::make('items')->relationship()->defaultItems(0)->maxItems(100)->columns(2)->schema([
                        Select::make('service_module_assignment_id')->label('Assigned module')->options(fn (Get $get) => ServiceModuleAssignment::query()
                            ->where('service_id', $get('../../service_id'))->with('module')->get()
                            ->mapWithKeys(fn (ServiceModuleAssignment $item) => [$item->id => $item->module->name]))
                            ->rule(fn (Get $get) => Rule::exists('service_module_assignments', 'id')->where('service_id', $get('../../service_id')))
                            ->required()->searchable()->disableOptionsWhenSelectedInSiblingRepeaterItems()->live(),
                        TextInput::make('quantity')->label('Default quantity')->integer()->required()->default(1)
                            ->minValue(fn (Get $get) => self::assignedModule($get)?->min_quantity ?? 1)
                            ->maxValue(fn (Get $get) => self::assignedModule($get)?->max_quantity ?? ServiceModule::MAX_QUANTITY),
                        TextInput::make('included_quantity')->label('Units covered by the package price')->integer()->minValue(0)->required()->default(0)
                            ->lte('quantity'),
                        Toggle::make('is_required')->label('Keep selected while this package is active'),
                    ]),
                ]),
            ]),
        ]);
    }

    private static function assignedModule(Get $get): ?ServiceModule
    {
        return ServiceModuleAssignment::find($get('service_module_assignment_id'))?->module;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(['name', 'name_fa'])->sortable(),
            TextColumn::make('service.name')->sortable(),
            TextColumn::make('base_amount')->sortable(),
            IconColumn::make('is_recommended')->boolean(),
            IconColumn::make('is_active')->boolean(),
        ])->recordActions([EditAction::make()->databaseTransaction(), DeleteAction::make()])->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return ['index' => ManageServicePackages::route('/')];
    }
}
