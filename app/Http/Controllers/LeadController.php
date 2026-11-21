<?php

namespace App\Http\Controllers;

use App\Mail\NewLeadMail;
use App\Models\Lead;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Formulario «Contanos tu proyecto». */
class LeadController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Anti-spam: campo trampa invisible + tiempo mínimo para completar el formulario.
        if (filled($request->input('website')) || $this->tooFast($request->input('_started'))) {
            return redirect()->to(lroute('meeting') . '#formulario')->with('lead_sent', $request->input('name', ''));
        }

        // Texto con codificación inválida se limpia en lugar de romper el guardado.
        $request->merge(array_map(fn ($v) => is_string($v) ? trim(mb_scrub($v, 'UTF-8')) : $v, $request->except('_token')));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'whatsapp' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\s.-]{6,}$/'],
            'city' => ['nullable', 'string', 'max:160'],
            'space_type' => ['nullable', 'string', 'max:120'],
            'measurements' => ['nullable', 'string', 'max:120'],
            'photos_link' => ['nullable', 'url:http,https', 'max:500'],
            'goal' => ['nullable', 'string', 'max:3000'],
            'budget_range' => ['nullable', 'string', 'max:120'],
            'deadline' => ['nullable', 'string', 'max:120'],
            'source' => ['nullable', 'string', 'max:120'],
            'consent' => ['accepted'],
        ], [], [
            'name' => __('nombre'), 'email' => 'email', 'whatsapp' => 'WhatsApp', 'photos_link' => __('enlace a fotos'), 'consent' => __('consentimiento'),
        ]);

        $utm = collect($request->only(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid']))
            ->map(fn ($v) => mb_substr((string) $v, 0, 150))->filter()->all();

        $lead = Lead::create([
            ...$data,
            'consent' => true,
            'locale' => app()->getLocale(),
            'status' => 'new',
            'utm' => $utm ?: null,
            'landing_page' => mb_substr((string) $request->input('landing_page'), 0, 500) ?: null,
            'ip_hash' => hash('sha256', $request->ip() . config('app.key')),
        ]);

        // El email se envía después de responder, así la persona no espera.
        dispatch(function () use ($lead) {
            $to = setting('general.notify_email') ?: setting('general.email') ?: config('site.leads_notify') ?: config('mail.from.address');
            try {
                Mail::to($to)->send(new NewLeadMail($lead));
            } catch (Throwable $e) {
                Log::error('No se pudo enviar el aviso de consulta: ' . $e->getMessage());
            }
        })->afterResponse();

        return redirect()->to(lroute('meeting') . '#formulario')->with('lead_sent', $lead->name);
    }

    protected function tooFast(?string $started): bool
    {
        try {
            return blank($started) || (now()->timestamp - (int) decrypt($started)) < 3;
        } catch (DecryptException) {
            return true;
        }
    }
}
