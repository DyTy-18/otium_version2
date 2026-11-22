{{-- Cierre / CTA final compartido (Brief Web Otium 2026, cambio 6): fondo carbón plano, trato de "usted". --}}
<section id="contact" class="py-24 bg-[#1E1C1B] text-white text-center">
    <div class="container-2026">
        <p class="mb-3 text-xs font-bold tracking-[.14em] uppercase text-accent" data-aos="fade-up">{{ __('Diagnóstico gratuito') }}</p>
        <h2 class="max-w-[22ch] mx-auto text-[clamp(28px,3.6vw,42px)] font-bold leading-[1.45] text-white" data-aos="fade-up">{{ __('¿Quiere ordenar las finanzas de su empresa?') }}</h2>
        <p class="max-w-[56ch] mx-auto mt-5 mb-7.5 text-[17px] text-mid" data-aos="fade-up" data-aos-delay="100">{{ __('Escríbanos y uno de nuestros especialistas hará una primera revisión gratuita de su contabilidad, impuestos y reportes.') }}</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-5.5 py-3.25 rounded-md bg-primary text-white font-semibold hover:bg-[#962219] transition-colors" data-aos="fade-up" data-aos-delay="200">
            {{ __('Agende su diagnóstico gratuito') }}
        </a>
    </div>
</section>
