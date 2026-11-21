<!doctype html>
<html lang="es">
<body style="margin:0;padding:24px;background:#f4f1ec;font-family:Helvetica,Arial,sans-serif;color:#141210">
<table role="presentation" width="100%" style="max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden">
    <tr><td style="padding:24px 28px;background:#141210;color:#fff">
        <div style="font-size:12px;letter-spacing:.12em;text-transform:uppercase;opacity:.7">Asylum Murales · nueva consulta</div>
        <div style="font-size:22px;font-weight:700;margin-top:6px">{{ $lead->name }}@if($lead->company) · {{ $lead->company }}@endif</div>
    </td></tr>
    <tr><td style="padding:24px 28px">
        <table role="presentation" width="100%" style="font-size:14px;line-height:1.5">
            @foreach ([
                'Email' => $lead->email,
                'WhatsApp' => $lead->whatsapp,
                'Ciudad' => $lead->city,
                'Tipo de espacio' => $lead->space_type,
                'Medidas' => $lead->measurements,
                'Fotos' => $lead->photos_link,
                'Presupuesto' => $lead->budget_range,
                'Plazo' => $lead->deadline,
                'Nos conoció por' => $lead->source,
                'Idioma' => strtoupper($lead->locale),
            ] as $label => $value)
                @if (filled($value))
                    <tr>
                        <td style="padding:6px 0;color:#6b655d;width:40%;vertical-align:top">{{ $label }}</td>
                        <td style="padding:6px 0;font-weight:600">{{ $value }}</td>
                    </tr>
                @endif
            @endforeach
        </table>
        @if ($lead->goal)
            <div style="margin-top:16px;padding:14px 16px;background:#f4f1ec;border-radius:10px;font-size:14px;line-height:1.55">
                <div style="color:#6b655d;font-size:12px;margin-bottom:4px">Qué quiere lograr</div>
                {!! nl2br(e($lead->goal)) !!}
            </div>
        @endif
        <div style="margin-top:22px">
            <a href="{{ $adminUrl }}" style="display:inline-block;background:#e8452c;color:#fff;text-decoration:none;padding:12px 20px;border-radius:999px;font-weight:700;font-size:14px">Abrir en el back office</a>
            @if ($lead->whatsappUrl())
                <a href="{{ $lead->whatsappUrl() }}" style="display:inline-block;margin-left:8px;color:#141210;font-weight:700;font-size:14px">Escribir por WhatsApp →</a>
            @endif
        </div>
    </td></tr>
</table>
<p style="text-align:center;font-size:12px;color:#6b655d">Respondé este email para contestarle directamente.</p>
</body>
</html>
