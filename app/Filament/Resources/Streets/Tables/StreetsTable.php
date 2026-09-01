<?php

namespace App\Filament\Resources\Streets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StreetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Naziv')->searchable()->sortable(),
                TextColumn::make('aliases')
                    ->label('Drugi nazivi')
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->placeholder('—')
                    ->wrap(),
                TextColumn::make('zone.name')->label('Zona')->placeholder('—'),
                TextColumn::make('jurisdiction_rules_count')
                    ->label('Pravila')
                    ->counts('jurisdictionRules')
                    ->sortable(),
                IconColumn::make('active')->label('Aktivno')->boolean(),
            ])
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
