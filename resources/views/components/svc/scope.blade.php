{{-- "Alcance especial": trabajos que se cotizan aparte. --}}
@props(['eyebrow', 'title', 'items', 'note'])

<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,.9fr)_minmax(0,1.1fr)] gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
    <div class="bg-white px-7 lg:px-9 py-8">
        <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-[#8C4F43]">{{ $eyebrow }}</p>
        <h3 class="mt-3 text-[clamp(24px,2.4vw,30px)] font-medium leading-[1.2] tracking-[-0.015em] text-[#151515] text-balance">{{ $title }}</h3>
    </div>
    <div class="bg-white px-7 lg:px-9 py-8">
        <ul class="grid gap-2.5">
            @foreach ($items as $item)
                <li class="flex gap-3 text-[15px] text-[#424242]"><span class="text-primary" aria-hidden="true">—</span>{{ $item }}</li>
            @endforeach
        </ul>
        <p class="mt-5 pt-5 border-t border-[#EEEEEE] text-[15px] leading-relaxed font-medium text-[#151515]">{{ $note }}</p>
    </div>
</div>
