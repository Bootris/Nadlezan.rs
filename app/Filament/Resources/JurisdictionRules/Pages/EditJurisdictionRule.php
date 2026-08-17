<?php

namespace App\Filament\Resources\JurisdictionRules\Pages;

use App\Filament\Resources\JurisdictionRules\JurisdictionRuleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJurisdictionRule extends EditRecord
{
    protected static string $resource = JurisdictionRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
