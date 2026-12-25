<?php

namespace App\Filament\Resources\CustomPages;

use App\Filament\Resources\CustomPages\Pages\ManageCustomPages;
use App\Models\CustomPage;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class CustomPageResource extends Resource
{
    protected static ?string $model = CustomPage::class;

    protected static ?string $slug = 'pages';

    protected static ?string $modelLabel = 'page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255)->extraInputAttributes(['dir' => 'auto'])->columnSpanFull(),
            Select::make('locale')->label('Language')->options(CustomPage::LOCALES)->default('fa')->required()->live(),
            TextInput::make('path')->label('URL path')->required()->maxLength(255)
                ->prefix(fn (Get $get): string => $get('locale') === 'en' ? '/en/' : '/')
                ->extraInputAttributes(['dir' => 'ltr'])
                ->helperText('Use letters, numbers, and hyphens. Use / between sections, for example guides/getting-started.')
                ->regex(CustomPage::PATH_PATTERN)
                ->rule(fn (): Closure => function (string $attribute, string $value, Closure $fail): void {
                    if (preg_match('~^'.CustomPage::RESERVED_ROOT_PATTERN.'~', $value)) {
                        $fail('This URL starts with a path reserved by the site.');
                    }
                })
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where('locale', $get('locale'))),
            RichEditor::make('content')->required(fn (Get $get): bool => blank($get('html_content')))->fileAttachments(false)->toolbarButtons([
                ['bold', 'italic', 'underline', 'link'],
                ['h2', 'h3'],
                ['bulletList', 'orderedList', 'blockquote', 'codeBlock'],
                ['undo', 'redo'],
            ])->columnSpanFull(),
            Textarea::make('html_content')->label('HTML source')->rows(8)->maxLength(100000)
                ->extraInputAttributes(['dir' => 'ltr', 'spellcheck' => 'false'])
                ->helperText('Paste HTML here to display it on the page. Clear this field to display the visual editor content again.')
                ->columnSpanFull(),
            Toggle::make('is_published')->label('Published')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('path')->label('URL')->searchable()
                    ->formatStateUsing(fn (CustomPage $record): string => rawurldecode($record->publicUrl(absolute: false)))
                    ->copyable()->copyableState(fn (CustomPage $record): string => $record->publicUrl()),
                TextColumn::make('locale')->label('Language')->formatStateUsing(fn (string $state): string => CustomPage::LOCALES[$state]),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->recordActions([
                EditAction::make()->modalWidth(Width::FiveExtraLarge),
                Action::make('viewPage')->label('Open page')->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->visible(fn (CustomPage $record): bool => $record->is_published)
                    ->url(fn (CustomPage $record): string => $record->publicUrl(), shouldOpenInNewTab: true),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageCustomPages::route('/')];
    }
}
