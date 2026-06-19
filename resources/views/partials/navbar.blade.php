<nav class="bg-pure-white/80 dark:bg-surface-container/80 backdrop-blur-md shadow-sm fixed top-0 w-full z-50">
    <div class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4 w-full max-w-7xl mx-auto">
        <a class="font-headline-md text-headline-md text-primary dark:text-primary-fixed-dim font-bold flex items-center gap-3" href="{{ route('klinik.home') }}">
            <img src="{{ asset('assets/images/desain tanpa judul.png') }}" alt="Logo" style="height:52px;width:auto"/>
            <span style="font-size:18px">PMB Sri Andayani</span>
        </a>
        {{-- Navigation Links (Desktop) --}}
        <div class="hidden md:flex items-center gap-8">
            <a class="font-label-lg text-label-lg transition-colors duration-300 {{ request()->routeIs('klinik.home') ? 'text-primary border-b-2 border-secondary font-bold' : 'text-on-surface-variant hover:text-secondary' }}"
               href="{{ route('klinik.home') }}">Edukasi</a>
            <a class="font-label-lg text-label-lg transition-colors duration-300 {{ request()->routeIs('klinik.artikel.*') ? 'text-primary border-b-2 border-secondary font-bold' : 'text-on-surface-variant hover:text-secondary' }}"
               href="{{ route('klinik.artikel.index') }}">Artikel</a>
            <a class="font-label-lg text-label-lg transition-colors duration-300 {{ request()->routeIs('klinik.faq') ? 'text-primary border-b-2 border-secondary font-bold' : 'text-on-surface-variant hover:text-secondary' }}"
               href="{{ route('klinik.faq') }}">Tanya Jawab</a>
            <a class="font-label-lg text-label-lg transition-colors duration-300 {{ request()->routeIs('klinik.lokasi') ? 'text-primary border-b-2 border-secondary font-bold' : 'text-on-surface-variant hover:text-secondary' }}"
               href="{{ route('klinik.lokasi') }}">Lokasi</a>
        </div>

        <button class="bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg font-bold py-2.5 px-6 rounded-full hover:bg-secondary hover:text-pure-white transition-colors duration-300 ambient-shadow flex items-center gap-2 hover:-translate-y-0.5 transform">
            <span class="material-symbols-outlined text-[18px]">chat</span>
            <span class="hidden md:inline">Konsultasi WA</span>
        </button>

        {{-- Mobile Menu Toggle --}}
        <button id="mobile-menu-toggle" class="md:hidden text-primary p-2 ml-2">
            <span class="material-symbols-outlined text-2xl">menu</span>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-pure-white border-t border-outline-variant/20 px-margin-mobile py-4 flex flex-col gap-4">
        <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors" href="{{ route('klinik.home') }}">Edukasi</a>
        <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors" href="{{ route('klinik.artikel.index') }}">Artikel</a>
        <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors" href="{{ route('klinik.faq') }}">Tanya Jawab</a>
        <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors" href="{{ route('klinik.lokasi') }}">Lokasi</a>
    </div>
</nav>
