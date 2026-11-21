@extends('site.layout')

@section('content')
    @include('site.home.hero')

    @foreach ($sections as $section)
        @includeIf('site.home.' . $section)
    @endforeach
@endsection
