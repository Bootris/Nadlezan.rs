<?php

namespace App\Filament\Resources\JurisdictionRules\Tables;

use App\Enums\Confidence;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JurisdictionRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('objectType.name_sr')->label('Tip objekta')->searchable()->sortable(),
                TextColumn::make('institution.short_name')->label('Institucija')->searchable()->sortable(),
                TextColumn::make('zone.name')->label('Zona')->placeholder('ceo grad'),
                TextColumn::make('street.name')->label('Ulica')->placeholder('—'),
                TextColumn::make('confidence')
                    ->label('Pouzdanost')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label())
                    ->color(fn ($state) => match ($state) {
                        Confidence::VerifiedLegal => 'success',
                        Confidence::VerifiedPractice => 'info',
                        Confidence::Unverified => 'warning',
                    }),
                TextColumn::make('priority')->label('Prioritet')->sortable(),
                TextColumn::make('legal_source_ref')->label('Akt')->limit(30)->placeholder('—'),
                IconColumn::make('active')->label('Aktivno')->boolean(),
            ])
            ->filters([
                SelectFilter::make('confidence')
                    ->label('Pouzdanost')
                    ->options(collect(Confidence::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
                SelectFilter::make('institution_id')
                    ->label('Institucija')
                    ->relationship('institution', 'name'),
                SelectFilter::make('object_type_id')
                    ->label('Tip objekta')
                    ->relationship('objectType', 'name_sr'),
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
