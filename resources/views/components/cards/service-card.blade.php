<div class="bg-pure-white rounded-3xl shadow-[0_4px_24px_rgb(43,91,132,0.06)] overflow-hidden flex flex-col transition-transform duration-300 hover:-translate-y-2 group">
    <div class="h-56 relative overflow-hidden bg-surface-variant">
        <img alt="{{ $title }}"
             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
             src="{{ $image }}"/>
    </div>
    <div class="p-6 flex flex-col flex-grow text-center">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-3">{{ $title }}</h3>
        <p class="font-body-md text-body-md text-on-surface-variant">
            {{ $description }}
        </p>
    </div>
</div>
