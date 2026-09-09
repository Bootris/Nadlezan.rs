<?php

namespace App\Filament\Resources\PracticeReports;

use App\Enums\PracticeReportStatus;
use App\Filament\Resources\PracticeReports\Pages\EditPracticeReport;
use App\Filament\Resources\PracticeReports\Pages\ListPracticeReports;
use App\Filament\Resources\PracticeReports\Schemas\PracticeReportForm;
use App\Filament\Resources\PracticeReports\Tables\PracticeReportsTable;
use App\Models\PracticeReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PracticeReportResource extends Resource
{
    protected static ?string $model = PracticeReport::class;

    protected static ?string $modelLabel = 'Prijava iz prakse';

    protected static ?string $pluralModelLabel = 'Prijave iz prakse';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|\UnitEnum|null $navigationGroup = 'Nadzor';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $pending = PracticeReport::query()
            ->where('status', PracticeReportStatus::Pending->value)
            ->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function form(Schema $schema): Schema
    {
        return PracticeReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PracticeReportsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPracticeReports::route('/'),
            'edit' => EditPracticeReport::route('/{record}/edit'),
        ];
    }
}
