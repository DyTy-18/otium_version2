{{-- Cabecera de sección: etiqueta monoespaciada + título a la izquierda, bajada a la derecha (estética del inicio). --}}
@props(['eyebrow', 'title', 'size' => 'text-[clamp(32px,3.6vw,46px)]'])

<div {{ $attributes->merge(['class' => 'grid grid-cols-1 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,.9fr)] gap-5 lg:gap-16 items-end mb-12']) }}>
    <div>
        <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]">{{ $eyebrow }}</p>
        <h2 class="mt-3 {{ $size }} font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance max-w-[780px]">{{ $title }}</h2>
    </div>
    @if ($slot->isNotEmpty())
        <p class="text-[16px] leading-[1.6] text-[#424242] max-w-[555px] lg:justify-self-end">{{ $slot }}</p>
    @endif
</div>
