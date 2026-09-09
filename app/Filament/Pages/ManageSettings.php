<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Tekst sajta koji se menja bez deploy-a: identitet, futer, kontakt, pravna
 * napomena i podrazumevani SEO. Vrednosti idu u `settings` tabelu, a frontend
 * ih dobija preko Inertia share-a.
 */
class ManageSettings extends Page
{
    protected string $view = 'filament.pages.manage-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 21;

    protected static ?string $navigationLabel = 'Podešavanja sajta';

    protected static ?string $title = 'Podešavanja sajta';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /** Podešavanja menja samo administrator. */
    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(Setting::allCached());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Podešavanja')
                    ->columnSpanFull()
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Sajt')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                Section::make('Identitet')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('site_name')
                                            ->label('Naziv sajta')
                                            ->required()
                                            ->helperText('Prikazuje se u naslovu strane i u admin panelu.'),
                                        TextInput::make('tagline')
                                            ->label('Slogan')
                                            ->helperText('Npr. „ko je bre nadležan?!“.'),
                                        TextInput::make('pilot_city')
                                            ->label('Grad koji je pokriven')
                                            ->helperText('Pilot grad iz futera, npr. Niš.'),
                                        TextInput::make('project_owner')
                                            ->label('Nosilac projekta')
                                            ->helperText('Npr. „građanski projekat“ ili naziv organizacije.'),
                                    ]),
                                Section::make('Futer')
                                    ->components([
                                        Textarea::make('footer_note')
                                            ->label('Napomena u futeru')
                                            ->rows(2)
                                            ->helperText('Kratak red ispod sadržaja. Ako je prazno, koristi se podrazumevani tekst.'),
                                    ]),
                            ]),

                        Tab::make('Kontakt i mreže')
                            ->icon(Heroicon::OutlinedEnvelope)
                            ->schema([
                                Section::make('Kontakt')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('contact_email')->label('Imejl za kontakt')->email(),
                                        TextInput::make('contact_phone')->label('Telefon')->tel(),
                                    ]),
                                Section::make('Društvene mreže')
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('instagram')->label('Instagram')->url(),
                                        TextInput::make('facebook')->label('Facebook')->url(),
                                        TextInput::make('twitter')->label('X / Twitter')->url(),
                                        TextInput::make('github')->label('GitHub')->url(),
                                    ]),
                            ]),

                        Tab::make('Pravno')
                            ->icon(Heroicon::OutlinedScale)
                            ->schema([
                                Section::make('Napomene uz odgovore')
                                    ->components([
                                        Textarea::make('disclaimer_note')
                                            ->label('Kratka napomena u futeru')
                                            ->rows(2)
                                            ->helperText('Rečenica uz link ka disclaimer strani.'),
                                        Textarea::make('unverified_note')
                                            ->label('Objašnjenje oznake „neprovereno“')
                                            ->rows(3),
                                    ]),
                            ]),

                        Tab::make('SEO')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->schema([
                                Section::make('Podrazumevani meta podaci')
                                    ->components([
                                        TextInput::make('seo_title')
                                            ->label('Naslov u pretraživačima')
                                            ->helperText('Ako je prazno, koristi se naziv sajta.'),
                                        Textarea::make('seo_description')
                                            ->label('Opis sajta')
                                            ->rows(3)
                                            ->maxLength(300),
                                    ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Podešavanja sačuvana')
            ->success()
            ->send();
    }
}
