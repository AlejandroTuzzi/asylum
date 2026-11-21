<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Consultas que llegan por el formulario «Contanos tu proyecto». */
class Lead extends Model
{
    public const STATUSES = [
        'new' => 'Nueva',
        'contacted' => 'Contactada',
        'meeting' => 'Reunión agendada',
        'proposal' => 'Propuesta enviada',
        'won' => 'Ganada',
        'lost' => 'Perdida',
    ];

    public const STATUS_COLORS = [
        'new' => 'danger',
        'contacted' => 'warning',
        'meeting' => 'info',
        'proposal' => 'primary',
        'won' => 'success',
        'lost' => 'gray',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'consent' => 'boolean',
            'utm' => 'array',
        ];
    }

    public function whatsappUrl(): ?string
    {
        $number = preg_replace('/\D+/', '', (string) $this->whatsapp);

        return $number ? 'https://wa.me/' . $number : null;
    }
}
