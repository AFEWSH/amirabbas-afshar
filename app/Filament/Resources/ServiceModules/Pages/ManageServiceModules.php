<?php

namespace App\Filament\Resources\ServiceModules\Pages;

use App\Filament\Resources\ServiceModules\ServiceModuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageServiceModules extends ManageRecords
{
    protected static string $resource = ServiceModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->databaseTransaction()];
    }
}
