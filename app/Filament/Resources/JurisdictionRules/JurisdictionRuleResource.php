<?php

namespace App\Filament\Resources\JurisdictionRules;

use App\Filament\Resources\JurisdictionRules\Pages\CreateJurisdictionRule;
use App\Filament\Resources\JurisdictionRules\Pages\EditJurisdictionRule;
use App\Filament\Resources\JurisdictionRules\Pages\ListJurisdictionRules;
use App\Filament\Resources\JurisdictionRules\Schemas\JurisdictionRuleForm;
use App\Filament\Resources\JurisdictionRules\Tables\JurisdictionRulesTable;
use App\Models\JurisdictionRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JurisdictionRuleResource extends Resource
{
    protected static ?string $model = JurisdictionRule::class;

    protected static ?string $modelLabel = 'Pravilo nadležnosti';

    protected static ?string $pluralModelLabel = 'Pravila nadležnosti';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|\UnitEnum|null $navigationGroup = 'Baza nadležnosti';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return JurisdictionRuleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JurisdictionRulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\LegalActsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJurisdictionRules::route('/'),
            'create' => CreateJurisdictionRule::route('/create'),
            'edit' => EditJurisdictionRule::route('/{record}/edit'),
        ];
    }
}
