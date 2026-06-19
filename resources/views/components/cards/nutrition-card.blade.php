<div class="bg-pure-white rounded-2xl p-5 flex flex-col items-center text-center transition-transform hover:-translate-y-1 ambient-shadow">
    <div class="{{ $bgColor }} w-14 h-14 rounded-full flex items-center justify-center mb-4">
        <span class="material-symbols-outlined {{ $iconColor }} text-[28px]">{{ $icon }}</span>
    </div>
    <h4 class="font-label-lg text-label-lg text-on-surface mb-2">{{ $title }}</h4>
    <p class="font-body-md text-body-md text-on-surface-variant">{{ $description }}</p>
</div>
