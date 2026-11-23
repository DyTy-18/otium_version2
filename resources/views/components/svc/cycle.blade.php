{{-- Animación del hero de servicio: los pasos del servicio en un anillo. Se reproduce una sola vez: un paquete da
     la vuelta completa, cada paso queda marcado al recibirlo y el anillo termina cerrado en rojo (ciclo completo).
     steps: [[etiqueta, path del ícono 24×24], ...] (4 a 6 pasos). top / main: texto del centro. --}}
@props(['steps', 'top', 'main', 'label' => null, 'dur' => 6])

@once
    @push('meta')
        <style>
            .svc-hit { animation: svc-hit .4s cubic-bezier(.23,1,.32,1) var(--d, 0s) 1 both; }
            @keyframes svc-hit {
                from { border-color: #DCDCDC; box-shadow: 0 10px 24px -14px rgb(0 0 0 / .25); scale: 1; }
                60% { scale: 1.05; }
                to { border-color: #B3271A; box-shadow: 0 0 0 4px rgb(179 39 26 / .12), 0 10px 24px -14px rgb(0 0 0 / .25); scale: 1; }
            }
            .svc-pulse { animation: svc-pulse 1.2s cubic-bezier(.23,1,.32,1) var(--d, 0s) 2 both; }
            @keyframes svc-pulse { from { box-shadow: 0 0 0 0 rgb(179 39 26 / .3); } to { box-shadow: 0 0 0 22px rgb(179 39 26 / 0); } }
            .svc-final { display: none; }
            @media (prefers-reduced-motion: reduce) {
                .svc-hit { animation: none; border-color: #B3271A; }
                .svc-pulse { animation: none; }
                .svc-dot { display: none; }
                .svc-final { display: inline; }
            }
        </style>
    @endpush
@endonce

@php
    $n = count($steps);
    $step = $dur / $n;
    $ring = 'M250 75 A175 175 0 0 1 250 425 A175 175 0 0 1 250 75';
    $uid = 'svc-ring-' . substr(md5($main . $n), 0, 6);
@endphp
<div class="relative w-full max-w-[520px] mx-auto aspect-square" role="img" aria-label="{{ $label ? $label . ': ' : '' }}{{ collect($steps)->pluck(0)->implode(', ') }}">
    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 500 500" fill="none" aria-hidden="true">
        <defs><pattern id="{{ $uid }}-dots" width="25" height="25" patternUnits="userSpaceOnUse"><circle cx="12.5" cy="12.5" r="1" fill="#D9D4D1"/></pattern></defs>
        <rect x="20" y="20" width="460" height="460" rx="12" fill="url(#{{ $uid }}-dots)"/>
        <path id="{{ $uid }}" d="{{ $ring }}" stroke="#CFCAC7" stroke-width="1.5" stroke-dasharray="3 5"/>
        {{-- El anillo se va cerrando en rojo detrás del paquete (ritmo constante, una vuelta) --}}
        <path class="svc-dot" d="{{ $ring }}" pathLength="1" stroke="#B3271A" stroke-width="2" stroke-linecap="round" stroke-dasharray="1" stroke-dashoffset="1">
            <animate attributeName="stroke-dashoffset" from="1" to="0" dur="{{ $dur }}s" fill="freeze"/>
        </path>
        <path class="svc-final" d="{{ $ring }}" stroke="#B3271A" stroke-width="2"/>
        <rect class="svc-dot" x="-5" y="-5" width="10" height="10" rx="2" fill="#B3271A">
            <animateMotion dur="{{ $dur }}s" fill="freeze" rotate="auto"><mpath href="#{{ $uid }}"/></animateMotion>
            <set attributeName="opacity" to="0" begin="{{ $dur }}s" fill="freeze"/>
        </rect>
    </svg>

    @foreach ($steps as $k => [$stepLabel, $path])
        @php $ang = deg2rad(-90 + $k * 360 / $n); @endphp
        <div class="svc-hit absolute -translate-x-1/2 -translate-y-1/2 w-[22%] aspect-square flex flex-col items-center justify-center gap-[7%] bg-white rounded-xl border border-[#DCDCDC] shadow-[0_10px_24px_-14px_rgb(0_0_0/.25)] text-center"
             style="left: {{ round(50 + 35 * cos($ang), 3) }}%; top: {{ round(50 + 35 * sin($ang), 3) }}%; --d: {{ round(max(0, $k * $step - 0.1), 2) }}s">
            <svg class="w-[32%] h-[32%] text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
            <span class="px-1 text-[clamp(9px,1.05vw,12px)] font-semibold leading-tight text-[#151515]">{{ $stepLabel }}</span>
        </div>
    @endforeach

    {{-- Centro --}}
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[30%] aspect-square">
        <span class="svc-pulse absolute inset-0 rounded-full" style="--d: {{ $dur }}s"></span>
        <div class="relative w-full h-full flex flex-col items-center justify-center rounded-full bg-[#151515] text-white text-center px-[16%] shadow-[0_20px_25px_-5px_rgb(0_0_0/.18),0_8px_10px_-6px_rgb(0_0_0/.12)]">
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[clamp(9px,1vw,11px)] leading-tight text-white/70">{{ $top }}</span>
            <span class="mt-1 text-[clamp(15px,1.7vw,22px)] font-medium leading-[1.1] tracking-[-0.02em]">{{ $main }}</span>
        </div>
    </div>
</div>
