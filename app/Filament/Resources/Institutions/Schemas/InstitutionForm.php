<?php

namespace App\Filament\Resources\Institutions\Schemas;

use App\Enums\InstitutionType;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InstitutionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Pun naziv')->required()->maxLength(255),
                TextInput::make('short_name')->label('Kratak naziv (točak)')->maxLength(255),
                Select::make('type')
                    ->label('Tip')
                    ->options(collect(InstitutionType::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                    ->required(),
                TextInput::make('phone')->label('Telefon')->tel()->maxLength(255),
                TextInput::make('email')->label('Email')->email()->maxLength(255),
                TextInput::make('report_url')->label('Link za prijave')->url()->maxLength(255),
                TextInput::make('website')->label('Sajt')->url()->maxLength(255),
                Toggle::make('active')->label('Aktivna')->default(true),
            ]);
    }
}
