@extends('layouts.klinik-bunda')

@section('title', 'Lokasi - PMB Sri Andayani')

@push('styles')
<style>
    .glass-panel {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
</style>
@endpush

@section('content')

<div class="pt-[88px] min-h-screen flex flex-col bg-surface">

    {{-- Hero Section --}}
    <section class="w-full px-margin-mobile md:px-margin-desktop py-12 md:py-20 flex flex-col items-center text-center relative overflow-hidden">
        <div class="relative z-10 max-w-3xl w-full flex flex-col items-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary-container text-on-primary-container mb-6 shadow-sm">
                <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">location_on</span>
            </div>
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6">Lokasi Klinik Kami</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-2xl">
                Temukan fasilitas kesehatan PMB Sri Andayani terdekat. Kami hadir untuk memberikan layanan kesehatan ibu dan anak terbaik.
            </p>
        </div>
    </section>

    {{-- Clinic Location Card --}}
    <section class="w-full px-margin-mobile md:px-margin-desktop py-8 bg-surface">
        <div class="max-w-5xl mx-auto">
            @include('components.cards.clinic-card', $clinic)
        </div>
    </section>

    {{-- Map Section --}}
    <section class="w-full px-margin-mobile md:px-margin-desktop pb-8 relative bg-surface">
        <div class="max-w-7xl mx-auto">
            <div class="w-full h-[400px] md:h-[500px] rounded-[2rem] md:rounded-[3rem] overflow-hidden shadow-[0_8px_30px_rgb(43,91,132,0.12)]">
                <iframe src="https://maps.google.com/maps?q=-8.064557369646494,112.61229963080196&z=15&output=embed" class="w-full h-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    {{-- Info & Hubungi Kami --}}
    <section class="w-full px-margin-mobile md:px-margin-desktop pb-section-gap bg-surface">
        <div class="max-w-3xl mx-auto bg-surface-container p-6 md:p-8 rounded-3xl shadow-sm border border-outline-variant flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center text-center md:text-left flex-col md:flex-row">
                <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center mb-4 md:mb-0 md:mr-4 shrink-0 shadow-sm">
                    <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">local_hospital</span>
                </div>
                <div>
                    <p class="font-bold text-lg text-primary">PMB Sri Andayani</p>
                    <p class="font-body-md text-on-surface-variant">Jl. Simpang Golek, Karangduren, Pakisaji, Malang</p>
                    <p class="font-body-md text-on-surface-variant"><strong>Jam Praktek:</strong> 07.00 - 21.00 WIB</p>
                    <p class="font-body-md text-on-surface-variant"><strong>Telp:</strong> 0813-3318-18260</p>
                </div>
            </div>
            
            <a href="https://wa.me/6281331818260?text=Halo%20PMB%20Sri%20Andayani%2C%20saya%20ingin%20konsultasi." 
               target="_blank" rel="noopener noreferrer"
               class="w-full md:w-auto text-center px-8 py-3.5 rounded-full bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container hover:text-on-primary-container transition-all shadow-md flex items-center justify-center shrink-0 min-h-[48px]">
                <span class="material-symbols-outlined mr-2">chat</span> Hubungi via WhatsApp
            </a>
        </div>
    </section>
</div>

@endsection