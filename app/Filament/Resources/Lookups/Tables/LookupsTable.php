<?php

namespace App\Filament\Resources\Lookups\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LookupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Vreme')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('input_type')->label('Unos')->badge(),
                TextColumn::make('raw_input')->label('Upit')->limit(40)->wrap(),
                TextColumn::make('resolvedObjectType.name_sr')->label('Tip')->placeholder('—'),
                TextColumn::make('resolvedRule.institution.short_name')->label('Institucija')->placeholder('bez pravila'),
                IconColumn::make('used_ai')->label('AI')->boolean(),
                TextColumn::make('feedback')
                    ->badge()
                    ->placeholder('—')
                    ->color(fn ($state) => $state === 'correct' ? 'success' : 'danger'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('feedback')->options(['correct' => '👍 Tačno', 'wrong' => '👎 Pogrešno']),
                TernaryFilter::make('used_ai')->label('Korišćen AI'),
            ]);
    }
}
