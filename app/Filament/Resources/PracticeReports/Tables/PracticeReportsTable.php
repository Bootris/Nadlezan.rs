<?php

namespace App\Filament\Resources\PracticeReports\Tables;

use App\Enums\PracticeReportStatus;
use App\Models\PracticeReport;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PracticeReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Primljeno')->dateTime('d.m.Y. H:i')->sortable(),
                TextColumn::make('objectType.name_sr')->label('Tip objekta')->sortable(),
                TextColumn::make('address')->label('Adresa')->limit(30)->placeholder('—'),
                TextColumn::make('steps')
                    ->label('Koraci')
                    ->formatStateUsing(fn ($state, PracticeReport $record) => count($record->steps ?? [])),
                TextColumn::make('institution.short_name')->label('Rešio')->placeholder('—'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label())
                    ->color(fn ($state) => match ($state) {
                        PracticeReportStatus::Pending => 'warning',
                        PracticeReportStatus::Approved => 'success',
                        PracticeReportStatus::Rejected => 'danger',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(PracticeReportStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                    ->default(PracticeReportStatus::Pending->value),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Odobri')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PracticeReport $record) => $record->status !== PracticeReportStatus::Approved)
                    ->schema([
                        Select::make('institution_id')
                            ->label('Ko je na kraju rešio / prihvatio nadležnost?')
                            ->relationship('institution', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])
                    ->action(function (PracticeReport $record, array $data) {
                        $record->update([
                            'status' => PracticeReportStatus::Approved->value,
                            'institution_id' => $data['institution_id'],
                        ]);
                    }),
                Action::make('reject')
                    ->label('Odbij')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (PracticeReport $record) => $record->status === PracticeReportStatus::Pending)
                    ->schema([
                        Textarea::make('moderation_note')->label('Razlog (interno)')->rows(2),
                    ])
                    ->action(function (PracticeReport $record, array $data) {
                        $record->update([
                            'status' => PracticeReportStatus::Rejected->value,
                            'moderation_note' => $data['moderation_note'] ?? null,
                        ]);
                    }),
                EditAction::make(),
            ]);
    }
}
