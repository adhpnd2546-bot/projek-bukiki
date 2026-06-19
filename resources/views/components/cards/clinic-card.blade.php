<div class="bg-pure-white rounded-3xl shadow-[0_4px_24px_rgb(43,91,132,0.06)] overflow-hidden flex flex-col md:flex-row group">
    {{-- Sisi Kiri: Tempat Google Maps --}}
    <div class="w-full md:w-1/2 relative overflow-hidden bg-surface-variant min-h-[300px] md:min-h-full">
        
        <iframe 
            src="https://maps.google.com/maps?q=-8.064557369646494,112.61229963080196&t=&z=15&ie=UTF8&iwloc=&output=embed" 
            class="absolute inset-0 w-full h-full border-0"
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>

        <div class="absolute top-4 right-4 bg-pure-white/90 backdrop-blur-sm px-3 py-1 rounded-full flex items-center shadow-sm pointer-events-none">
            <span class="w-2 h-2 rounded-full bg-[#10b981] mr-2"></span>
            <span class="font-label-md text-label-md text-primary font-bold">Buka 24 Jam</span>
        </div>
    </div>

    {{-- Sisi Kanan: Informasi Klinik --}}
    <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
        <div class="flex justify-between items-start mb-4">
            <h3 class="font-display-lg-mobile text-display-lg-mobile text-primary">{{ $name }}</h3>
            <div class="flex items-center bg-secondary-fixed/50 px-3 py-1.5 rounded-lg">
                <span class="material-symbols-outlined text-[20px] text-secondary-container" style="font-variation-settings: 'FILL' 1;">star</span>
                <span class="font-label-lg text-label-lg ml-1 text-on-surface font-bold">{{ $rating }}</span>
            </div>
        </div>

        <p class="font-body-lg text-body-lg text-on-surface-variant mb-6">
            {{ $description }}
        </p>

        <div class="space-y-4 mb-8">
            <p class="font-body-md text-body-md text-on-surface flex items-start">
                <span class="material-symbols-outlined text-[24px] text-outline mr-3 mt-0.5">location_on</span>
                {{ $address }}
            </p>
            <div class="flex items-center font-body-md text-body-md text-on-surface">
                <span class="material-symbols-outlined text-[24px] text-primary-container mr-3">schedule</span>
                {{ $hours }}
            </div>
            <div class="flex items-center font-body-md text-body-md text-on-surface">
                <span class="material-symbols-outlined text-[24px] text-primary-container mr-3">call</span>
                {{ $phone }}
            </div>
        </div>

        <div class="flex gap-4">
            <a href="https://www.google.com/maps?q=-8.064557369646494,112.61229963080196" target="_blank" class="flex-1 text-center py-3 rounded-full border-2 border-primary-container text-primary-container font-label-lg text-label-lg hover:bg-primary-container hover:text-on-primary-container transition-colors layout-link">
                Lihat Maps
            </a>
            <button class="flex-1 py-3 rounded-full bg-secondary-container text-on-secondary-container font-label-lg text-label-lg hover:bg-secondary hover:text-on-secondary transition-colors shadow-sm">
                Reservasi
            </button>
        </div>
    </div>
</div>