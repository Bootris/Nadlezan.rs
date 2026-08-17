<?php

namespace App\Filament\Resources\Conflicts\Pages;

use App\Filament\Resources\Conflicts\ConflictResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditConflict extends EditRecord
{
    protected static string $resource = ConflictResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
