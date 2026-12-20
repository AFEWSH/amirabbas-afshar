<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Filament\Support\JalaliDate;
use App\Models\ContactMessage;
use App\Support\ServiceEstimate;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'subject';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Messages are submitted by visitors, not created in the admin panel.
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name'),
            TextEntry::make('email'),
            TextEntry::make('subject'),
            TextEntry::make('message')->columnSpanFull(),
            Section::make('Project inquiry')->visible(fn (ContactMessage $record) => $record->configuration !== null)->columnSpanFull()->columns(2)->schema([
                TextEntry::make('inquiry_status')->badge()->formatStateUsing(fn (string $state) => ContactMessage::INQUIRY_STATUSES[$state]),
                TextEntry::make('configuration.service')->label('Requested service'),
                TextEntry::make('configuration.package')->label('Package')->placeholder('Build your own'),
                TextEntry::make('locale')->label('Language'),
                TextEntry::make('phone')->placeholder('—'),
                TextEntry::make('business')->placeholder('—'),
                TextEntry::make('configuration.duration')->label('Estimated duration')->placeholder('To be confirmed'),
                TextEntry::make('configuration.requires_review')->label('Custom review')->formatStateUsing(fn ($state) => $state ? 'Required' : 'Standard estimate'),
                TextEntry::make('configuration.base')->label('Base amount')->formatStateUsing(fn ($state, ContactMessage $record) => ServiceEstimate::money((int) $state, $record->currency))->placeholder('Custom quote'),
                TextEntry::make('estimated_amount')->label('Known development costs')->formatStateUsing(fn (int $state, ContactMessage $record) => ServiceEstimate::money($state, $record->currency))->placeholder('Custom quote'),
                TextEntry::make('monthly_amount')->label('Known monthly costs')->formatStateUsing(fn (int $state, ContactMessage $record) => ServiceEstimate::money($state, $record->currency))->placeholder('—'),
                RepeatableEntry::make('configuration.items')->state(fn (ContactMessage $record) => $record->configuration['items'] ?? [])->label('Saved features')->columns(6)->columnSpanFull()->schema([
                    TextEntry::make('name')->columnSpan(2),
                    TextEntry::make('quantity'),
                    TextEntry::make('included'),
                    TextEntry::make('type')->formatStateUsing(fn (string $state) => __('services.types.'.$state)),
                    TextEntry::make('amount')->formatStateUsing(fn (int $state, ContactMessage $record) => ServiceEstimate::money($state, $record->currency) ?? '0')->placeholder('Custom quote'),
                ]),
            ]),
            TextEntry::make('created_at')->formatStateUsing(JalaliDate::dateTime(...)),
            TextEntry::make('read_at')->formatStateUsing(JalaliDate::dateTime(...))->placeholder('Unread'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject')->searchable()->sortable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('inquiry_status')->badge()->formatStateUsing(fn (string $state) => ContactMessage::INQUIRY_STATUSES[$state])->placeholder('Contact message'),
                TextColumn::make('estimated_amount')->label('Development estimate')->sortable()
                    ->formatStateUsing(fn (int $state, ContactMessage $record) => ServiceEstimate::money($state, $record->currency)),
                TextColumn::make('created_at')->formatStateUsing(JalaliDate::dateTime(...))->sortable(),
                TextColumn::make('read_at')->formatStateUsing(JalaliDate::dateTime(...))->placeholder('Unread'),
            ])
            ->filters([
                SelectFilter::make('inquiry_status')->options(ContactMessage::INQUIRY_STATUSES),
            ])
            ->recordActions([
                ViewAction::make()->schema(fn (Schema $schema) => self::infolist($schema))->modal(),
                Action::make('updateInquiryStatus')->label('Update inquiry status')
                    ->visible(fn (ContactMessage $record): bool => $record->configuration !== null)
                    ->fillForm(fn (ContactMessage $record) => ['inquiry_status' => $record->inquiry_status])
                    ->schema([Select::make('inquiry_status')->options(ContactMessage::INQUIRY_STATUSES)->in(array_keys(ContactMessage::INQUIRY_STATUSES))->required()])
                    ->action(fn (ContactMessage $record, array $data) => $record->update(['inquiry_status' => $data['inquiry_status']])),
                Action::make('markRead')->label('Mark read')->visible(fn (ContactMessage $record): bool => $record->read_at === null)
                    ->action(fn (ContactMessage $record) => $record->update(['read_at' => now()])),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactMessages::route('/'),
        ];
    }
}
