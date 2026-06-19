@extends('layouts.klinik-bunda')

@section('title', 'Artikel - PMB Sri Andayani')

@section('content')

<div class="pt-[120px] pb-section-gap px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto min-h-screen">

    <header class="text-center mb-16 mt-8">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-high text-primary mb-6 shadow-sm border border-surface-container-highest">
            <span class="material-symbols-outlined text-sm">article</span>
            <span class="font-label-md text-label-md uppercase tracking-wider font-bold">Artikel Kesehatan</span>
        </div>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6 tracking-tight">
            Artikel Pilihan untuk Ibu & Anak
        </h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed">
            Informasi medis terkini yang disusun dengan bahasa yang mudah dipahami, khusus untuk ibu hamil.
        </p>
    </header>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('klinik.artikel.index') }}" class="max-w-xl mx-auto mb-12">
        <div class="flex items-center bg-ice-blue rounded-full px-5 py-3 border border-outline-variant/30 focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all shadow-sm">
            <span class="material-symbols-outlined text-outline mr-3 text-[20px]">search</span>
            <input name="search" value="{{ request('search') }}"
                   class="bg-transparent border-none focus:ring-0 text-body-md text-on-surface w-full placeholder:text-outline/70"
                   placeholder="Cari artikel..." type="text"/>
        </div>
    </form>

    @if($articles->isEmpty())
        <div class="text-center py-24 bg-surface-container-low rounded-3xl">
            <span class="material-symbols-outlined text-6xl text-on-surface-variant/40 mb-4">auto_stories</span>
            <p class="font-headline-sm text-headline-sm text-on-surface-variant">Belum ada artikel</p>
            <p class="font-body-md text-body-md text-on-surface-variant/70 mt-2">Artikel akan segera tersedia.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
                <a href="{{ route('klinik.artikel.show', $article->slug) }}"
                   class="group bg-pure-white rounded-2xl overflow-hidden ambient-shadow flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-lg">
                    <div class="h-48 bg-surface-container-high relative overflow-hidden">
                        @if($article->gambar)
                            <img alt="{{ $article->judul }}"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                 src="{{ asset('storage/' . $article->gambar) }}"/>
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-fixed-dim to-surface-container-high">
                                <span class="material-symbols-outlined text-5xl text-primary/40">article</span>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 bg-pure-white/90 backdrop-blur-sm px-3 py-1 rounded-full font-label-md text-label-md text-primary">
                            {{ $article->kategori }}
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-headline-sm text-headline-sm text-on-surface text-[20px] mb-3 group-hover:text-primary transition-colors line-clamp-2">
                            {{ $article->judul }}
                        </h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4 flex-grow">
                            {{ strip_tags(Str::limit($article->konten, 150)) }}
                        </p>
                        <div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mt-auto">
                            <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                            <span>{{ $article->tanggal_terbit ? $article->tanggal_terbit->isoFormat('D MMM Y') : '' }}</span>
                            @if($article->penulis)
                                <span class="mx-1">·</span>
                                <span class="material-symbols-outlined text-[16px]">person</span>
                                <span>{{ $article->penulis }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $articles->links() }}
        </div>
    @endif
</div>

@endsection
