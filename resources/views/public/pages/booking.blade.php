@extends('public.layouts.app')
@section('title', 'Book Your Stay | Asteria House')
@section('content')
@include('public.sections.nav')
<main class="page-intro section-space"><div class="container"><p class="eyebrow text-accent">Your next chapter</p><h1 class="font-display display-3">Book your stay.</h1><p class="lead text-secondary mb-5" style="max-width: 560px;">Choose your dates and we will show you what is available.</p>@include('public.sections.booking')</div></main>
@include('public.sections.footer')
@endsection
