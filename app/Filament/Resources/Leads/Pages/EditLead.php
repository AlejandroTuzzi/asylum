<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Filament\Resources\Leads\LeadResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditLead extends EditRecord
{
    protected static string $resource = LeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('whatsapp')->label('Escribir por WhatsApp')->icon(Heroicon::OutlinedChatBubbleOvalLeft)->color('success')
                ->url(fn () => $this->record->whatsappUrl(), true)->visible(fn () => (bool) $this->record->whatsappUrl()),
            Action::make('email')->label('Responder por email')->icon(Heroicon::OutlinedEnvelope)->color('gray')
                ->url(fn () => 'mailto:' . $this->record->email),
            DeleteAction::make(),
        ];
    }
}
