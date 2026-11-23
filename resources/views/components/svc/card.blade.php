{{-- Celda numerada para <x-svc.grid>: número monoespaciado, título y texto. --}}
@props(['n', 'title', 'index' => null])

<article {{ $attributes->merge(['class' => 'h-full bg-white px-6 lg:px-7 py-7']) }}>
    @if ($index !== false)
        <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-primary tabular-nums">{{ $index ?? str_pad($n, 2, '0', STR_PAD_LEFT) }}</span>
    @endif
    <h3 class="mt-4 text-[18px] font-semibold leading-snug text-[#151515]">{{ $title }}</h3>
    <p class="mt-2 text-[15px] leading-relaxed text-[#424242]">{{ $slot }}</p>
</article>
