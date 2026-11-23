{{-- Proceso en pasos numerados: cabecera de sección y una fila de celdas con líneas finas (como el inicio). --}}
@props(['eyebrow', 'title', 'intro', 'steps'])

@php
    $cols = [4 => 'lg:grid-cols-4', 5 => 'lg:grid-cols-5', 6 => 'lg:grid-cols-6'][count($steps)] ?? 'lg:grid-cols-6';
@endphp
<x-svc.section-head :eyebrow="$eyebrow" :title="$title">{{ $intro }}</x-svc.section-head>

<ol class="grid grid-cols-1 md:grid-cols-3 {{ $cols }} gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
    @foreach ($steps as $i => $s)
        <li class="bg-white px-5 py-6">
            <span class="w-8 h-8 grid place-items-center rounded-full font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] font-medium tabular-nums {{ $loop->first ? 'bg-primary text-white' : 'bg-brand-light text-primary' }}">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <h3 class="mt-4 text-[16px] font-semibold leading-snug text-[#151515]">{{ $s['title'] }}</h3>
            <p class="mt-1.5 text-[14px] leading-relaxed text-[#424242]">{{ $s['desc'] }}</p>
        </li>
    @endforeach
</ol>

{{ $slot }}
