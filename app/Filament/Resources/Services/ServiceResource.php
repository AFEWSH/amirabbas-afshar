<?php

namespace App\Filament\Resources\Services;

use App\Filament\Resources\Services\Pages\ManageServices;
use App\Models\Service;
use App\Models\ServiceModule;
use App\Models\ServiceModuleAssignment;
use BackedEnum;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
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

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Service')->columnSpanFull()->tabs([
                Tab::make('Overview')->columns(2)->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('name_fa')->label('Name (Persian)')->maxLength(255),
                    TextInput::make('slug')->rule('alpha_dash:ascii')->maxLength(160)->unique(ignoreRecord: true)
                        ->rules(['lowercase', 'not_regex:/^service-[0-9]+$/D'])
                        ->helperText('Leave blank to use the stable service ID in its URL.'),
                    Select::make('icon')->options(Service::ICONS)->in(array_keys(Service::ICONS)),
                    Textarea::make('description')->required()->maxLength(20000)->rows(4),
                    Textarea::make('description_fa')->label('Description (Persian)')->maxLength(20000)->rows(4),
                    ...self::textPair('subtitle', 'Subtitle'),
                    ...self::textPair('value_proposition', 'Value proposition'),
                    Textarea::make('overview')->rows(6)->maxLength(20000),
                    Textarea::make('overview_fa')->label('Overview (Persian)')->rows(6)->maxLength(20000),
                    TextInput::make('sort_order')->numeric()->integer()->minValue(0)->default(0)->required(),
                    Toggle::make('is_published')->label('Published on site')->default(true),
                ]),
                Tab::make('Demo links')->columns(2)->schema([
                    TextInput::make('demo_url')->label('Service demo URL')->url()->rule('url:http,https')->maxLength(2048),
                    TextInput::make('admin_demo_url')->label('Admin demo URL')->url()->rule('url:http,https')->maxLength(2048),
                ]),
                Tab::make('Pricing & time')->columns(2)->schema([
                    Toggle::make('online_pricing')->label('Show online estimates')->live(),
                    Select::make('currency')->options(Service::CURRENCIES)->in(array_keys(Service::CURRENCIES))
                        ->required(fn (Get $get) => $get('online_pricing')),
                    TextInput::make('base_amount')->label('Base amount (whole currency units)')->integer()->minValue(0)->maxValue(ServiceModule::MAX_AMOUNT)
                        ->helperText('Leave blank if the starting price needs a custom quote.')->columnSpanFull(),
                    TextInput::make('duration')->label('Implementation duration')->maxLength(255)->dehydrateStateUsing(fn (?string $state) => $state ?? ''),
                    TextInput::make('duration_fa')->label('Implementation duration (Persian)')->maxLength(255),
                    TextInput::make('price')->label('Display price')->maxLength(255)->dehydrateStateUsing(fn (?string $state) => $state ?? '')
                        ->helperText('Used when a numeric starting estimate is unavailable.'),
                    TextInput::make('price_fa')->label('Display price (Persian)')->maxLength(255),
                ]),
                Tab::make('Modules')->schema([
                    Repeater::make('assignments')->relationship()->orderColumn('sort_order')->defaultItems(0)->maxItems(100)
                        ->itemLabel(fn (array $state) => isset($state['service_module_id']) ? ServiceModule::find($state['service_module_id'])?->name : null)
                        ->collapsed()->columns(2)->schema([
                            Select::make('service_module_id')->label('Module')
                                ->relationship('module', 'name')->searchable()->preload()->required()
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems()->live()
                                ->disabled(fn (?ServiceModuleAssignment $record) => $record?->exists ?? false)->dehydrated()
                                ->dehydrateStateUsing(fn ($state, ?ServiceModuleAssignment $record) => $record?->service_module_id ?? $state),
                            TextInput::make('amount_override')->label('Override in the service currency')->integer()->minValue(0)->maxValue(ServiceModule::MAX_AMOUNT),
                            TextInput::make('included_quantity')->integer()->minValue(0)->default(0)->required()
                                ->maxValue(fn (Get $get) => ServiceModule::find($get('service_module_id'))?->max_quantity ?? ServiceModule::MAX_QUANTITY)
                                ->helperText('These units are included and automatically selected.'),
                            Toggle::make('is_required')->label('Required'),
                            Toggle::make('is_default')->label('Selected by default'),
                            Toggle::make('is_recommended')->label('Recommended'),
                            Toggle::make('is_active')->label('Active for this service')->default(true),
                        ]),
                ]),
                Tab::make('Page sections')->schema([
                    self::section('benefits', 'Benefits', true),
                    self::section('included', 'Included features', true),
                    self::section('deliverables', 'Deliverables', true),
                    self::section('process', 'Development process'),
                    self::section('terms', 'Terms and conditions'),
                ]),
                Tab::make('Related content')->columns(2)->schema([
                    Select::make('technologies')->multiple()->relationship('technologies', 'name')->searchable()->preload(),
                    Select::make('projects')->multiple()->relationship('projects', 'title')->searchable()->preload(),
                    Select::make('faqs')->label('Frequently asked questions')->multiple()->relationship('faqs', 'question')->searchable()->preload(),
                    Select::make('relatedServices')->multiple()->relationship('relatedServices', 'name',
                        fn (Builder $query, ?Service $record) => $record ? $query->whereKeyNot($record->id) : $query
                    )->searchable()->preload()
                        ->rule(fn (?Service $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                            if ($record && in_array($record->id, $value ?? [])) {
                                $fail('A service cannot be related to itself.');
                            }
                        }),
                ]),
                Tab::make('Image & SEO')->columns(2)->schema([
                    FileUpload::make('image_path')->label('Service image')->disk('site_assets')->directory('services')->visibility('private')
                        ->preventFilePathTampering()->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(2048)
                        ->rule('dimensions:min_width=320,min_height=180,max_width=4000,max_height=4000')->columnSpanFull(),
                    ...self::textPair('image_alt', 'Image description'),
                    ...self::textPair('seo_title', 'SEO title'),
                    ...self::textPair('seo_description', 'SEO description'),
                ]),
            ]),
        ]);
    }

    private static function textPair(string $key, string $label): array
    {
        return [
            TextInput::make($key)->label($label)->maxLength(255),
            TextInput::make($key.'_fa')->label($label.' (Persian)')->maxLength(255),
        ];
    }

    private static function section(string $key, string $label, bool $icons = false): Repeater
    {
        $fields = [
            TextInput::make('title')->requiredWithout('title_fa')->maxLength(255),
            TextInput::make('title_fa')->label('Title (Persian)')->maxLength(255),
            Textarea::make('text')->label('Description')->maxLength(4000)->rows(3),
            Textarea::make('text_fa')->label('Description (Persian)')->maxLength(4000)->rows(3),
        ];
        if ($icons) {
            $fields[] = Select::make('icon')->options(Service::ICONS)->in(array_keys(Service::ICONS));
        }

        return Repeater::make('detail_sections.'.$key)->label($label)->defaultItems(0)->maxItems(30)
            ->collapsed()->itemLabel(fn (array $state) => $state['title'] ?? $state['title_fa'] ?? null)
            ->columns(2)->schema($fields);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(['name_fa', 'name'])->sortable(),
                TextColumn::make('duration')->label('Implementation duration'),
                TextColumn::make('price')->label('Display price'),
                IconColumn::make('online_pricing')->boolean(),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_published')->boolean(),
            ])
            ->recordActions([EditAction::make()->databaseTransaction(), DeleteAction::make()])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }
}
