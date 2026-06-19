@push('styles')
<style>
    .home-faq-content {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out, margin-top 0.3s ease-in-out;
        margin-top: 0;
    }
    .group.bg-ice-blue .home-faq-content {
        max-height: 300px;
        opacity: 1;
        margin-top: 1rem;
    }
</style>
@endpush

<section class="w-full max-w-4xl mx-auto px-margin-mobile md:px-margin-desktop pb-8" id="qa">
    <div class="text-center mb-6">
        <h2 class="font-headline-md text-headline-md text-on-surface mb-4">Pertanyaan Seputar Kehamilan</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Jawaban medis terpercaya untuk kekhawatiran umum Anda.</p>
    </div>

    <div class="space-y-4">
        {{-- Accordion Item 1 --}}
        <div class="bg-pure-white rounded-2xl ambient-shadow p-6 cursor-pointer group" onclick="this.classList.toggle('bg-ice-blue')">
            <div class="flex justify-between items-center">
                <h3 class="font-label-lg text-label-lg text-[16px] text-on-surface">Kapan saya harus mulai melakukan USG pertama kali?</h3>
                <span class="material-symbols-outlined text-outline group-hover:text-primary transition-transform duration-300 group-[.bg-ice-blue]:rotate-180 group-[.bg-ice-blue]:text-primary">expand_more</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant home-faq-content">USG pertama sangat disarankan dilakukan pada usia kehamilan 6-8 minggu. Pada masa ini, detak jantung janin biasanya sudah dapat dideteksi dan memastikan kehamilan berada di dalam rahim.</p>
        </div>

        {{-- Accordion Item 2 --}}
        <div class="bg-pure-white rounded-2xl ambient-shadow p-6 cursor-pointer group bg-ice-blue" onclick="this.classList.toggle('bg-ice-blue')">
            <div class="flex justify-between items-center">
                <h3 class="font-label-lg text-label-lg text-[16px] text-on-surface">Apakah aman berolahraga selama kehamilan?</h3>
                <span class="material-symbols-outlined text-outline group-hover:text-primary transition-transform duration-300 group-[.bg-ice-blue]:rotate-180 group-[.bg-ice-blue]:text-primary">expand_more</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant home-faq-content">Ya, olahraga ringan seperti jalan kaki atau berenang sangat aman dan bermanfaat. Namun, hindari olahraga yang berisiko jatuh atau melibatkan kontak fisik. Selalu konsultasikan dengan bidan Anda sebelum memulai rutinitas baru.</p>
        </div>

        {{-- Accordion Item 3 --}}
        <div class="bg-pure-white rounded-2xl ambient-shadow p-6 cursor-pointer group" onclick="this.classList.toggle('bg-ice-blue')">
            <div class="flex justify-between items-center">
                <h3 class="font-label-lg text-label-lg text-[16px] text-on-surface">Vitamin apa saja yang wajib dikonsumsi saat hamil muda?</h3>
                <span class="material-symbols-outlined text-outline group-hover:text-primary transition-transform duration-300 group-[.bg-ice-blue]:rotate-180 group-[.bg-ice-blue]:text-primary">expand_more</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant home-faq-content">Beberapa vitamin penting saat hamil muda meliputi asam folat untuk mencegah cacat tabung saraf, zat besi untuk mencegah anemia, serta kalsium dan vitamin D untuk mendukung pertumbuhan tulang dan gigi janin.</p>
        </div>
    </div>

    {{-- Fallback Box --}}
    <div class="mt-12 bg-surface-container rounded-2xl p-8 flex flex-col md:flex-row items-center justify-between gap-6 border border-outline-variant/20">
        <div>
            <h4 class="font-headline-sm text-headline-sm text-[20px] text-primary mb-2">Belum menemukan jawaban?</h4>
            <p class="font-body-md text-body-md text-on-surface-variant">Tim medis kami siap menjawab pertanyaan spesifik Anda melalui WhatsApp.</p>
        </div>
        <button class="whitespace-nowrap bg-pure-white text-primary border-2 border-primary/10 font-label-lg text-label-lg py-3 px-6 rounded-full hover:bg-primary/5 hover:border-primary/30 transition-colors duration-300 flex items-center gap-2">
            <span class="material-symbols-outlined text-[#25D366]">chat</span>
            Tanya via WA
        </button>
    </div>
</section>
