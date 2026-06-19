<footer class="bg-inverse-surface dark:bg-[#111c2d] pt-12 pb-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter px-margin-mobile md:px-margin-desktop w-full max-w-7xl mx-auto text-on-primary dark:text-on-primary-fixed">
        {{-- Brand Column --}}
        <div class="flex flex-col gap-4">
            <div class="font-headline-sm text-headline-sm text-pure-white font-bold flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">favorite</span>
                PMB Sri Andayani
            </div>
            <p class="font-body-md text-body-md text-pure-white/80 max-w-sm">
                Dedikasi untuk Kesehatan Ibu &amp; Anak. Memberikan pelayanan medis terbaik dengan pendekatan yang hangat dan personal.
            </p>
            <div class="flex items-center gap-2 text-pure-white/60 mt-4">
                <span class="material-symbols-outlined text-[16px]">location_on</span>
                <span class="font-body-md text-body-md text-[14px]">Jl. Simpang, Golek, Karangduren, Pakisaji, Malang </span>
            </div>
        </div>

        {{-- Links Column 1 --}}
        <div class="flex flex-col gap-3 md:px-12 mt-8 md:mt-0">
            <h4 class="font-label-lg text-label-lg font-bold text-pure-white mb-2 uppercase tracking-wider">Layanan Utama</h4>
            <a class="font-body-md text-body-md text-pure-white/80 hover:text-secondary-container transition-colors" href="{{ route('klinik.home') }}">Edukasi</a>
            <a class="font-body-md text-body-md text-pure-white/80 hover:text-secondary-container transition-colors" href="{{ route('klinik.faq') }}">Tanya Jawab</a>
            <a class="font-body-md text-body-md text-pure-white/80 hover:text-secondary-container transition-colors" href="{{ route('klinik.lokasi') }}">Lokasi</a>
        </div>

        {{-- Links Column 2 --}}
        <div class="flex flex-col gap-3 mt-8 md:mt-0">
            <h4 class="font-label-lg text-label-lg font-bold text-pure-white mb-2 uppercase tracking-wider">Informasi</h4>
            <a class="font-body-md text-body-md text-pure-white/80 hover:text-secondary-container transition-colors flex items-center gap-2" href="#">
                <span class="material-symbols-outlined text-[18px]">emergency</span>
                Emergency
            </a>
            <a class="font-body-md text-body-md text-pure-white/80 hover:text-secondary-container transition-colors" href="#">Kebijakan Privasi</a>
            <p class="font-label-md text-label-md text-pure-white/60 mt-8">
                &copy; {{ date('Y') }} PMB Sri Andayani. Dedikasi untuk Kesehatan Ibu &amp; Anak.
            </p>
        </div>
    </div>
</footer>
