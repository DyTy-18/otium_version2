{{-- Panel lateral del hero: título + etiqueta y pasos numerados unidos por una línea fina. --}}
@props(['title', 'status' => null, 'steps', 'label' => null])

<aside class="rounded-lg border border-[#DCDCDC] bg-white shadow-[0_20px_40px_-24px_rgb(0_0_0/.25)] overflow-hidden" @if ($label) aria-label="{{ $label }}" @endif>
    <div class="flex items-center justify-between gap-4 px-6 md:px-7 py-5 border-b border-[#DCDCDC] bg-[#FAFAFA]">
        <strong class="text-[17px] font-semibold text-[#151515]">{{ $title }}</strong>
        @if ($status)
            <span class="shrink-0 px-2 py-1 rounded bg-brand-light font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-medium text-[#8C4F43]">{{ $status }}</span>
        @endif
    </div>
    <ol class="px-6 md:px-7 py-3">
        @foreach ($steps as $i => $s)
            <li class="relative grid grid-cols-[32px_1fr] gap-3.5 items-start py-3.5">
                @unless ($loop->last)
                    <span class="absolute left-[15.5px] top-[46px] -bottom-[2px] w-px bg-[#DCDCDC]" aria-hidden="true"></span>
                @endunless
                <span class="w-8 h-8 grid place-items-center rounded-full border font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-medium tabular-nums {{ $loop->first ? 'bg-primary border-primary text-white' : 'bg-white border-[#DCDCDC] text-primary' }}">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span>
                    <strong class="block text-[15px] font-semibold text-[#151515]">{{ $s['title'] }}</strong>
                    <small class="block mt-0.5 text-[13.5px] leading-snug text-[#4f5455]">{{ $s['desc'] }}</small>
                </span>
            </li>
        @endforeach
    </ol>
</aside>
