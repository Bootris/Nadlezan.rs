<?php

namespace App\Filament\Resources\ObjectTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ObjectTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('icon')->label(''),
                TextColumn::make('name_sr')->label('Naziv')->searchable()->sortable(),
                TextColumn::make('slug'),
                TextColumn::make('category')
                    ->label('Kategorija')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label()),
                TextColumn::make('rules_count')->label('Pravila')->counts('rules'),
                IconColumn::make('active')->label('Aktivan')->boolean(),
            ])
            ->defaultSort('name_sr')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
