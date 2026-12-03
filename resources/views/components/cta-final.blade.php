{{-- Cierre compartido (el mismo en todas las páginas): carbón liso, "¿Qué necesita su empresa?" con dos caminos.
     En español: reunión sin costo y Consultorio Otium (sin precio: la tarifa se confirma por WhatsApp).
     En inglés (EN_Textos_Paginas_Ingles.md): free meeting y Otium Advisory. --}}
@php
    $paths = app()->getLocale() === 'en'
        ? [
            ['Free meeting', 'You are looking for a team to handle your accounting and taxes in Bolivia', 'A first conversation, at no cost, to understand your company and propose the right monthly service.', null, 'Book a free meeting', route('contact'), true],
            ['Otium Advisory', 'You are evaluating Bolivia before investing', 'Tell us what you need to find out and we will propose scope, deliverables and timing.', null, 'Describe your project', lroute('services.advisory') . '#consulta', false],
        ]
        : [
            ['Reunión sin costo', 'Busca que lleven su contabilidad o sus impuestos', 'Una primera conversación sin costo para conocer su empresa y proponerle el servicio mensual adecuado.', 'Sin costo', 'Agende una reunión sin costo', route('contact'), true],
            ['Consultorio Otium', 'Tiene una duda o un problema puntual', 'Una reunión con un especialista y un informe escrito con la normativa y los pasos a seguir.', 'Tarifa accesible · consulta + informe escrito', 'Ir al Consultorio', route('services.consultorio'), false],
        ];
@endphp
<section id="contact" class="py-20 md:py-24 bg-[#1E1C1B] text-white">
    <div class="container-2026">
        <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-accent">{{ __('Cómo empezar') }}</p>
        <h2 class="mt-3 max-w-[24ch] text-[clamp(30px,3.4vw,44px)] font-medium leading-[1.15] tracking-[-0.025em] text-white text-balance">{{ __('¿Qué necesita su empresa?') }}</h2>
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($paths as [$eyebrow, $title, $text, $note, $cta, $href, $primary])
                <div class="flex flex-col gap-2.5 rounded-lg border border-[#3A3735] p-6">
                    <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-accent">{{ $eyebrow }}</p>
                    <p class="text-[20px] font-semibold text-white">{{ $title }}</p>
                    <p class="text-[15px] leading-[1.6] text-white/75">{{ $text }}</p>
                    @if ($note)
                        <p class="mt-1 text-[15px] font-semibold text-white">{{ $note }}</p>
                    @endif
                    <a href="{{ $href }}" class="mt-auto self-start inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200 {{ $primary ? 'bg-brand-light text-[#151515] hover:bg-white' : 'text-white shadow-[inset_0_0_0_1px_rgb(255_255_255/.4)] hover:bg-white/10' }}">{{ $cta }}</a>
                </div>
            @endforeach
        </div>
    </div>
</section>
