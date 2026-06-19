@extends('layouts.klinik-bunda')

@section('title', 'Edukasi - PMB Sri Andayani')

@section('content')

<div class="pt-[80px]">

    {{-- Category Bar --}}
    @include('components.sections.category-bar')

    {{-- Articles Section --}}
    @include('components.sections.articles-dynamic')

</div>

@endsection
