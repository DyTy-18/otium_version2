{{-- Constitución de empresas: la ruta avanza paso a paso hasta "Empresa lista para operar". --}}
@php
    $steps = [
        [__('Minuta y escritura'), __('Con el estudio jurídico asociado')],
        ['SEPREC', __('Registro de comercio')],
        ['NIT', __('Alta en Impuestos Nacionales')],
        [__('Facturación'), __('Configuración inicial')],
        [__('Documentos ordenados'), __('Repositorio digital')],
    ];
    $step = 1.05;
@endphp
<x-svc.anim-frame :label="__('Ruta de constitución: minuta, SEPREC, NIT, facturación y documentos, hasta la empresa lista para operar')" :title="__('Nueva empresa S.R.L.')" :tag="__('≈ 20 días')">
    <ol class="relative">
        {{-- Línea de avance --}}
        <span class="absolute left-[15px] top-4 bottom-4 w-0.5 bg-[#EEEEEE]" aria-hidden="true"></span>
        <span class="sa-grow absolute left-[15px] top-4 bottom-4 w-0.5 bg-primary" style="transform-origin: top; --d: .3s; animation-name: sa-grow-down; animation-duration: {{ count($steps) * $step }}s; animation-timing-function: linear" aria-hidden="true"></span>
        @foreach ($steps as $i => [$t, $d])
            <li class="relative grid grid-cols-[32px_1fr] gap-3 py-2">
                <span class="relative z-10 w-8 h-8 grid place-items-center rounded-full border-2 border-[#DCDCDC] bg-white font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-medium text-[#6b6767]">
                    {{ $i + 1 }}
                    <span class="sa-pop absolute -inset-0.5 grid place-items-center rounded-full bg-primary text-white" style="--d: {{ .3 + $i * $step }}s"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg></span>
                </span>
                <span class="pt-0.5">
                    <strong class="block text-[14px] font-semibold text-[#151515]">{{ $t }}</strong>
                    <span class="block text-[12.5px] text-[#4f5455]">{{ $d }}</span>
                </span>
            </li>
        @endforeach
    </ol>
    <div class="sa-pop mt-3 flex items-center justify-between rounded-lg bg-[#151515] px-4 py-3 text-white" style="--d: {{ .3 + count($steps) * $step }}s">
        <span class="text-[14px] font-medium">{{ __('Empresa lista para operar') }}</span>
        <svg class="w-5 h-5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
</x-svc.anim-frame>
