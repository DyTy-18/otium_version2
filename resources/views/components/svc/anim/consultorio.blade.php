{{-- Consultorio: la consulta empieza por WhatsApp y termina en un informe escrito. --}}
<x-svc.anim-frame :label="__('Una consulta por WhatsApp que termina en un informe escrito')" :title="__('Consultorio Otium')" :tag="__('Consulta + informe')">
    <div class="grid gap-2.5">
        <p class="sa justify-self-end max-w-[80%] rounded-2xl rounded-br-sm bg-[#DCF8C6] px-3.5 py-2.5 text-[13px] leading-snug text-[#151515]" style="--d: 0s">{{ __('Recibí una notificación del SIN. ¿Qué debo hacer?') }}</p>
        <p class="sa justify-self-start max-w-[80%] rounded-2xl rounded-bl-sm bg-[#F3F3F3] px-3.5 py-2.5 text-[13px] leading-snug text-[#151515]" style="--d: .9s">{{ __('Agendemos una consulta. Traiga la notificación y sus formularios.') }}</p>
        <p class="sa justify-self-end inline-flex items-center gap-2 rounded-2xl rounded-br-sm bg-[#DCF8C6] px-3.5 py-2 text-[12.5px] text-[#151515]" style="--d: 1.8s">
            <svg class="w-4 h-4 text-[#424242]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7V3m8 4V3M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            {{ __('Martes, 10:00 · presencial') }}
        </p>
    </div>
    <div class="sa-pop mt-4 rounded-lg border border-[#DCDCDC] bg-white p-4 shadow-[0_12px_24px_-16px_rgb(0_0_0/.35)]" style="--d: 3s">
        <div class="flex items-center justify-between">
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-medium text-[#8C4F43]">{{ __('Informe de consulta') }}</span>
            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] text-[#6b6767]">{{ __('3 págs.') }}</span>
        </div>
        <p class="mt-2 text-[13.5px] font-semibold text-[#151515]">{{ __('Conclusión: puede responder en plazo, con descargo.') }}</p>
        <div class="mt-3 grid gap-1.5">
            @foreach ([92, 80, 86, 60] as $i => $w)
                <span class="sa-grow-x block h-1.5 rounded-full bg-[#EEEEEE]" style="width: {{ $w }}%; --d: {{ 3.4 + $i * .25 }}s"></span>
            @endforeach
        </div>
        <div class="mt-3 flex flex-wrap gap-1.5">
            @foreach ([__('Normativa'), __('Recomendaciones'), __('Próximos pasos')] as $i => $chip)
                <span class="sa-pop px-2 py-0.5 rounded bg-brand-light text-[10.5px] font-medium text-[#8C4F43]" style="--d: {{ 4.6 + $i * .3 }}s">{{ $chip }}</span>
            @endforeach
        </div>
    </div>
</x-svc.anim-frame>
