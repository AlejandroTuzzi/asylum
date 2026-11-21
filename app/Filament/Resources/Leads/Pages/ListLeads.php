<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListLeads extends ListRecords
{
    protected static string $resource = LeadResource::class;

    public function getSubheading(): ?string
    {
        return 'Cambiá el estado directamente en la tabla para seguir cada consulta hasta la propuesta.';
    }

    public function getTabs(): array
    {
        $counts = Lead::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        $tabs = ['all' => Tab::make('Todas')->badge(Lead::count())];

        foreach (Lead::STATUSES as $key => $label) {
            $tabs[$key] = Tab::make($label)
                ->badge($counts[$key] ?? null)
                ->badgeColor(Lead::STATUS_COLORS[$key])
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', $key));
        }

        return $tabs;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Exportar CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(function (): StreamedResponse {
                    return response()->streamDownload(function () {
                        $out = fopen('php://output', 'w');
                        fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel lea los acentos
                        fputcsv($out, ['Fecha', 'Nombre', 'Empresa', 'Email', 'WhatsApp', 'Ciudad', 'Espacio', 'Medidas', 'Fotos', 'Objetivo', 'Presupuesto', 'Plazo', 'Origen', 'Estado', 'Idioma', 'Notas'], ';');
                        Lead::query()->orderByDesc('created_at')->each(function (Lead $l) use ($out) {
                            fputcsv($out, [
                                $l->created_at->format('Y-m-d H:i'), $l->name, $l->company, $l->email, $l->whatsapp, $l->city,
                                $l->space_type, $l->measurements, $l->photos_link, $l->goal, $l->budget_range, $l->deadline,
                                $l->source, Lead::STATUSES[$l->status] ?? $l->status, $l->locale, $l->notes,
                            ], ';');
                        });
                        fclose($out);
                    }, 'consultas-asylum-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
                }),
        ];
    }
}
