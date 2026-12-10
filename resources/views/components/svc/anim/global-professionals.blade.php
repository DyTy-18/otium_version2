{{-- Global Professionals: clientes en EE. UU., la Unión Europea y Brasil pagan a un profesional que vive en Bolivia; las líneas llegan
     hasta él y después se marcan los tres pasos de Otium (factura, revisión del tratamiento, declaración).
     Coordenadas sobre un lienzo de 460×250: las etiquetas HTML van en % del mismo lienzo. Los clientes tienen un mínimo de 56 px desde el borde para que "Unión Europea" no se salga del marco en celular. --}}
@php
    $clients = [
        // [país, moneda, y de la etiqueta, curva hasta Bolivia, y de la moneda]
        [__('EE. UU.'), 'USD', 38, 'M118 38 C 220 38, 230 125, 318 125', 81],
        [__('Unión Europea'), 'EUR', 125, 'M118 125 L 318 125', 125],
        [__('Brasil'), 'BRL', 212, 'M118 212 C 220 212, 230 125, 318 125', 169],
    ];
    $steps = [__('Factura emitida'), __('Tratamiento revisado'), __('Declaración presentada')];
@endphp
<x-svc.anim-frame :label="__('Clientes en Estados Unidos, la Unión Europea y Brasil pagan a un profesional en Bolivia; Otium emite la factura, revisa el tratamiento y presenta la declaración')" :title="__('Clientes afuera · usted en Bolivia')" :tag="__('3 mercados')">
    <div class="relative aspect-[460/250]">
        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 460 250" fill="none">
            @foreach ($clients as $i => [, , , $path])
                <path d="{{ $path }}" pathLength="1" class="sa-draw" style="--d: {{ .7 + $i * .25 }}s" stroke="#C48273" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="1"/>
            @endforeach
        </svg>

        @foreach ($clients as $i => [$country, $currency, $y, , $cy])
            {{-- Cliente en el exterior --}}
            <span class="absolute -translate-x-1/2 -translate-y-1/2" style="left: max({{ 66 / 460 * 100 }}%, 56px); top: {{ $y / 250 * 100 }}%">
                <span class="sa-pop flex flex-col items-center gap-0.5 whitespace-nowrap rounded-md border border-[#DCDCDC] bg-white px-2 py-1 shadow-[0_4px_10px_-6px_rgb(0_0_0/.3)]" style="--d: {{ $i * .25 }}s">
                    <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10px] text-[#6b6767]">{{ __('Cliente') }}</span>
                    <span class="text-[12px] font-semibold text-[#151515]">{{ $country }}</span>
                </span>
            </span>
            {{-- Moneda sobre la línea --}}
            <span class="absolute -translate-x-1/2 -translate-y-1/2" style="left: {{ 223 / 460 * 100 }}%; top: {{ $cy / 250 * 100 }}%">
                <span class="sa-pop block rounded bg-[#EEF7F8] px-1.5 py-0.5 font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10.5px] font-medium text-[#2B6971]" style="--d: {{ 1.6 + $i * .25 }}s">{{ $currency }}</span>
            </span>
        @endforeach

        {{-- El profesional en Bolivia --}}
        <span class="absolute -translate-x-1/2 -translate-y-1/2" style="left: {{ 384 / 460 * 100 }}%; top: 50%">
            <span class="sa-pop flex flex-col items-center gap-0.5 rounded-lg bg-[#151515] px-3 py-2 text-white shadow-[0_10px_20px_-10px_rgb(0_0_0/.5)]" style="--d: 2.3s">
                <span class="flex items-center gap-1 text-[12.5px] font-semibold">
                    <svg class="w-3 h-3 text-[#F1B9A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.5 7-11.5a7 7 0 0 0-14 0C5 14.5 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.3"/></svg>
                    {{ __('Usted') }}
                </span>
                <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10px] text-white/70">Bolivia</span>
            </span>
        </span>
    </div>

    {{-- Lo que hace Otium con esos ingresos --}}
    <ol class="mt-4 grid grid-cols-3 gap-2">
        @foreach ($steps as $i => $step)
            <li class="sa flex items-center gap-1.5 rounded-lg border border-[#EEEEEE] px-2.5 py-2.5" style="--d: {{ 3 + $i * .55 }}s">
                <span class="w-5 h-5 shrink-0 grid place-items-center rounded-full bg-primary text-white">
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                </span>
                <span class="text-[11.5px] font-medium leading-tight text-[#151515]">{{ $step }}</span>
            </li>
        @endforeach
    </ol>
</x-svc.anim-frame>
