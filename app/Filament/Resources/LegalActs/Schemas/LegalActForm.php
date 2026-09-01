<?php

namespace App\Filament\Resources\LegalActs\Schemas;

use App\Enums\LegalActType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LegalActForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Naziv akta')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Select::make('type')
                    ->label('Vrsta akta')
                    ->options(collect(LegalActType::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                    ->required(),
                TextInput::make('gazette_ref')
                    ->label('Glasilo (npr. "Sl. glasnik RS 88/2011, 104/2016")')
                    ->maxLength(255),
                TextInput::make('url')->label('Link ka tekstu akta')->url()->maxLength(255),
                Textarea::make('notes')->label('Napomene')->rows(2)->columnSpanFull(),
            ]);
    }
}
