<?php

namespace App\Filament\Resources\JurisdictionRules\Pages;

use App\Filament\Resources\JurisdictionRules\JurisdictionRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJurisdictionRules extends ListRecords
{
    protected static string $resource = JurisdictionRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
