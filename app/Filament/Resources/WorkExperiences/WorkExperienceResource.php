<?php

namespace App\Filament\Resources\WorkExperiences;

use App\Filament\Forms\Components\JalaliDateTimePicker;
use App\Filament\Resources\WorkExperiences\Pages\ManageWorkExperiences;
use App\Filament\Support\JalaliDate;
use App\Models\WorkExperience;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorkExperienceResource extends Resource
{
    protected static ?string $model = WorkExperience::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'job_title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company')->required()->maxLength(255),
                TextInput::make('job_title')->required()->maxLength(255),
                TextInput::make('employment_type')->maxLength(255),
                TextInput::make('location')->maxLength(255),
                JalaliDateTimePicker::make('start_date')->time(false)->required(),
                JalaliDateTimePicker::make('end_date')->time(false)->rule('after_or_equal:start_date'),
                Toggle::make('is_current')->label('Current role')->default(false),
                Textarea::make('description')->rows(3),
                Textarea::make('responsibilities')->rows(4)->helperText('Plain text; use one line per point.'),
                Textarea::make('achievements')->rows(4)->helperText('Plain text; use one line per point.'),
                TextInput::make('company_fa')->label('Company (Persian)')->maxLength(255),
                TextInput::make('job_title_fa')->label('Job Title (Persian)')->maxLength(255),
                TextInput::make('employment_type_fa')->label('Employment Type (Persian)')->maxLength(255),
                TextInput::make('location_fa')->label('Location (Persian)')->maxLength(255),
                Textarea::make('description_fa')->label('Description (Persian)')->rows(4),
                Textarea::make('responsibilities_fa')->label('Responsibilities (Persian)')->rows(4),
                Textarea::make('achievements_fa')->label('Achievements (Persian)')->rows(4),
                TextInput::make('sort_order')->numeric()->integer()->minValue(0)->default(0)->required(),
                Toggle::make('is_visible')->label('Visible on site')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('job_title_fa')->label('Job title')->searchable(['job_title_fa', 'job_title'])->sortable(),
                TextColumn::make('company_fa')->label('Company')->searchable(['company_fa', 'company']),
                TextColumn::make('start_date')->formatStateUsing(JalaliDate::date(...))->sortable(),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_visible')->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageWorkExperiences::route('/'),
        ];
    }
}
