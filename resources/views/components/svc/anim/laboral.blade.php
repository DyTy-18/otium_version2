{{-- Administración laboral: la planilla del mes se completa y recibe los sellos de las presentaciones. --}}
@php
    $people = [['AM', 78], ['JR', 64], ['LC', 86], ['PV', 55]];
    $stamps = [__('Ministerio de Trabajo'), __('Gestora'), __('Caja de Salud')];
@endphp
<x-svc.anim-frame :label="__('Planilla del mes completada y presentada ante el Ministerio de Trabajo, la Gestora y la Caja de Salud')" :title="__('Planilla · noviembre')" :tag="__('4 trabajadores')">
    <ul class="grid gap-2">
        @foreach ($people as $i => [$ini, $w])
            <li class="sa flex items-center gap-3" style="--d: {{ $i * .4 }}s">
                <span class="w-8 h-8 shrink-0 grid place-items-center rounded-full bg-[#F3F3F3] text-[11px] font-semibold text-[#424242]">{{ $ini }}</span>
                <span class="flex-1 h-2.5 rounded-full bg-[#F3F3F3] overflow-hidden"><span class="sa-grow-x block h-full rounded-full bg-[#DCDCDC]" style="width: {{ $w }}%; --d: {{ .3 + $i * .4 }}s"></span></span>
                <svg class="sa-pop w-4 h-4 text-primary" style="--d: {{ 1.6 + $i * .4 }}s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
            </li>
        @endforeach
    </ul>
    <div class="sa mt-4 flex items-center justify-between rounded-lg bg-[#FAFAFA] border border-[#EEEEEE] px-3.5 py-2.5" style="--d: 2.6s">
        <span class="text-[13px] font-semibold text-[#151515]">{{ __('Planilla validada') }}</span>
        <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] text-[#6b6767]">{{ __('Aprobada por su empresa') }}</span>
    </div>
    <ul class="mt-4 grid grid-cols-3 gap-2">
        @foreach ($stamps as $i => $s)
            <li class="sa-pop flex flex-col items-center gap-1.5 rounded-lg border-2 border-dashed border-primary/60 px-2 py-3 text-center rotate-[-2deg]" style="--d: {{ 3.6 + $i * .5 }}s">
                <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10px] font-semibold uppercase tracking-wider text-primary">{{ __('Presentado') }}</span>
                <span class="text-[11.5px] font-semibold leading-tight text-[#151515]">{{ $s }}</span>
            </li>
        @endforeach
    </ul>
</x-svc.anim-frame>
