<?php

namespace App\Filament\Resources\LegalActs\Tables;

use App\Enums\LegalActType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LegalActsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Naziv')->searchable()->sortable()->wrap(),
                TextColumn::make('type')
                    ->label('Vrsta')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label()),
                TextColumn::make('gazette_ref')->label('Glasilo')->limit(40)->placeholder('—'),
                TextColumn::make('jurisdiction_rules_count')
                    ->label('Pravila')
                    ->counts('jurisdictionRules')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Vrsta')
                    ->options(collect(LegalActType::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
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
