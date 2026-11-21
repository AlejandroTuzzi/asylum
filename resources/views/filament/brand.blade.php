@php($logo = setting('general.logo'))
@if ($logo)
    <img src="{{ media_url($logo) }}" alt="Asylum Murales" style="height: 2rem; width: auto" class="am-brand-logo">
@else
    <span class="am-brand"><strong>ASYLUM</strong><span>murales</span></span>
@endif
