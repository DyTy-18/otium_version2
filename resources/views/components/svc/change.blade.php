{{-- Comparación "Sin proceso estructurado" / "Con Otium" en una tabla de líneas finas. $pairs = [[antes, después], ...] --}}
@props(['pairs'])

<div class="rounded-lg border border-[#DCDCDC] overflow-hidden">
    <div class="hidden md:grid grid-cols-2 gap-px bg-[#DCDCDC] border-b border-[#DCDCDC]">
        <span class="bg-[#FAFAFA] px-7 py-3.5 font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-[#6b6767]">{{ __('Sin proceso estructurado') }}</span>
        <span class="bg-[#FFF3EE] px-7 py-3.5 font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-[#8C4F43]">{{ __('Con Otium') }}</span>
    </div>
    <div class="grid gap-px bg-[#DCDCDC]">
        @foreach ($pairs as [$before, $after])
            <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC]">
                <p class="bg-white px-7 py-5 text-[15px] leading-relaxed text-[#6b6767]">
                    <span class="md:hidden block mb-1 font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] text-[#6b6767]">{{ __('Sin proceso estructurado') }}</span>
                    {{ $before }}
                </p>
                <p class="bg-white px-7 py-5 text-[15px] leading-relaxed font-medium text-[#151515] flex gap-3">
                    <svg class="w-5 h-5 mt-0.5 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                    <span><span class="md:hidden block mb-1 font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-normal text-[#8C4F43]">{{ __('Con Otium') }}</span>{{ $after }}</span>
                </p>
            </div>
        @endforeach
    </div>
</div>
