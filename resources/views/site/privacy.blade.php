@extends('site.layout')

@section('content')
    @include('site.partials.page-header', ['title' => __('Privacidad')])
    <section class="pb-24">
        <div class="container-site max-w-3xl">
            <div class="prose-site">{!! st('legal.privacy') !!}</div>
        </div>
    </section>
@endsection
