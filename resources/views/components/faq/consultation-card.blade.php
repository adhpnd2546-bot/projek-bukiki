<div class="sticky top-[140px] bg-ice-blue rounded-[2rem] p-10 shadow-lg shadow-primary/5 border border-surface-container-highest text-center relative overflow-hidden">
    {{-- Decorative Elements --}}
    <div class="absolute -top-12 -right-12 w-48 h-48 bg-primary-fixed opacity-40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-secondary-fixed opacity-40 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10">
        <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-primary/10 flex items-center justify-center">
            <span class="material-symbols-outlined text-4xl text-primary" style="font-variation-settings: 'FILL' 1;">forum</span>
        </div>

        <h3 class="font-display-lg-mobile text-display-lg-mobile text-primary mb-4 tracking-tight">
            Ada Pertanyaan?
        </h3>
        <p class="font-body-md text-body-md text-on-surface-variant mb-8 leading-relaxed px-4">
            Kirim pertanyaan Anda dan bidan kami akan menjawabnya secepatnya.
        </p>

        {{-- Question Form --}}
        <form method="POST" action="{{ route('klinik.faq.store') }}" class="text-left">
            @csrf
            <div class="mb-4">
                <textarea
                    name="question"
                    rows="4"
                    placeholder="Tulis pertanyaan Anda di sini..."
                    class="w-full px-5 py-4 rounded-2xl border-2 border-surface-container-highest bg-pure-white text-primary font-body-md text-body-md placeholder:text-on-surface-variant/50 focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all duration-300 resize-none"
                    required
                    maxlength="1000"
                >{{ old('question') }}</textarea>
                @error('question')
                    <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full flex items-center justify-center gap-3 bg-secondary hover:bg-secondary/90 transition-all text-pure-white py-4 px-8 rounded-full font-label-lg text-label-lg shadow-md hover:shadow-lg hover:-translate-y-1 duration-300">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">send</span>
                Kirim Pertanyaan
            </button>
        </form>

        <div class="flex justify-center gap-12 mt-10 pt-8 border-t border-primary/10">
            <div class="text-center">
                <p class="font-headline-md text-headline-md text-primary font-bold tracking-tight">5000+</p>
                <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mt-1">Konsultasi</p>
            </div>
            <div class="text-center">
                <p class="font-headline-md text-headline-md text-primary font-bold tracking-tight">Cepat</p>
                <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mt-1">Respon</p>
            </div>
        </div>
    </div>
</div>
