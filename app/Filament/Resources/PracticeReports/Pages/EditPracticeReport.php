<?php

namespace App\Filament\Resources\PracticeReports\Pages;

use App\Filament\Resources\PracticeReports\PracticeReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPracticeReport extends EditRecord
{
    protected static string $resource = PracticeReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
