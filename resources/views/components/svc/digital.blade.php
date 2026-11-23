{{-- Bloque "Modelo digital": texto a la izquierda y flujo Entrada → Trabajo Otium → Salida a la derecha. --}}
@props(['title', 'copy', 'nodes', 'label' => null])

<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,.8fr)_minmax(0,1.2fr)] gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
    <div class="bg-white px-7 lg:px-9 py-8">
        <h3 class="text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $title }}</h3>
        <p class="mt-3 text-[15px] leading-relaxed text-[#424242]">{{ $copy }}</p>
    </div>
    <div class="bg-[#FAFAFA] px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr_auto_1fr] gap-3 items-stretch" @if ($label) role="group" aria-label="{{ $label }}" @endif>
        @foreach ($nodes as $i => $n)
            @unless ($loop->first)
                <div class="self-center justify-self-center text-primary rotate-90 lg:rotate-0" aria-hidden="true">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </div>
            @endunless
            <div class="flex flex-col p-5 rounded-lg border {{ $i === 1 ? 'bg-brand-light border-[#F2CDBF]' : 'bg-white border-[#DCDCDC]' }}">
                <small class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-[#8C4F43]">{{ $n['label'] }}</small>
                <strong class="mt-2 text-[15px] font-semibold text-[#151515]">{{ $n['title'] }}</strong>
                <span class="mt-1 text-[13.5px] leading-snug text-[#4f5455]">{{ $n['desc'] }}</span>
            </div>
        @endforeach
    </div>
</div>
