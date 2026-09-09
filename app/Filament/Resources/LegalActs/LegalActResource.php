<?php

namespace App\Filament\Resources\LegalActs;

use App\Filament\Resources\LegalActs\Pages\CreateLegalAct;
use App\Filament\Resources\LegalActs\Pages\EditLegalAct;
use App\Filament\Resources\LegalActs\Pages\ListLegalActs;
use App\Filament\Resources\LegalActs\Schemas\LegalActForm;
use App\Filament\Resources\LegalActs\Tables\LegalActsTable;
use App\Models\LegalAct;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LegalActResource extends Resource
{
    protected static ?string $model = LegalAct::class;

    protected static ?string $modelLabel = 'Pravni akt';

    protected static ?string $pluralModelLabel = 'Pravni akti';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'Baza nadležnosti';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return LegalActForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LegalActsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLegalActs::route('/'),
            'create' => CreateLegalAct::route('/create'),
            'edit' => EditLegalAct::route('/{record}/edit'),
        ];
    }
}
