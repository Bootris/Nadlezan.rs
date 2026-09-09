<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Ime')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Imejl')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('role')
                    ->label('Uloga')
                    ->options([
                        User::ROLE_ADMIN => 'Administrator (pun pristup)',
                        User::ROLE_EDITOR => 'Urednik (samo baza)',
                    ])
                    ->default(User::ROLE_EDITOR)
                    ->required()
                    ->native(false)
                    ->helperText('Urednik puni bazu, ali ne vidi korisnike ni podešavanja sajta.'),
                TextInput::make('password')
                    ->label('Lozinka')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Ostavi prazno da zadržiš postojeću lozinku.')
                    ->minLength(8),
            ]);
    }
}
