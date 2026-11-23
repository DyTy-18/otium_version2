{{-- Dos columnas de checks: lo que hace Otium y lo que aporta el cliente. --}}
@props(['otium', 'client', 'clientTitle' => null])

<div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
    @foreach ([
        ['Otium', 'bg-primary text-white', $otium, 'bg-white'],
        [$clientTitle ?? __('Su empresa'), 'bg-[#EEF7F8] text-[#2B6971]', $client, 'bg-white'],
    ] as [$who, $check, $items, $bg])
        <div class="{{ $bg }} px-7 lg:px-9 py-8">
            <h3 class="text-[22px] font-medium tracking-[-0.01em] text-[#151515]">{{ $who }}</h3>
            <ul class="mt-5 grid gap-3.5">
                @foreach ($items as $item)
                    <li class="grid grid-cols-[24px_1fr] gap-3 text-[15px] leading-relaxed text-[#424242]">
                        <span class="mt-0.5 w-6 h-6 grid place-items-center rounded-full {{ $check }}" aria-hidden="true">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</div>
