<?php

namespace App\Filament\Resources\Conflicts\Schemas;

use App\Models\Institution;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ConflictForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('object_type_id')
                    ->label('Tip objekta')
                    ->relationship('objectType', 'name_sr')
                    ->required(),
                Select::make('zone_id')
                    ->label('Zona (prazno = ceo grad)')
                    ->relationship('zone', 'name'),
                CheckboxList::make('institution_ids')
                    ->label('Institucije koje se "dobacuju"')
                    ->options(Institution::query()->orderBy('name')->pluck('name', 'id'))
                    ->columns(2)
                    ->required(),
                Textarea::make('description')->label('Opis spora')->rows(3)->required()->columnSpanFull(),
                Select::make('status')
                    ->options(['open' => 'Otvoren', 'resolved' => 'Rešen'])
                    ->default('open')
                    ->required(),
            ]);
    }
}
