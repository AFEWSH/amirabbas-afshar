<?php

namespace App\Filament\Resources\SocialLinks;

use App\Filament\Resources\SocialLinks\Pages\ManageSocialLinks;
use App\Models\SocialLink;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'label';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')->required()->maxLength(255),
                TextInput::make('label_fa')->label('Label (Persian)')->maxLength(255),
                TextInput::make('url')->required()->url()->rule('url:http,https')->maxLength(2048),
                Select::make('icon_key')->label('Network icon')->options([
                    'github' => 'GitHub', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram',
                    'telegram' => 'Telegram', 'whatsapp' => 'WhatsApp', 'x' => 'X / Twitter',
                    'youtube' => 'YouTube', 'bale' => 'Bale (بله)', 'eitaa' => 'Eitaa (ایتا)',
                    'website' => 'Website',
                ])->placeholder('Detect automatically from URL')->helperText('Add a Persian label to display this link on Persian pages.'),
                FileUpload::make('preview_image_path')->label('Carousel image')
                    ->disk('social_link_images')->visibility('private')->image()->preventFilePathTampering()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)
                    ->rule('dimensions:min_width=320,min_height=180,max_width=4000,max_height=4000')
                    ->helperText('Shown in this network’s homepage carousel card. Landscape and portrait images are accepted.'),
                FileUpload::make('carousel_icon_path')->label('Carousel icon')
                    ->disk('social_link_images')->directory('icons')->visibility('private')->image()->preventFilePathTampering()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(512)
                    ->rule('dimensions:max_width=1024,max_height=1024')
                    ->helperText('Shown beside the active carousel image. Leave blank to use the network icon above.'),
                TextInput::make('sort_order')->numeric()->integer()->minValue(0)->default(0)->required(),
                Toggle::make('is_visible')->label('Visible on site')->default(true),
                Toggle::make('show_above_footer')->label('Show above the footer')->default(false)
                    ->helperText('Show this link as a card above the home page footer when it is visible on the site.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label_fa')->label('Label')->searchable(['label_fa', 'label'])->sortable(),
                TextColumn::make('url')->limit(50),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_visible')->boolean(),
                IconColumn::make('show_above_footer')->label('Above footer')->boolean(),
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
            'index' => ManageSocialLinks::route('/'),
        ];
    }
}
