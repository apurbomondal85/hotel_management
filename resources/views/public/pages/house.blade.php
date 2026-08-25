@extends('public.layouts.app')
@section('title', 'The House | Asteria House')
@section('content')
@include('public.sections.nav')
<main class="page-intro section-space"><div class="container"><p class="eyebrow text-accent">The Asteria feeling</p><h1 class="font-display display-3">A house with a pulse.</h1><p class="lead text-secondary" style="max-width: 600px;">A living room for the neighbourhood, a soft landing for travellers, and a team who remembers how you take your coffee.</p></div></main>
@include('public.sections.experience')
<section class="section-space"><div class="container"><div class="row g-4"><div class="col-md-4"><h2 class="font-display h2">Arrive curious</h2><p class="text-secondary">Our team knows the hidden bakeries, late galleries and best corners of the city.</p></div><div class="col-md-4"><h2 class="font-display h2">Stay present</h2><p class="text-secondary">Quiet rooms, generous baths and spaces designed to put your phone down.</p></div><div class="col-md-4"><h2 class="font-display h2">Leave lighter</h2><p class="text-secondary">A slower breakfast and a better night's sleep make a surprisingly good itinerary.</p></div></div></div></section>
@include('public.sections.footer')
@endsection
