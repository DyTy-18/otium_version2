{{-- Marco de las animaciones del hero de cada servicio: tarjeta blanca sobre cuadrícula de puntos, con barra superior
     (título monoespaciado + etiqueta). La animación se reproduce una sola vez, de principio a fin, y queda en su estado
     final. Cada pieza entra en su momento (--d, segundos desde que carga la página):
     .sa       aparece (fade + sube 8px)
     .sa-pop   aparece con un leve crecimiento desde 0.9 (sellos, checks, etiquetas)
     .sa-draw  dibuja un trazo SVG (pathLength="1")
     .sa-grow  crece desde abajo (barras); .sa-grow-x crece de izquierda a derecha (barras de progreso)
     .sa-fly   viaja desde (--fx, --fy) hasta su lugar
     .sa-scan  recorre de arriba abajo una vez, en --scan-dur, y desaparece (lupa, escáner)
     Con movimiento reducido se muestra directamente el estado final. --}}
@props(['label', 'title' => null, 'tag' => null])

@once
    @push('meta')
        <style>
            .sa, .sa-pop, .sa-draw, .sa-grow, .sa-grow-x, .sa-fly { animation-delay: var(--d, 0s); animation-fill-mode: both; animation-timing-function: cubic-bezier(.23,1,.32,1); }
            .sa { animation-name: sa-show; animation-duration: .5s; }
            .sa-pop { animation-name: sa-pop; animation-duration: .35s; }
            .sa-draw { stroke-dasharray: 1; animation-name: sa-draw; animation-duration: 1.4s; }
            .sa-grow { transform-origin: bottom; animation-name: sa-grow; animation-duration: .9s; }
            .sa-grow-x { transform-origin: left; animation-name: sa-grow-x; animation-duration: 1.2s; }
            .sa-fly { animation-name: sa-fly; animation-duration: 1.1s; }
            .sa-scan { animation: sa-scan var(--scan-dur, 6s) linear var(--d, 0s) 1 both; }
            @keyframes sa-show { from { opacity: 0; translate: 0 8px; } to { opacity: 1; translate: 0 0; } }
            @keyframes sa-pop { from { opacity: 0; scale: .9; } to { opacity: 1; scale: 1; } }
            @keyframes sa-draw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
            @keyframes sa-grow { from { scale: 1 .04; opacity: .4; } to { scale: 1 1; opacity: 1; } }
            @keyframes sa-grow-x { from { scale: .02 1; } to { scale: 1 1; } }
            @keyframes sa-fly { from { opacity: 0; translate: var(--fx, 0) var(--fy, 0); rotate: var(--fr, 0deg); } 20% { opacity: 1; } to { opacity: 1; translate: 0 0; rotate: 0deg; } }
            /* Línea de avance vertical (de arriba abajo, ritmo constante) */
            @keyframes sa-grow-down { from { scale: 1 .02; } to { scale: 1 1; } }
            @keyframes sa-scan { 0% { translate: 0 0; opacity: 0; } 4% { opacity: 1; } 94% { translate: 0 var(--scan, 200px); opacity: 1; } 100% { translate: 0 var(--scan, 200px); opacity: 0; } }
            @media (prefers-reduced-motion: reduce) {
                .sa, .sa-pop, .sa-draw, .sa-grow, .sa-grow-x, .sa-fly { animation: none; opacity: 1; }
                .sa-draw { stroke-dashoffset: 0; }
                .sa-scan { display: none; }
            }
        </style>
    @endpush
@endonce

<div class="relative w-full max-w-[520px] mx-auto" role="img" aria-label="{{ $label }}">
    <div class="absolute -inset-5 rounded-2xl bg-[radial-gradient(#D9D4D1_1px,transparent_1px)] [background-size:22px_22px] opacity-80" aria-hidden="true"></div>
    <div class="relative rounded-xl border border-[#DCDCDC] bg-white shadow-[0_24px_48px_-28px_rgb(0_0_0/.3)] overflow-hidden" aria-hidden="true">
        @if ($title)
            <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-[#EEEEEE] bg-[#FAFAFA]">
                <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-[#424242]">{{ $title }}</span>
                @if ($tag)
                    <span class="px-2 py-0.5 rounded bg-brand-light font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-medium text-[#8C4F43]">{{ $tag }}</span>
                @endif
            </div>
        @endif
        <div class="relative p-5 sm:p-6">{{ $slot }}</div>
    </div>
</div>
