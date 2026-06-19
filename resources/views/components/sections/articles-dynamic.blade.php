@php
    use Illuminate\Support\Str;
@endphp

<section class="w-full max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">
    <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-6">
        <div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-2">Artikel Pilihan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">Informasi medis terkini yang disusun dengan bahasa yang mudah dipahami, khusus untuk ibu hamil.</p>
        </div>
        <a href="{{ route('klinik.artikel.index') }}"
           class="flex items-center gap-2 text-primary font-label-lg text-label-lg hover:text-secondary transition-colors">
            Lihat Semua
            <span class="material-symbols-outlined text-[18px]">arrow_right_alt</span>
        </a>
    </div>

    @if($articles->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($articles as $article)
                <a href="{{ route('klinik.artikel.show', $article->slug) }}"
                   class="group bg-pure-white rounded-2xl overflow-hidden ambient-shadow flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-lg">
                    <div class="h-44 bg-surface-container-high relative overflow-hidden">
                        @if($article->gambar)
                            <img alt="{{ $article->judul }}"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                 src="{{ asset('storage/' . $article->gambar) }}"/>
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-fixed-dim to-surface-container-high">
                                <span class="material-symbols-outlined text-4xl text-primary/40">article</span>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3 bg-pure-white/90 backdrop-blur-sm px-2.5 py-0.5 rounded-full font-label-md text-label-md text-primary">
                            {{ $article->kategori }}
                        </div>
                    </div>
                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="font-headline-sm text-headline-sm text-on-surface text-[18px] mb-2 group-hover:text-primary transition-colors line-clamp-2">
                            {{ $article->judul }}
                        </h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-3 text-[13px] flex-grow">
                            {{ strip_tags(Str::limit($article->konten, 120)) }}
                        </p>
                        <div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[14px]">calendar_month</span>
                            <span>{{ $article->tanggal_terbit ? $article->tanggal_terbit->isoFormat('D MMM Y') : '' }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-surface-container-low rounded-3xl">
            <span class="material-symbols-outlined text-5xl text-on-surface-variant/40 mb-4">auto_stories</span>
            <p class="font-headline-sm text-headline-sm text-on-surface-variant">Belum ada artikel</p>
            <p class="font-body-md text-body-md text-on-surface-variant/70 mt-2">Artikel akan segera tersedia.</p>
        </div>
    @endif
</section>
