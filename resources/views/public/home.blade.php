@extends('public.layouts.app')

@section('title', 'Asteria House | Stay beautifully')

@section('content')
    @include('public.sections.nav')
    @include('public.sections.hero')
    @include('public.sections.booking')
    @include('public.sections.rooms')
    @include('public.sections.experience')
    @include('public.sections.dining')
    @include('public.sections.footer')
@endsection
