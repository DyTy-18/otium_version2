{{-- Gestión tributaria: los formularios del mes se revisan y se presentan antes del vencimiento. --}}
@php
    $rows = [['F-200', __('IVA')], ['F-400', __('IT')], ['F-500', __('IUE')], ['RC-IVA', __('Dependientes')]];
@endphp
<x-svc.anim-frame :label="__('Formularios del mes revisados y presentados antes del vencimiento')" :title="__('Obligaciones · noviembre')" :tag="__('Vence 13–22')">
    <ul class="grid gap-2.5">
        @foreach ($rows as $i => [$form, $name])
            <li class="sa flex items-center gap-3 rounded-lg border border-[#EEEEEE] px-3.5 py-3" style="--d: {{ $i * .45 }}s">
                <span class="w-16 shrink-0 font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-[#151515]">{{ $form }}</span>
                <span class="flex-1 text-[13px] text-[#4f5455]">{{ $name }}</span>
                <span class="relative h-6 w-[104px] shrink-0">
                    <span class="absolute inset-0 grid place-items-center rounded-full bg-[#F3F3F3] text-[11px] font-medium text-[#6b6767]">{{ __('Pendiente') }}</span>
                    <span class="sa-pop absolute inset-0 grid place-items-center rounded-full bg-[#FFF3EE] text-[11px] font-semibold text-[#8C4F43]" style="--d: {{ 2 + $i * .45 }}s">{{ __('Revisado') }}</span>
                    <span class="sa-pop absolute inset-0 flex items-center justify-center gap-1 rounded-full bg-primary text-[11px] font-semibold text-white" style="--d: {{ 3.8 + $i * .45 }}s">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>{{ __('Presentado') }}
                    </span>
                </span>
            </li>
        @endforeach
    </ul>
    <div class="mt-5">
        <div class="flex justify-between font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] text-[#6b6767]"><span>{{ __('Día 1') }}</span><span class="text-primary">{{ __('Vencimiento') }}</span></div>
        <div class="mt-1.5 h-2 rounded-full bg-[#F3F3F3] overflow-hidden"><div class="sa-grow-x h-full w-[78%] rounded-full bg-primary" style="--d: .2s"></div></div>
        <p class="sa-pop mt-3 text-[13px] font-semibold text-[#151515]" style="--d: 5.8s">{{ __('Todo presentado antes del vencimiento.') }}</p>
    </div>
</x-svc.anim-frame>
