<?php

namespace App\Filament\Resources\Conflicts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ConflictsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('objectType.name_sr')->label('Tip objekta')->sortable(),
                TextColumn::make('zone.name')->label('Zona')->placeholder('ceo grad'),
                TextColumn::make('description')->label('Opis')->limit(60)->wrap(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === 'open' ? 'Otvoren' : 'Rešen')
                    ->color(fn ($state) => $state === 'open' ? 'danger' : 'success'),
            ])
            ->filters([
                SelectFilter::make('status')->options(['open' => 'Otvoren', 'resolved' => 'Rešen']),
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
