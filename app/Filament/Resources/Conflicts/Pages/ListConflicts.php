<?php

namespace App\Filament\Resources\Conflicts\Pages;

use App\Filament\Resources\Conflicts\ConflictResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConflicts extends ListRecords
{
    protected static string $resource = ConflictResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
