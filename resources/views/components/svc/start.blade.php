{{-- Sección "Cómo empezamos": título + variables a la izquierda, tarjeta con CTA a la derecha. --}}
@props(['title', 'text', 'variables', 'cardTitle', 'cardText', 'ctaHref', 'ctaLabel'])

<section id="como-empezamos" class="py-24 md:py-32 bg-[#FAFAFA] border-t border-[#DCDCDC] scroll-mt-24">
    <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,.9fr)] gap-10 lg:gap-16 items-start">
        <div>
            <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-[#8C4F43]">{{ __('Cómo empezamos') }}</p>
            <h2 class="mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance">{{ $title }}</h2>
            <p class="mt-5 max-w-[62ch] text-[17px] leading-[1.6] text-[#424242]">{{ $text }}</p>
            <ul class="mt-7 flex flex-wrap gap-2" aria-label="{{ __('Variables para definir el alcance') }}">
                @foreach ($variables as $var)
                    <li class="px-3 py-1.5 rounded-full bg-white border border-[#DCDCDC] font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] text-[#424242]">{{ $var }}</li>
                @endforeach
            </ul>
        </div>
        <div class="rounded-lg border border-[#DCDCDC] bg-white px-7 lg:px-9 py-8">
            <h3 class="text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $cardTitle }}</h3>
            <p class="mt-4 mb-7 text-[15px] leading-relaxed text-[#424242]">{{ $cardText }}</p>
            <x-svc.btn :href="$ctaHref" external>{{ $ctaLabel }}</x-svc.btn>
        </div>
    </div>
</section>
