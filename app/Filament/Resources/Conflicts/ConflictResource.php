<?php

namespace App\Filament\Resources\Conflicts;

use App\Filament\Resources\Conflicts\Pages\CreateConflict;
use App\Filament\Resources\Conflicts\Pages\EditConflict;
use App\Filament\Resources\Conflicts\Pages\ListConflicts;
use App\Filament\Resources\Conflicts\Schemas\ConflictForm;
use App\Filament\Resources\Conflicts\Tables\ConflictsTable;
use App\Models\Conflict;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ConflictResource extends Resource
{
    protected static ?string $model = Conflict::class;

    protected static ?string $modelLabel = 'Sporna nadležnost';

    protected static ?string $pluralModelLabel = 'Sporne nadležnosti';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static string|\UnitEnum|null $navigationGroup = 'Nadzor';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ConflictForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConflictsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConflicts::route('/'),
            'create' => CreateConflict::route('/create'),
            'edit' => EditConflict::route('/{record}/edit'),
        ];
    }
}
