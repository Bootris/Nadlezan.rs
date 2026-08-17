<?php

namespace App\Filament\Resources\JurisdictionRules\Schemas;

use App\Enums\Confidence;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
                Select::make('institution_id')
                    ->label('Institucija')
                    ->relationship('institution', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Textarea::make('legal_basis')->label('Pravni osnov (tekst)')->rows(3)->columnSpanFull(),
                TextInput::make('legal_source_ref')->label('Referenca akta (npr. "Sl. list Grada Niša 45/2023, čl. 12")'),
                TextInput::make('legal_source_url')->label('Link ka aktu')->url(),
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
