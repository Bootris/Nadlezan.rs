<?php

namespace App\Filament\Resources\JurisdictionRules\Schemas;

use App\Enums\Confidence;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JurisdictionRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('object_type_id')
                    ->label('Tip objekta')
                    ->relationship('objectType', 'name_sr')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('zone_id')
                    ->label('Zona (prazno = ceo grad)')
                    ->relationship('zone', 'name')
                    ->preload(),
                Select::make('street_id')
                    ->label('Ulica (prazno = cela zona/grad; ulica pobeđuje zonu)')
                    ->relationship('street', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('institution_id')
                    ->label('Institucija')
                    ->relationship('institution', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Textarea::make('legal_basis')
                    ->label('Pravni osnov — sažetak u jednoj rečenici (detaljni akti se kače u sekciji "Pravni osnov (akti)" ispod)')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('practice_basis')
                    ->label('Osnov iz prakse — šta je praksa pokazala (za pravila "potvrđeno u praksi"; oslanja se na odobrene prijave građana)')
                    ->rows(3)
                    ->columnSpanFull(),
                Section::make('Stari izvor (zamenjuju ga zakačeni pravni akti)')
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('legal_source_ref')->label('Referenca akta (npr. "Sl. list Grada Niša 45/2023, čl. 12")'),
                        TextInput::make('legal_source_url')->label('Link ka aktu')->url(),
                    ]),
                Select::make('confidence')
                    ->label('Pouzdanost')
                    ->options(collect(Confidence::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                    ->default(Confidence::Unverified->value)
                    ->required(),
                TextInput::make('priority')
                    ->label('Prioritet (veći pobeđuje)')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Textarea::make('notes')->label('Napomene')->rows(2)->columnSpanFull(),
                Toggle::make('active')->label('Aktivno')->default(true),
            ]);
    }
}
