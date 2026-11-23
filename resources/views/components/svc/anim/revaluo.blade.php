{{-- Revalúo de activos: cada bien recibe su etiqueta QR y se cruza con la contabilidad. --}}
@php
    $assets = [
        [__('Computadora'), 'M4 5h16v11H4zM2 19h20'],
        [__('Escritorio'), 'M3 9h18M5 9v10M19 9v10M3 5h18v4H3z'],
        [__('Vehículo'), 'M5 13l2-5h10l2 5M4 13h16v5H4zM7 18v2M17 18v2M7.5 15.5h.01M16.5 15.5h.01'],
        [__('Maquinaria'), 'M12 8a4 4 0 100 8 4 4 0 000-8zM12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1'],
        [__('Servidor'), 'M4 4h16v6H4zM4 14h16v6H4zM8 7h.01M8 17h.01'],
        [__('Impresora'), 'M7 9V3h10v6M5 9h14v8H5zM7 14h10v7H7z'],
    ];
    $qr = 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM18 18h3v3h-3zM5.5 5.5h2v2h-2zM16.5 5.5h2v2h-2zM5.5 16.5h2v2h-2z';
@endphp
<x-svc.anim-frame :label="__('Activos fijos etiquetados con QR y conciliados con la contabilidad')" :title="__('Inventario de activos')" :tag="__('Oficina central')">
    <ul class="grid grid-cols-3 gap-2.5">
        @foreach ($assets as $i => [$name, $path])
            <li class="sa relative rounded-lg border border-[#EEEEEE] bg-[#FAFAFA] px-2 pt-4 pb-3 text-center" style="--d: {{ $i * .3 }}s">
                <svg class="mx-auto w-7 h-7 text-[#424242]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg>
                <span class="mt-2 block text-[11.5px] font-medium text-[#151515]">{{ $name }}</span>
                <span class="sa-pop absolute -top-2 -right-2 w-8 h-8 grid place-items-center rounded-md bg-white border border-[#DCDCDC] shadow-[0_4px_10px_-6px_rgb(0_0_0/.3)] text-[#151515]" style="--d: {{ 1.8 + $i * .35 }}s">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="{{ $qr }}"/></svg>
                </span>
                <span class="sa-pop mt-1.5 inline-flex items-center gap-1 font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10px] text-[#1A7F4B]" style="--d: {{ 3.4 + $i * .25 }}s">
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>AF-{{ str_pad($i + 101, 4, '0', STR_PAD_LEFT) }}
                </span>
            </li>
        @endforeach
    </ul>
    <div class="mt-4 grid grid-cols-2 gap-2">
        <div class="sa-pop rounded-lg border border-[#EEEEEE] px-3 py-2.5" style="--d: 5s">
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10.5px] text-[#6b6767]">{{ __('Etiquetados') }}</span>
            <p class="text-[18px] font-medium tabular-nums text-[#151515]">6 / 6</p>
        </div>
        <div class="sa-pop rounded-lg bg-[#151515] px-3 py-2.5 text-white" style="--d: 5.5s">
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10.5px] text-white/70">{{ __('Contabilidad') }}</span>
            <p class="text-[13px] font-medium">{{ __('Conciliado con los registros') }}</p>
        </div>
    </div>
</x-svc.anim-frame>
