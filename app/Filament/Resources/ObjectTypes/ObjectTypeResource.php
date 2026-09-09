<?php

namespace App\Filament\Resources\ObjectTypes;

use App\Filament\Resources\ObjectTypes\Pages\CreateObjectType;
use App\Filament\Resources\ObjectTypes\Pages\EditObjectType;
use App\Filament\Resources\ObjectTypes\Pages\ListObjectTypes;
use App\Filament\Resources\ObjectTypes\Schemas\ObjectTypeForm;
use App\Filament\Resources\ObjectTypes\Tables\ObjectTypesTable;
use App\Models\ObjectType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ObjectTypeResource extends Resource
{
    protected static ?string $model = ObjectType::class;

    protected static ?string $modelLabel = 'Tip objekta';

    protected static ?string $pluralModelLabel = 'Tipovi objekata';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|\UnitEnum|null $navigationGroup = 'Baza nadležnosti';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return ObjectTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ObjectTypesTable::configure($table);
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
            'index' => ListObjectTypes::route('/'),
            'create' => CreateObjectType::route('/create'),
            'edit' => EditObjectType::route('/{record}/edit'),
        ];
    }
}
