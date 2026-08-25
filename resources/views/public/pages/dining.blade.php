@extends('public.layouts.app')
@section('title', 'Dining | Asteria House')
@section('content')
@include('public.sections.nav')
<main class="page-intro section-space"><div class="container"><p class="eyebrow text-accent">The Parlour</p><h1 class="font-display display-3">Good food, no occasion required.</h1><p class="lead text-secondary" style="max-width: 600px;">A neighbourhood table serving produce-led plates, local wines and a breakfast worth setting an alarm for.</p></div></main>
@include('public.sections.dining')
<section class="section-space bg-light-subtle"><div class="container"><div class="row g-5 align-items-center"><div class="col-lg-6"><img class="w-100" src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=85" alt="Beautifully set dining table"></div><div class="col-lg-5 offset-lg-1"><p class="eyebrow text-accent">Tonight's table</p><h2 class="font-display h1">Simple, seasonal, generous.</h2><p class="text-secondary">Join us for dinner from 5pm, or drop in for a long lunch on the weekend.</p><a href="mailto:table@asteria.house" class="btn btn-dark px-4 py-3">Reserve a table <i class="bi bi-arrow-up-right ms-2"></i></a></div></div></div></section>
@include('public.sections.footer')
@endsection
