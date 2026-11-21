{!! '<' . '?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($urls as $url)
@foreach ($url['loc'] as $locale => $loc)
    <url>
        <loc>{{ $loc }}</loc>
@foreach ($url['loc'] as $altLocale => $altLoc)
        <xhtml:link rel="alternate" hreflang="{{ \App\Support\Locales::hreflang($altLocale) }}" href="{{ $altLoc }}"/>
@endforeach
@if (isset($url['loc']['es']))
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ $url['loc']['es'] }}"/>
@endif
@if (! empty($url['lastmod']))
        <lastmod>{{ $url['lastmod']->toAtomString() }}</lastmod>
@endif
        <priority>{{ $url['priority'] }}</priority>
    </url>
@endforeach
@endforeach
</urlset>
