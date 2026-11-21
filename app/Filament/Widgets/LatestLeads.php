<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestLeads extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Últimas consultas';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Lead::query()->latest()->limit(6))
            ->paginated(false)
            ->columns([
                TextColumn::make('name')->label('Nombre')->weight('bold')->description(fn (Lead $r) => $r->company),
                TextColumn::make('city')->label('Ciudad'),
                TextColumn::make('space_type')->label('Espacio'),
                TextColumn::make('budget_range')->label('Presupuesto')->badge()->color('gray'),
                SelectColumn::make('status')->label('Estado')->options(Lead::STATUSES)->selectablePlaceholder(false),
                TextColumn::make('created_at')->label('Recibida')->since(),
            ])
            ->recordActions([
                Action::make('whatsapp')->label('')->icon('heroicon-o-chat-bubble-oval-left')->color('success')->tooltip('WhatsApp')
                    ->url(fn (Lead $r) => $r->whatsappUrl(), true)->visible(fn (Lead $r) => (bool) $r->whatsappUrl()),
                Action::make('open')->label('Abrir')->url(fn (Lead $r) => LeadResource::getUrl('edit', ['record' => $r])),
            ])
            ->emptyStateHeading('Todavía no hay consultas')
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
