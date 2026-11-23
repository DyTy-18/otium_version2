{{-- Cierre compartido (reporte, punto 7.3: el mismo en todas las páginas): carbón liso, Diagnóstico gratuito + Consultorio. --}}
<section id="contact" class="py-20 md:py-24 bg-[#1E1C1B] text-white">
    <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_auto] gap-10 items-center">
        <div>
            <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-accent">{{ __('Diagnóstico gratuito') }}</p>
            <h2 class="mt-3 max-w-[22ch] text-[clamp(30px,3.4vw,44px)] font-medium leading-[1.15] tracking-[-0.025em] text-white text-balance">{{ __('¿Quiere ordenar las finanzas de su empresa?') }}</h2>
            <p class="mt-4 max-w-[56ch] text-[17px] leading-[1.6] text-white/75">{{ __('Escríbanos y uno de nuestros especialistas hará una primera revisión gratuita de su contabilidad, impuestos y reportes.') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold bg-brand-light text-[#151515] hover:bg-white transition-colors duration-200">{{ __('Agende su diagnóstico gratuito') }}</a>
            <a href="{{ route('services.consultorio') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold text-white shadow-[inset_0_0_0_1px_rgb(255_255_255/.4)] hover:bg-white/10 transition-colors duration-200">{{ __('Consultorio Otium') }}</a>
        </div>
    </div>
</section>
