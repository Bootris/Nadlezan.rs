<?php

namespace App\Filament\Resources\Lookups;

use App\Filament\Resources\Lookups\Pages\ListLookups;
use App\Filament\Resources\Lookups\Schemas\LookupForm;
use App\Filament\Resources\Lookups\Tables\LookupsTable;
use App\Models\Lookup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LookupResource extends Resource
{
    protected static ?string $model = Lookup::class;

    protected static ?string $modelLabel = 'Upit';

    protected static ?string $pluralModelLabel = 'Upiti';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|\UnitEnum|null $navigationGroup = 'Nadzor';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return LookupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LookupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLookups::route('/'),
        ];
    }
}
