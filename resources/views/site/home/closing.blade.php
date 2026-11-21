{{-- 11 · Cierre --}}
@include('site.partials.cta', [
    'title' => st('home.closing_title', __('Contanos qué querés lograr.')),
    'text' => st('home.closing_text'),
    'image' => setting('home.closing_image'),
    'id' => 'closing',
    'whatsapp' => true,
])
