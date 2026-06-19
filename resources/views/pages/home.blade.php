@extends('layouts.klinik-bunda')

@section('title', 'PMB Sri Andayani - Edukasi Kesehatan Ibu & Anak')

@push('styles')
<style>
    .hero-bg {
        background: linear-gradient(135deg, #cfe5ff 0%, #dee8ff 100%);
    }
    .cta-bg {
        background: linear-gradient(135deg, #26406d 0%, #09436b 100%);
    }
</style>
@endpush

@section('content')

<div class="pt-[68px]">

    {{-- Hero Section --}}
    @include('components.sections.hero')

    {{-- Kesehatan & Gizi Section --}}
    @include('components.sections.health-nutrition')

    {{-- Education / Articles Section --}}
    @include('components.sections.articles-dynamic')

    {{-- Q&A Section --}}
    @include('components.sections.home-qa')

    {{-- CTA Section --}}
    @include('components.sections.cta-consultation')

</div>

@endsection
