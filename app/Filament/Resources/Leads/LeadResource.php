<?php

namespace App\Filament\Resources\Leads;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\Leads\Pages\EditLead;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Models\Lead;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class LeadResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = Lead::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Consultas';

    protected static ?string $navigationLabel = 'Consultas';

    protected static ?string $modelLabel = 'consulta';

    protected static ?string $pluralModelLabel = 'consultas';

    protected static ?string $slug = 'consultas';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'company', 'email', 'whatsapp'];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Lead::where('status', 'new')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->schema([
                Group::make()->columnSpan(2)->schema([
                    Section::make('Datos de la consulta')->icon(Heroicon::OutlinedUser)->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')->label('Nombre')->required(),
                            TextInput::make('company')->label('Empresa'),
                            TextInput::make('email')->label('Email')->email()->required(),
                            TextInput::make('whatsapp')->label('WhatsApp'),
                            TextInput::make('city')->label('Ciudad y país'),
                            TextInput::make('space_type')->label('Tipo de espacio'),
                            TextInput::make('measurements')->label('Medidas aproximadas'),
                            TextInput::make('photos_link')->label('Fotos del lugar')->url()
                                ->suffixAction(Action::make('open')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->url(fn ($state) => $state, true)->visible(fn ($state) => filled($state))),
                            TextInput::make('budget_range')->label('Rango de presupuesto'),
                            TextInput::make('deadline')->label('Plazo deseado'),
                            TextInput::make('source')->label('Cómo nos conoció'),
                        ]),
                        Textarea::make('goal')->label('Qué quiere lograr')->rows(4),
                    ]),
                ]),
                Group::make()->columnSpan(1)->schema([
                    Section::make('Seguimiento')->icon(Heroicon::OutlinedFunnel)->schema([
                        Select::make('status')->label('Estado')->options(Lead::STATUSES)->required()->native(false),
                        Textarea::make('notes')->label('Notas internas')->rows(6)->placeholder('Llamado el…, propuesta enviada…'),
                    ]),
                    Section::make('Origen')->icon(Heroicon::OutlinedGlobeAlt)->schema([
                        Text::make(fn (?Lead $record) => $record ? 'Recibida: ' . $record->created_at->format('d/m/Y H:i') . ' · Idioma: ' . strtoupper($record->locale) : '—'),
                        Text::make(fn (?Lead $record) => $record?->landing_page ? 'Página: ' . $record->landing_page : ''),
                        Text::make(fn (?Lead $record) => $record?->utm ? 'Campaña: ' . collect($record->utm)->map(fn ($v, $k) => "{$k}={$v}")->implode(' · ') : 'Sin datos de campaña'),
                    ])->collapsible(),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Nombre')->weight('bold')->description(fn (Lead $r) => $r->company)->searchable(['name', 'company', 'email']),
                TextColumn::make('contact')->label('Contacto')->state(fn (Lead $r) => $r->email)->description(fn (Lead $r) => $r->whatsapp)->copyable(),
                TextColumn::make('city')->label('Ciudad')->toggleable(),
                TextColumn::make('space_type')->label('Espacio')->toggleable(),
                TextColumn::make('budget_range')->label('Presupuesto')->badge()->color('gray')->toggleable(),
                SelectColumn::make('status')->label('Estado')->options(Lead::STATUSES)->selectablePlaceholder(false),
                TextColumn::make('created_at')->label('Recibida')->since()->sortable()->dateTimeTooltip('d/m/Y H:i'),
            ])
            ->filters([
                SelectFilter::make('locale')->label('Idioma')->options(['es' => 'Español', 'pt' => 'Português']),
                SelectFilter::make('budget_range')->label('Presupuesto')->options(fn () => Lead::query()->whereNotNull('budget_range')->distinct()->pluck('budget_range', 'budget_range')->all()),
            ])
            ->recordActions([
                Action::make('whatsapp')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleOvalLeft)->color('success')
                    ->url(fn (Lead $r) => $r->whatsappUrl(), true)->visible(fn (Lead $r) => (bool) $r->whatsappUrl()),
                Action::make('email')->label('Email')->icon(Heroicon::OutlinedEnvelope)->color('gray')
                    ->url(fn (Lead $r) => 'mailto:' . $r->email . '?subject=' . rawurlencode('Tu consulta en Asylum Murales')),
                EditAction::make()->label('Abrir'),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading('Todavía no hay consultas')
            ->emptyStateDescription('Cuando alguien complete «Contanos tu proyecto», aparece acá y te llega un email.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLeads::route('/'),
            'edit' => EditLead::route('/{record}/edit'),
        ];
    }
}
