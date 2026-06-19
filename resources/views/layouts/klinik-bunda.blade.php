<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>PMB Sri Andayani - Edukasi Kesehatan Ibu &amp; Anak</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "ice-blue": "#F4F9FF",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed-variant": "#2d4674",
                        "primary-fixed-dim": "#9ecbfa",
                        "on-surface": "#111c2d",
                        "tertiary": "#26406d",
                        "outline-variant": "#c2c7cf",
                        "on-primary-container": "#a8d2ff",
                        "on-background": "#111c2d",
                        "secondary-container": "#ffa515",
                        "surface-bright": "#f9f9ff",
                        "primary-container": "#2b5b84",
                        "secondary": "#855300",
                        "surface-container-highest": "#d8e3fb",
                        "surface-variant": "#d8e3fb",
                        "on-primary-fixed": "#001d33",
                        "error-container": "#ffdad6",
                        "on-secondary-fixed": "#2a1700",
                        "tertiary-container": "#3f5786",
                        "surface-container-low": "#f0f3ff",
                        "secondary-fixed": "#ffddb8",
                        "inverse-on-surface": "#ecf1ff",
                        "surface": "#f9f9ff",
                        "surface-tint": "#33628b",
                        "tertiary-fixed": "#d8e2ff",
                        "on-primary-fixed-variant": "#154a72",
                        "on-secondary-fixed-variant": "#653e00",
                        "inverse-primary": "#9ecbfa",
                        "inverse-surface": "#263143",
                        "on-error": "#ffffff",
                        "background": "#f9f9ff",
                        "surface-container": "#e7eeff",
                        "on-secondary-container": "#684000",
                        "surface-dim": "#cfdaf2",
                        "secondary-fixed-dim": "#ffb95f",
                        "on-tertiary-fixed": "#001a41",
                        "primary-fixed": "#cfe5ff",
                        "slate-muted": "#334155",
                        "on-primary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#aec7fd",
                        "primary": "#09436b",
                        "on-surface-variant": "#42474e",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-high": "#dee8ff",
                        "error": "#ba1a1a",
                        "on-tertiary-container": "#b8ceff",
                        "pure-white": "#FFFFFF",
                        "outline": "#72777f"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "section-gap": "80px",
                        "margin-desktop": "64px",
                        "unit": "4px",
                        "margin-mobile": "16px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"],
                        "label-lg": ["Plus Jakarta Sans"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"],
                        "display-lg-mobile": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "headline-sm": ["18px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "label-md": ["11px", {"lineHeight": "1.2", "fontWeight": "500"}],
                        "label-lg": ["13px", {"lineHeight": "1.2", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "display-lg": ["36px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "body-lg": ["15px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-md": ["13.5px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "display-lg-mobile": ["26px", {"lineHeight": "1.25", "fontWeight": "700"}]
                    }
                },
            },
        }
    </script>
    
    <style>
        .hero-bg { background: linear-gradient(135deg, #cfe5ff 0%, #dee8ff 100%); }
        .cta-bg { background: linear-gradient(135deg, #26406d 0%, #09436b 100%); }
        .home-faq-content {
            max-height: 0; opacity: 0; overflow: hidden;
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out, margin-top 0.3s ease-in-out;
            margin-top: 0;
        }
        .group.bg-ice-blue .home-faq-content { max-height: 300px; opacity: 1; margin-top: 1rem; }
        body { background-color: #F4F9FF; color: #111c2d; -webkit-font-smoothing: antialiased; }
        .ambient-shadow { box-shadow: 0 4px 20px rgba(43, 91, 132, 0.08), 0 1px 3px rgba(43, 91, 132, 0.04); }
    </style>
    @stack('styles')
</head>
<body class="font-body-md text-body-md selection:bg-primary/20 selection:text-primary">

    {{-- Navigation Bar --}}
    <nav class="bg-pure-white/80 dark:bg-surface-container/80 backdrop-blur-md shadow-sm fixed top-0 w-full z-50">
        <div class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-3 w-full max-w-7xl mx-auto">
            <a class="font-headline-md text-headline-md text-primary dark:text-primary-fixed-dim font-bold flex items-center gap-3" href="{{ url('/klinik') }}">
                <img src="{{ asset('assets/images/desain tanpa judul.png') }}" alt="Logo" style="height:44px;width:auto"/>
                <span style="font-size:16px">PMB Sri Andayani</span>
            </a>
            
            <div class="hidden md:flex items-center gap-8">
                <a class="relative py-2 font-label-lg text-label-lg transition-colors duration-300 {{ Request::is('klinik') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} group" href="{{ url('/klinik') }}">
                    Edukasi
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[3px] bg-secondary transition-all duration-300 rounded-full {{ Request::is('klinik') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                <a class="relative py-2 font-label-lg text-label-lg transition-colors duration-300 {{ Request::is('klinik/artikel*') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} group" href="{{ url('/klinik/artikel') }}">
                    Artikel
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[3px] bg-secondary transition-all duration-300 rounded-full {{ Request::is('klinik/artikel*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                <a class="relative py-2 font-label-lg text-label-lg transition-colors duration-300 {{ Request::is('klinik/tanya-jawab*') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} group" href="{{ url('/klinik/tanya-jawab') }}">
                    Tanya Jawab
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[3px] bg-secondary transition-all duration-300 rounded-full {{ Request::is('klinik/tanya-jawab*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                <a class="relative py-2 font-label-lg text-label-lg transition-colors duration-300 {{ Request::is('klinik/lokasi*') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-secondary' }} group" href="{{ url('/klinik/lokasi') }}">
                    Lokasi
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 h-[3px] bg-secondary transition-all duration-300 rounded-full {{ Request::is('klinik/lokasi*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
            </div>

            <!-- TOMBOL WA UTAMA YANG SUDAH DIAKTIFKAN -->
            <a href="https://wa.me/6281331818260?text=Halo%20PMB%20Sri%20Andayani%2C%20saya%20ingin%20konsultasi." 
               target="_blank" 
               rel="noopener noreferrer" 
               class="bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg font-bold py-2.5 px-6 rounded-full hover:bg-secondary hover:text-pure-white transition-colors duration-300 ambient-shadow flex items-center gap-2 hover:-translate-y-0.5 transform inline-flex">
                <span class="material-symbols-outlined text-[18px]">chat</span>
                <span class="hidden md:inline">Konsultasi WA</span>
            </a>

            <button id="mobile-menu-toggle" class="md:hidden text-primary p-2 ml-2">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-pure-white border-t border-outline-variant/20 px-margin-mobile py-4 flex flex-col gap-2">
            <a class="pl-3 border-l-2 font-label-lg text-label-lg transition-all duration-300 {{ Request::is('klinik') ? 'text-primary border-primary font-bold bg-primary/5 py-2 rounded-r-lg' : 'text-on-surface-variant border-transparent hover:text-secondary py-2' }}" href="{{ url('/klinik') }}">Edukasi</a>
            <a class="pl-3 border-l-2 font-label-lg text-label-lg transition-all duration-300 {{ Request::is('klinik/artikel*') ? 'text-primary border-primary font-bold bg-primary/5 py-2 rounded-r-lg' : 'text-on-surface-variant border-transparent hover:text-secondary py-2' }}" href="{{ url('/klinik/artikel') }}">Artikel</a>
            <a class="pl-3 border-l-2 font-label-lg text-label-lg transition-all duration-300 {{ Request::is('klinik/tanya-jawab*') ? 'text-primary border-primary font-bold bg-primary/5 py-2 rounded-r-lg' : 'text-on-surface-variant border-transparent hover:text-secondary py-2' }}" href="{{ url('/klinik/tanya-jawab') }}">Tanya Jawab</a>
            <a class="pl-3 border-l-2 font-label-lg text-label-lg transition-all duration-300 {{ Request::is('klinik/lokasi*') ? 'text-primary border-primary font-bold bg-primary/5 py-2 rounded-r-lg' : 'text-on-surface-variant border-transparent hover:text-secondary py-2' }}" href="{{ url('/klinik/lokasi') }}">Lokasi</a>
        </div>
    </nav>

    {{-- Main Content Section --}}
    <main>
        @yield('content')
    </main>

    <script>
        // Script untuk toggle menu mobile
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', function() {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')



</body>
</html>