<section class="w-full hero-bg relative overflow-hidden">
    <img alt="" class="absolute inset-0 w-full h-full object-cover opacity-30" src="{{ asset('assets/images/clinic-bg.png') }}"/>
    <div class="w-full max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop flex flex-col md:flex-row items-center justify-between min-h-[360px]">
        <div class="md:w-1/2 flex flex-col items-start gap-6 py-6 md:py-10 z-10">
            <span class="inline-block px-5 py-2 rounded-full bg-white/70 text-primary font-label-md text-label-md uppercase tracking-wider backdrop-blur-md border border-pure-white shadow-sm">Panduan Terpercaya</span>
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary leading-tight drop-shadow-sm">
                Temani Perjalanan Kehamilan Anda dengan Nyaman
            </h1>
            <p class="font-body-lg text-body-lg text-primary/90 max-w-lg mb-4 drop-shadow-sm">
                Panduan lengkap dari bidan kami untuk masa kehamilan yang sehat dan bahagia. Kami siap mendampingi setiap langkah Anda.
            </p>
            <a class="bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg font-bold py-4 px-8 rounded-full hover:bg-secondary hover:text-pure-white transition-colors duration-300 ambient-shadow flex items-center gap-2 hover:-translate-y-1 transform" href="{{ route('klinik.faq') }}">
                Tanya Bidan Sekarang
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </a>
        </div>

        <div class="md:w-1/2 flex items-center justify-end self-stretch relative z-10">
            <div class="w-full h-64 md:h-[85%] md:w-auto md:aspect-auto relative rounded-[2rem_5rem] overflow-hidden shadow-2xl">
                <img alt="Klinik Bunda" class="w-full h-full object-cover" src="{{ asset('assets/images/hero-klinik.png') }}"/>
            </div>
        </div>

        {{-- Background abstract shapes --}}
        <div class="absolute top-0 right-0 w-1/2 h-full bg-pure-white/20 rounded-l-full blur-3xl transform translate-x-1/4 -translate-y-1/4 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/2 bg-primary/10 rounded-r-full blur-3xl transform -translate-x-1/4 translate-y-1/4 pointer-events-none"></div>
    </div>
</section>
