@extends('layouts.klinik-bunda')

@section('title', 'Tanya Jawab - PMB Sri Andayani')

@push('styles')
<style>
    .accordion-content {
        transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out, padding 0.3s ease-in-out;
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        padding-top: 0;
        padding-bottom: 0;
    }
    .accordion-item.active .accordion-content {
        max-height: 500px;
        opacity: 1;
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
    .accordion-item.active .chevron-icon {
        transform: rotate(180deg);
    }
    .chevron-icon {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
@endpush

@section('content')

<div class="pt-[120px] pb-section-gap px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto min-h-screen">

    {{-- Page Header --}}
    <header class="text-center mb-16 mt-8">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-high text-primary mb-6 shadow-sm border border-surface-container-highest">
            <span class="material-symbols-outlined text-sm">quiz</span>
            <span class="font-label-md text-label-md uppercase tracking-wider font-bold">FAQ Populer</span>
        </div>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6 tracking-tight">
            Tanya Jawab Seputar Kehamilan
        </h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed">
            Temukan jawaban atas pertanyaan umum tentang kesehatan ibu dan anak, disusun oleh tim medis profesional kami.
        </p>
    </header>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="mb-8 mx-auto max-w-3xl">
        <div class="bg-green-50 border border-green-200 rounded-2xl px-6 py-4 flex items-center gap-3">
            <span class="material-symbols-outlined text-green-600" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            <p class="text-green-800 font-body-md text-body-md">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    {{-- FAQ Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

        {{-- Left Column: Accordions --}}
        <div class="lg:col-span-7 space-y-4">

            @forelse ($faqs as $faq)
                @include('components.faq.accordion-item', [
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                ])
            @empty
                <div class="text-center py-16 bg-surface-container-low rounded-3xl">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant/40 mb-4">forum</span>
                    <p class="font-headline-sm text-headline-sm text-on-surface-variant">Belum ada pertanyaan yang dijawab</p>
                    <p class="font-body-md text-body-md text-on-surface-variant/70 mt-2">Kirim pertanyaan Anda melalui form di samping!</p>
                </div>
            @endforelse

        </div>

        {{-- Right Column: Ask Question Form --}}
        <div class="lg:col-span-5 mt-8 lg:mt-0">
            @include('components.faq.consultation-card')
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/faq-accordion.js') }}"></script>
@endpush
