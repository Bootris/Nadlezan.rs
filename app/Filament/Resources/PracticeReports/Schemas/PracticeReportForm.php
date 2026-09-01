<?php

namespace App\Filament\Resources\PracticeReports\Schemas;

use App\Enums\PracticeReportStatus;
use App\Models\PracticeReport;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class PracticeReportForm
{
    public const OUTCOMES = [
        'resili' => 'Rešili problem',
        'uputili_dalje' => 'Uputili na drugu instituciju',
        'odbili' => 'Odbili nadležnost',
        'bez_odgovora' => 'Bez odgovora',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('object_type_id')
                    ->label('Tip objekta')
                    ->relationship('objectType', 'name_sr')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('address')->label('Adresa / lokacija'),
                Select::make('street_id')
                    ->label('Ulica (iz registra)')
                    ->relationship('street', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('zone_id')
                    ->label('Zona')
                    ->relationship('zone', 'name')
                    ->preload(),
                Textarea::make('description')
                    ->label('Opis iskustva (javno vidljiv posle odobrenja — ukloni lične podatke!)')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),
                Repeater::make('steps')
                    ->label('Lanac prebacivanja — kome se građanin javio i šta se desilo')
                    ->schema([
                        TextInput::make('institution_name')->label('Institucija')->required(),
                        Select::make('outcome')
                            ->label('Ishod')
                            ->options(self::OUTCOMES)
                            ->required(),
                        TextInput::make('note')->label('Napomena'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Moderacija')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options(collect(PracticeReportStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->required(),
                        Select::make('institution_id')
                            ->label('Ko je na kraju rešio / prihvatio (ulazi u "nadležnost iz prakse")')
                            ->relationship('institution', 'name')
                            ->searchable()
                            ->preload(),
                        Textarea::make('moderation_note')->label('Beleška moderatora (interno)')->rows(2),
                    ]),
                Section::make('Podnosilac i dokazi (interno — ne prikazuje se javno)')
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('reporter_name')->label('Ime'),
                        TextInput::make('reporter_contact')->label('Kontakt'),
                        Placeholder::make('evidence')
                            ->label('Dokazi')
                            ->content(function (?PracticeReport $record): HtmlString {
                                $paths = $record?->evidence_paths ?? [];

                                if (empty($paths)) {
                                    return new HtmlString('—');
                                }

                                $links = collect($paths)->map(fn ($path, $i) => sprintf(
                                    '<a href="%s" target="_blank" style="text-decoration: underline">Dokaz %d (%s)</a>',
                                    e(route('admin.practice-evidence', ['report' => $record->id, 'index' => $i])),
                                    $i + 1,
                                    e(pathinfo($path, PATHINFO_EXTENSION)),
                                ));

                                return new HtmlString($links->implode(' · '));
                            }),
                    ]),
            ]);
    }
}
