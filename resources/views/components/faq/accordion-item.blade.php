<div class="accordion-item bg-pure-white rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 border border-surface-container overflow-hidden group">
    <button class="w-full text-left px-8 py-6 flex justify-between items-center bg-pure-white hover:bg-ice-blue/30 transition-colors focus:outline-none">
        <span class="font-headline-sm text-headline-sm text-primary group-[.active]:text-secondary transition-colors">{{ $question }}</span>
        <div class="bg-surface-container-low p-2 rounded-full group-hover:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined text-primary chevron-icon">expand_more</span>
        </div>
    </button>
    <div class="accordion-content px-8 bg-pure-white">
        <p class="font-body-md text-body-md text-on-surface-variant pb-4 leading-relaxed">
            {{ $answer }}
        </p>
    </div>
</div>
