<?php

namespace App\Filament\Resources\JurisdictionRules\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LegalActsRelationManager extends RelationManager
{
    protected static string $relationship = 'legalActs';

    protected static ?string $title = 'Pravni osnov (akti)';

    public function form(Schema $schema): Schema
    {
        // Pivot fields only — the act itself is edited in its own resource.
        return $schema->components([
            TextInput::make('article')->label('Član (npr. "čl. 12 st. 2")'),
            Textarea::make('excerpt')->label('Citat odredbe')->rows(3),
            Textarea::make('note')->label('Napomena o relevantnosti')->rows(2),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->allowDuplicates() // same act, different član — pivot has its own id
            ->columns([
                TextColumn::make('name')->label('Akt')->wrap(),
                TextColumn::make('type')
                    ->label('Vrsta')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label()),
                TextColumn::make('article')->label('Član')->placeholder('—'),
                TextColumn::make('excerpt')->label('Citat')->limit(40)->placeholder('—'),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Zakači akt')
                    ->preloadRecordSelect()
                    ->schema(fn (AttachAction $action) => [
                        $action->getRecordSelect(),
                        TextInput::make('article')->label('Član (npr. "čl. 12 st. 2")'),
                        Textarea::make('excerpt')->label('Citat odredbe')->rows(3),
                        Textarea::make('note')->label('Napomena o relevantnosti')->rows(2),
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DetachAction::make(),
            ]);
    }
}
