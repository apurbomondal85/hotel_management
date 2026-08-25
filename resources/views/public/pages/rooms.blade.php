@extends('public.layouts.app')
@section('title', 'Rooms & Suites | Asteria House')
@section('content')
@include('public.sections.nav')
<main class="page-intro section-space"><div class="container"><p class="eyebrow text-accent">Stay your way</p><h1 class="font-display display-3">Rooms & suites</h1><p class="lead text-secondary" style="max-width: 560px;">Choose a room with a little more of what you came for: sunlight, quiet, space or a view.</p></div></main>
@include('public.sections.rooms')
@include('public.sections.footer')
@endsection
