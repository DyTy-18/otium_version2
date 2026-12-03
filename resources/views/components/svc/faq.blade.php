{{-- Preguntas frecuentes de un servicio (título a la izquierda, preguntas desplegables a la derecha). items: [[pregunta, respuesta], ...] --}}
@props(['items', 'title' => null, 'white' => false])

<x-faq-schema :items="$items" />

<section class="py-24 md:py-32 {{ $white ? 'bg-white' : 'bg-[#FAFAFA] border-y border-[#DCDCDC]' }}">
    <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.6fr)] gap-10 lg:gap-20">
        <div>
            <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-[#8C4F43]">{{ __('Dudas comunes') }}</p>
            <h2 class="mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance">{{ $title ?? __('Preguntas frecuentes') }}</h2>
        </div>
        <div class="border-t border-[#DCDCDC]">
            @foreach ($items as [$q, $a])
                <details class="group border-b border-[#DCDCDC]">
                    <summary class="flex items-center justify-between gap-6 py-5 text-[17px] font-medium text-[#151515] cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                        {{ $q }}
                        <span class="shrink-0 w-8 h-8 grid place-items-center rounded-full border border-[#DCDCDC] text-primary transition-[rotate] duration-200 ease-out group-open:rotate-45" aria-hidden="true">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M8 3v10M3 8h10"/></svg>
                        </span>
                    </summary>
                    <p class="pb-6 pr-14 text-[16px] leading-[1.6] text-[#424242]">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
