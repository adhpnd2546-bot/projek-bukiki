@extends('layouts.klinik-bunda')

@section('title', $article->judul . ' - PMB Sri Andayani')

@section('content')
<div class="pt-24 pb-12 px-6 max-w-4xl mx-auto min-h-screen">
    
    <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
        <a href="{{ url('/klinik') }}" class="hover:text-primary">Beranda</a>
        <span>&gt;</span>
        <a href="{{ url('/klinik/artikel') }}" class="hover:text-primary">Artikel</a>
        <span>&gt;</span>
        <span class="truncate">{{ $article->judul }}</span>
    </div>

    <span class="inline-block bg-blue-100 text-[#09436b] text-xs font-bold px-3 py-1 rounded-full mb-4">
        {{ $article->kategori ?? 'Edukasi' }}
    </span>
    <h1 class="text-3xl md:text-4xl font-bold text-[#09436b] leading-tight mb-6">
        {{ $article->judul }}
    </h1>

    <div class="flex flex-wrap items-center gap-6 text-sm text-slate-500 mb-8 border-b border-slate-200/60 pb-6">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">person</span> {{ $article->penulis ?? 'Tim Peneliti' }}
        </div>
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">calendar_month</span> 
            {{ $article->tanggal_terbit ? \Carbon\Carbon::parse($article->tanggal_terbit)->format('d F Y') : 'Date' }}
        </div>
    </div>

    <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-slate-100 space-y-6 leading-relaxed text-slate-700">
        <div>{!! $article->konten !!}</div>

        @if($article->sumber)
            <div class="pt-6 border-t border-slate-100 flex flex-wrap gap-4">
                @if(filter_var($article->sumber, FILTER_VALIDATE_URL))
                    <a href="{{ $article->sumber }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-[#09436b] text-white font-bold py-3 px-6 rounded-2xl hover:bg-[#2b5b84] transition-all">
                        <span class="material-symbols-outlined">open_in_new</span> Baca Sumber Asli
                    </a>
                @else
                    <div class="text-sm text-slate-500">
                        <span class="font-semibold">Sumber:</span> {{ $article->sumber }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    <section class="mt-16 pt-12 border-t border-slate-200">
        <h3 class="text-2xl font-bold text-[#09436b] mb-8">Artikel Edukasi Lainnya</h3>
        <div class="grid md:grid-cols-3 gap-6">
            @forelse($recent ?? [] as $related)
                <a href="{{ route('klinik.artikel.show', $related->slug) }}" class="group bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl transition-all">
                    <h4 class="font-bold text-[#09436b] group-hover:text-blue-700 leading-snug mb-3">{{ $related->judul }}</h4>
                    <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($related->tanggal_terbit)->format('d F Y') }}</p>
                </a>
            @empty
                <p class="text-slate-500 italic">Belum ada artikel lainnya.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-16 bg-[#09436b] rounded-3xl p-10 md:p-12 text-center text-white shadow-2xl">
        <h3 class="text-2xl md:text-3xl font-bold mb-4">Butuh Konsultasi Lanjut?</h3>
        <p class="mb-8 opacity-90 max-w-lg mx-auto">Konsultasikan kondisi Anda secara personal dengan bidan kami.</p>
        <a href="https://wa.me/6281331818260?text=Halo%20PMB%20Sri%20Andayani%2C%20saya%20ingin%20konsultasi." target="_blank" 
           class="inline-flex items-center gap-3 bg-[#ffddb8] text-[#2a1700] px-8 py-4 rounded-full font-bold text-lg hover:bg-[#ffa515] transition-all">
            <span class="material-symbols-outlined">chat</span> Chat Bidan Sekarang
        </a>
    </section>
</div>
@endsection