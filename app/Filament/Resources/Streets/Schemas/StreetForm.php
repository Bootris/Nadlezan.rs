<?php

namespace App\Filament\Resources\Streets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StreetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Naziv ulice')
                    ->required()
                    ->maxLength(160),
                TagsInput::make('aliases')
                    ->label('Drugi nazivi (stari naziv, skraćenice, česti pogrešni upisi)')
                    ->placeholder('npr. "Bulevar Nemanjića", "bul. Nemanjica"'),
                Select::make('zone_id')
                    ->label('Zona (opciono — u kojoj se GO ulica nalazi)')
                    ->relationship('zone', 'name')
                    ->preload(),
                Textarea::make('notes')
                    ->label('Napomene (npr. "deo državnog puta II-158")')
                    ->rows(2)
                    ->columnSpanFull(),
                Toggle::make('active')->label('Aktivno')->default(true),
            ]);
    }
}
