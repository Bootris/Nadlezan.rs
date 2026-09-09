<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Ime')->searchable()->sortable(),
                TextColumn::make('email')->label('Imejl')->searchable()->sortable(),
                TextColumn::make('role')
                    ->label('Uloga')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === User::ROLE_ADMIN ? 'Administrator' : 'Urednik')
                    ->color(fn (string $state): string => $state === User::ROLE_ADMIN ? 'primary' : 'gray'),
                TextColumn::make('created_at')
                    ->label('Napravljen')
                    ->dateTime('d.m.Y.')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                // Nema brisanja sopstvenog naloga — admin bi sam sebe zaključao.
                DeleteAction::make()
                    ->hidden(fn ($record): bool => $record->id === auth()->id()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
