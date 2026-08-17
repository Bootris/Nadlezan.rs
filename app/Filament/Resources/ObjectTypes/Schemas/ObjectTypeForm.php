<?php

namespace App\Filament\Resources\ObjectTypes\Schemas;

use App\Enums\ObjectCategory;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ObjectTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_sr')
                    ->label('Naziv')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                TextInput::make('icon')->label('Ikonica (emoji)')->maxLength(16),
                Select::make('category')
                    ->label('Kategorija')
                    ->options(collect(ObjectCategory::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                    ->required(),
                TagsInput::make('keywords')
                    ->label('Ključne reči (AI klasifikacija)')
                    ->placeholder('dodaj reč…'),
                Toggle::make('active')->label('Aktivan')->default(true),
            ]);
    }
}
