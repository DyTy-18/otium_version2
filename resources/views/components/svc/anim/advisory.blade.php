{{-- Advisory: en el mapa de Bolivia aparecen contactos (proveedores, socios), se evalúan y termina en una recomendación. --}}
@php
    // Posiciones sobre public/images/mapa-bolivia.svg (600×477), en %: La Paz, Santa Cruz, Trinidad y Tarija.
    $pins = [
        [__('Proveedor A'), 29.8, 51.5, true],
        [__('Distribuidor'), 51.4, 58.8, true],
        [__('Proveedor B'), 43.9, 41.9, false],
        [__('Socio local'), 44.6, 80, true],
    ];
@endphp
<x-svc.anim-frame :label="__('Contactos en Bolivia evaluados uno por uno hasta una recomendación')" :title="__('Evaluación de mercado')" tag="Bolivia">
    <div class="relative aspect-[600/477] rounded-lg overflow-hidden border border-[#EEEEEE]">
        <img src="/images/mapa-bolivia.svg" alt="" width="600" height="477" class="absolute inset-0 w-full h-full">
        @foreach ($pins as $i => [$name, $x, $y, $ok])
            <span class="absolute -translate-x-1/2 -translate-y-full" style="left: {{ $x }}%; top: {{ $y }}%">
                <span class="sa-pop flex flex-col items-center" style="--d: {{ $i * .6 }}s">
                    <span class="flex items-center gap-1 whitespace-nowrap rounded bg-white border border-[#DCDCDC] px-1.5 py-0.5 text-[10.5px] font-semibold text-[#151515] shadow-[0_4px_10px_-6px_rgb(0_0_0/.3)]">
                        {{ $name }}
                        <span class="sa-pop {{ $ok ? 'text-[#1A7F4B]' : 'text-primary' }}" style="--d: {{ 2.6 + $i * .5 }}s">{{ $ok ? '✓' : '✕' }}</span>
                    </span>
                    <span class="mt-0.5 w-2.5 h-2.5 rounded-full bg-primary border-2 border-white shadow"></span>
                </span>
            </span>
        @endforeach
    </div>
    <div class="mt-4 grid grid-cols-[auto_1fr] gap-3 items-center">
        <div class="sa-pop rounded-lg border border-[#EEEEEE] px-3 py-2" style="--d: 4.4s">
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10.5px] text-[#6b6767]">{{ __('Verificados') }}</span>
            <p class="text-[17px] font-medium tabular-nums text-[#151515]">3 / 4</p>
        </div>
        <div class="sa-pop rounded-lg bg-[#151515] px-4 py-2.5 text-white" style="--d: 5s">
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10.5px] text-white/70">{{ __('Recomendación') }}</span>
            <p class="text-[13px] font-medium">{{ __('Avanzar, con condiciones') }}</p>
        </div>
    </div>
</x-svc.anim-frame>
