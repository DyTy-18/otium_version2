{{-- Consultoría: se mide el margen de cada línea de negocio, se señalan las que dejan poco, se arma un escenario
     y termina en una recomendación. Cifras de ejemplo. --}}
@php
    // [línea, margen %, ¿bajo?]; la barra más larga (35 %) ocupa todo el ancho.
    $lines = [[__('Línea A'), 32, false], [__('Línea B'), 27, false], [__('Línea C'), 8, true], [__('Línea D'), 22, false], [__('Línea E'), 5, true]];
    $max = 35;
@endphp
<x-svc.anim-frame :label="__('Margen por línea de negocio, con dos líneas de margen bajo, un escenario y una recomendación')" :title="__('Margen por línea de negocio')" :tag="__('Ejemplo')">
    <ul class="grid gap-2.5">
        @foreach ($lines as $i => [$name, $m, $low])
            <li class="grid grid-cols-[64px_1fr_44px] items-center gap-3">
                <span class="sa text-[12.5px] font-medium text-[#151515]" style="--d: {{ $i * .2 }}s">{{ $name }}</span>
                <span class="h-3 rounded-full bg-[#F3F3F3] overflow-hidden">
                    <span class="sa-grow-x block h-full rounded-full {{ $low ? 'bg-primary' : 'bg-[#BDBDBD]' }}" style="width: {{ round($m / $max * 100) }}%; --d: {{ .2 + $i * .2 }}s"></span>
                </span>
                <span class="sa font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium tabular-nums text-right {{ $low ? 'text-primary' : 'text-[#424242]' }}" style="--d: {{ .9 + $i * .2 }}s">{{ $m }} %</span>
            </li>
        @endforeach
    </ul>
    <p class="sa-pop mt-3 inline-flex items-center gap-1.5 rounded bg-[#FFF3EE] px-2.5 py-1 text-[12px] font-semibold text-primary" style="--d: 2.3s">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4M12 17h.01M10.3 3.9 2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
        {{ __('Hallazgo: C y E dejan poco margen') }}
    </p>

    {{-- Escenario: margen total actual frente al escenario con precios ajustados --}}
    <div class="sa mt-4 rounded-lg border border-[#EEEEEE] bg-[#FAFAFA] p-3.5" style="--d: 3s">
        <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-medium text-[#8C4F43]">{{ __('Escenario: ajustar precios en C y E') }}</span>
        <div class="mt-2.5 grid grid-cols-[64px_1fr_44px] items-center gap-3">
            <span class="text-[12px] text-[#4f5455]">{{ __('Hoy') }}</span>
            <span class="h-2.5 rounded-full bg-white border border-[#EEEEEE] overflow-hidden"><span class="sa-grow-x block h-full bg-[#BDBDBD]" style="width: 51%; --d: 3.3s"></span></span>
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] tabular-nums text-right text-[#424242]">18 %</span>
            <span class="text-[12px] font-semibold text-[#151515]">{{ __('Escenario') }}</span>
            <span class="h-2.5 rounded-full bg-white border border-[#EEEEEE] overflow-hidden"><span class="sa-grow-x block h-full bg-primary" style="width: 66%; --d: 3.8s"></span></span>
            <span class="sa font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-semibold tabular-nums text-right text-primary" style="--d: 4.6s">23 %</span>
        </div>
    </div>

    <div class="sa-pop mt-3 rounded-lg bg-[#151515] px-4 py-3 text-white" style="--d: 5.2s">
        <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10.5px] text-white/70">{{ __('Recomendación') }}</span>
        <p class="text-[13.5px] font-medium">{{ __('Ajustar precios en C y E, y revisar sus costos') }}</p>
    </div>
</x-svc.anim-frame>
