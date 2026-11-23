{{-- QuickBooks: los movimientos entran a QuickBooks y Otium los concilia con el SIN y los estados financieros. --}}
@php
    $rows = [[__('Venta · factura 1045'), '+ 12.400'], [__('Banco · depósito'), '+ 8.950'], [__('Compra · proveedor'), '− 3.210'], [__('Sueldos · noviembre'), '− 18.300']];
    $outs = [[__('Conciliado con el SIN'), 'M9 12l2 2 4-4M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z'], [__('Estados financieros'), 'M5 20V11M12 20V5M19 20v-6'], [__('Respaldo en SharePoint'), 'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z']];
@endphp
<x-svc.anim-frame :label="__('Movimientos registrados en QuickBooks y conciliados con el SIN')" title="QuickBooks Online" :tag="__('Bolivia')">
    <div class="flex items-center gap-2.5">
        <span class="w-8 h-8 shrink-0 [&>svg]:w-8 [&>svg]:h-8"><x-tool-logo name="QuickBooks" /></span>
        <span class="text-[14px] font-semibold text-[#151515]">{{ __('Movimientos del mes') }}</span>
    </div>
    <ul class="mt-4 rounded-lg border border-[#EEEEEE] divide-y divide-[#EEEEEE]">
        @foreach ($rows as $i => [$t, $amount])
            <li class="sa flex items-center justify-between gap-3 px-3.5 py-2.5" style="--d: {{ $i * .5 }}s">
                <span class="text-[13px] text-[#424242]">{{ $t }}</span>
                <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium tabular-nums {{ str_starts_with($amount, '+') ? 'text-[#1A7F4B]' : 'text-[#151515]' }}">{{ $amount }}</span>
            </li>
        @endforeach
    </ul>
    <svg class="mx-auto my-2 w-6 h-6 text-primary sa-pop" style="--d: 2.4s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
    <ul class="grid grid-cols-3 gap-2">
        @foreach ($outs as $i => [$t, $path])
            <li class="sa-pop flex flex-col items-center gap-2 rounded-lg border border-[#F2CDBF] bg-[#FFF8F5] px-2 py-3 text-center" style="--d: {{ 3 + $i * .5 }}s">
                <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg>
                <span class="text-[11.5px] font-semibold leading-tight text-[#151515]">{{ $t }}</span>
            </li>
        @endforeach
    </ul>
</x-svc.anim-frame>
