<x-layout
    title="{{ __('International | Otium es Independent Member of GGI') }}"
    description="{{ __('Otium acompaña a empresas locales y extranjeras desde Bolivia, con el respaldo de GGI, una alianza de firmas profesionales independientes en más de 120 países.') }}"
>
    {{-- International con la estética del inicio. Es la página que explica GGI y los tres caminos para empresas
         extranjeras o con operación fuera de Bolivia. Incluye el bloque "Empresas extranjeras" que salió del inicio. --}}
    @php
        // Mismos tokens que el inicio (welcome.blade.php).
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $chip = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium";
        $h2   = 'mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance';
        $body = 'text-[16px] leading-[1.6] text-[#424242]';
        $btn  = 'inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200';
        $rule = 'border-[#DCDCDC]';

        $wa = env('WHATSAPP_NUMBER', '59170654104');
        $waTalk = 'https://wa.me/' . $wa . '?text=' . rawurlencode(__('Hola, quiero hablar sobre mi operación internacional con Otium.'));
    @endphp

    {{-- Encabezado --}}
    <section class="relative pt-32 md:pt-40 pb-16 md:pb-24 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>

        <div class="relative container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,.85fr)] gap-12 lg:gap-16 items-center">
            <div>
                <nav aria-label="{{ __('Ruta') }}" class="{{ $chip }} text-[12px] text-[#6b6767]">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
                    <span aria-hidden="true" class="mx-1.5">/</span>
                    <span aria-current="page" class="text-[#151515]">International</span>
                </nav>
                <h1 class="mt-6 text-[clamp(40px,5.2vw,64px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515] text-balance">
                    {{ __('Experiencia internacional.') }} <span class="text-primary">{{ __('Conocimiento local.') }}</span>
                </h1>
                <p class="mt-6 max-w-[54ch] text-[18px] leading-[1.6] text-[#424242]">{{ __('Otium acompaña a empresas locales e internacionales desde sus oficinas en La Paz y Santa Cruz, con el respaldo de GGI — una alianza global de firmas profesionales independientes presentes en más de 120 países.') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#capacidades" class="{{ $btn }} bg-primary text-white hover:bg-[#962219]">{{ __('Conozca nuestras opciones internacionales') }}</a>
                    <a href="{{ $waTalk }}" target="_blank" rel="noopener" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">{{ __('Hable con Otium') }}</a>
                </div>
            </div>

            {{-- Credencial GGI --}}
            <div class="rounded-lg border {{ $rule }} bg-[#EEF7F8] p-7 lg:p-9">
                <p class="{{ $mono }}">{{ __('Red internacional') }}</p>
                <div class="mt-5 inline-block px-4 py-3 rounded-lg bg-white border border-[#CFE3E6]">
                    <img src="/images/ggi-independent-member.png" alt="GGI Independent Member" width="1000" height="319" class="h-12 w-auto">
                </div>
                <p class="mt-6 text-[20px] font-medium tracking-[-0.01em] text-[#151515]">{{ __('Otium es Independent Member of GGI') }}</p>
                <dl class="mt-6 grid grid-cols-2 gap-px bg-[#CFE3E6] border border-[#CFE3E6] rounded-lg overflow-hidden">
                    @foreach ([['120+', __('Países con firmas miembro')], ['2', __('Oficinas en Bolivia')]] as [$n, $label])
                        <div class="bg-white px-5 py-5 flex flex-col">
                            <dt class="mt-1.5 text-[13px] leading-snug text-[#424242]">{{ $label }}</dt>
                            <dd class="order-first text-[32px] font-medium leading-none tracking-[-0.03em] text-[#151515] tabular-nums">{{ $n }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    {{-- Tres caminos --}}
    <section id="capacidades" class="py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} scroll-mt-24">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">{{ __('Tres formas de acompañarle') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Dónde encaja su operación') }}</h2>
                <p class="mt-5 {{ $body }} text-[17px]">{{ __('Ya sea que una empresa extranjera esté entrando a Bolivia, o una empresa boliviana necesite soporte fuera del país, Otium tiene un camino claro para ambos casos.') }}</p>
            </div>
            <ul class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ([
                    ['Doing Business in Bolivia', __('Para empresas extranjeras que ingresan u operan en Bolivia: constitución legal, cumplimiento tributario, contabilidad y nómina bajo normativa boliviana, en su idioma.'), __('Ver guía completa'), route('doing-business')],
                    ['International Support', __('Para empresas que necesitan servicios, coordinación o especialistas fuera de Bolivia: acceso a la red GGI en América, Europa, Asia y Oceanía.'), __('Conocer el servicio'), route('international-support')],
                    ['Otium Advisory', __('Para empresas extranjeras que todavía evalúan Bolivia: inteligencia de mercado, búsqueda de socios y proveedores, y acompañamiento comercial local, antes de instalarse.'), __('Conocer el servicio'), route('services.advisory')],
                ] as $i => [$title, $desc, $cta, $href])
                    <li class="bg-white">
                        <a href="{{ $href }}" class="group h-full flex flex-col p-7 lg:p-9 hover:bg-[#FFF8F5] transition-colors duration-200">
                            <span class="{{ $chip }} text-primary tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-5 text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $title }}</h3>
                            <p class="mt-3 flex-1 {{ $body }}">{{ $desc }}</p>
                            <span class="mt-8 inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary">
                                {{ $cta }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Empresas extranjeras (salió del inicio): qué hacemos por una empresa que llega a Bolivia, con cifras.
         Fondo carbón liso (manual de marca). --}}
    <section id="empresas-extranjeras" class="py-24 md:py-32 bg-[#1E1C1B] text-white scroll-mt-24">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] gap-12 lg:gap-20 items-center">
            <div>
                <p class="{{ $chip }} text-accent">{{ __('Empresas extranjeras') }} · Doing Business in Bolivia</p>
                <h2 class="mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-white text-balance">{{ __('¿Su empresa quiere operar en Bolivia?') }}</h2>
                <p class="mt-5 max-w-[52ch] text-[17px] leading-[1.6] text-white/75">{{ __('Lo acompañamos en cada paso: constitución legal, NIT, impuestos y contabilidad, desde el primer día y en su idioma.') }}</p>
                <ul class="mt-8 space-y-3.5">
                    @foreach ([
                        __('Constitución de sucursal o sociedad nueva en Bolivia'),
                        __('Apostillas, poderes y documentación internacional'),
                        __('Contabilidad, impuestos y planillas bajo normativa boliviana'),
                    ] as $item)
                        <li class="flex items-start gap-3 text-[16px] text-white/90">
                            <svg class="w-5 h-5 mt-0.5 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('doing-business') }}" class="{{ $btn }} bg-brand-light text-[#151515] hover:bg-white">{{ __('Ver guía completa') }}</a>
                    <a href="{{ $waTalk }}" target="_blank" rel="noopener" class="{{ $btn }} text-white shadow-[inset_0_0_0_1px_rgb(255_255_255/.4)] hover:bg-white/10">{{ __('Hable con Otium') }}</a>
                </div>
            </div>

            <dl class="grid grid-cols-2 gap-px bg-white/15 border border-white/15 rounded-lg overflow-hidden">
                @foreach ([
                    ['25 %', __('Tasa del IUE para empresas')],
                    ['20', __('Días hábiles para constituir una empresa')],
                    ['3', __('Idiomas de atención')],
                    ['15+', __('Años trabajando con clientes internacionales')],
                ] as [$n, $label])
                    <div class="bg-[#1E1C1B] px-6 py-8 md:px-8 md:py-10 flex flex-col">
                        <dt class="mt-2 text-[14px] leading-snug text-white/70">{{ $label }}</dt>
                        <dd class="order-first text-[clamp(36px,4vw,52px)] font-medium leading-none tracking-[-0.03em] text-white tabular-nums">{{ $n }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Alcance global con GGI + beneficios --}}
    <section id="ggi" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)] gap-10 lg:gap-20 items-end">
                <div>
                    <p class="{{ $mono }}">{{ __('Credencial institucional') }}</p>
                    <h2 class="{{ $h2 }}">{{ __('Alcance global con GGI') }}</h2>
                </div>
                <p class="{{ $body }} text-[17px]">{{ __('Otium es Independent Member of GGI, una alianza internacional de firmas independientes de contabilidad, auditoría, impuestos, legal y asesoría financiera presente en más de 120 países. Gracias a esa membresía, nuestros clientes cuentan con especialistas locales de confianza donde operen, sin cambiar de equipo en Bolivia.') }}</p>
            </div>

            <div class="mt-14">
                <h3 class="text-[20px] font-medium tracking-[-0.01em] text-[#151515]">{{ __('Lo que gana su empresa') }}</h3>
                <ul class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                    @foreach ([
                        [__('Conocimiento del entorno local'), __('15+ años entendiendo el entorno legal, tributario y operativo boliviano.')],
                        [__('Acceso internacional'), __('Conexión directa con firmas miembro de GGI en más de 120 países.')],
                        [__('Coordinación entre países'), __('Un solo punto de contacto para coordinar equipos y firmas en distintas jurisdicciones.')],
                        [__('Asesoría independiente'), __('Cada firma miembro opera de forma independiente — el mismo criterio riguroso, sin importar el país.')],
                    ] as $i => [$t, $d])
                        <li class="bg-white px-6 py-7">
                            <span class="{{ $chip }} text-primary tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h4 class="mt-4 text-[17px] font-semibold text-[#151515]">{{ $t }}</h4>
                            <p class="mt-2 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- About GGI: texto oficial obligatorio (GGI Corporate Design Manual v4.0 §4.3).
         No traducir ni alterar el bloque en inglés sin validación previa de GGI. --}}
    <section id="about-ggi" class="py-24 md:py-28 bg-[#FAFAFA] border-t {{ $rule }}">
        <div class="container-2026">
            <p class="{{ $mono }}">About GGI</p>
            <div class="mt-6 rounded-lg border {{ $rule }} bg-white p-7 md:p-10">
                <div lang="en">
                    <h3 class="text-[20px] font-medium tracking-[-0.01em] text-[#151515]">GGI – your gateway to the global marketplace</h3>
                    <p class="mt-3 max-w-[74ch] text-[15px] leading-[1.7] text-[#424242]">As an independent member of GGI, one of the top ten international accounting, consulting and law firm alliances, our firm is able to deliver the best possible advice on a global scale. Through GGI we have access to experts around the world who are able to give advice on local regulations, compliance and go-to-market strategies.</p>
                    <p class="mt-3 max-w-[74ch] text-[15px] leading-[1.7] text-[#424242]">GGI's broad international presence opens up a gateway to the global marketplace for both us and our clients. Through our GGI membership we have access to high quality firms in nearly every major financial and commercial centre worldwide. This remarkable facility applies whether you are looking for business opportunities beyond national boundaries, or need international support in addition to services in your home market.</p>
                    <p class="mt-3 max-w-[74ch] text-[15px] leading-[1.7] text-[#424242]">We are here to help and support your success wherever your business takes you. For more information, visit GGI (<a href="https://www.ggi.com" target="_blank" rel="noopener" class="text-primary font-semibold hover:underline">www.ggi.com</a>) online.</p>

                    {{-- Wordmark exclusivo de esta página, junto al texto oficial — nunca en tarjetas, cartas ni publicidad (manual §4.4) --}}
                    <img src="{{ asset('images/ggi-wordmark.png') }}" alt="GGI — A Global Alliance of Independent Professional Firms" width="1500" height="167" loading="lazy"
                        class="block my-8 max-w-[280px] w-full h-auto">

                    <h3 class="text-[17px] font-semibold text-[#151515]">About GGI – Disclaimer</h3>
                    <p class="mt-3 max-w-[74ch] text-[13.5px] leading-[1.7] text-[#4f5455]">GGI is a global Alliance of independent professional firms. GGI Global Alliance AG, a company incorporated in accordance with the laws of Switzerland, operates solely as an administrative resource of the Alliance and therefore provides no legal, audit or other professional services of any type to third parties. Such services are provided solely by GGI member firms in their respective geographic areas. GGI and its member firms are legally distinct and separate entities. These entities are not and shall not be construed to be in the relationship of a parent firm, subsidiary, partner, joint venture, agent or a network. No member firm of GGI has any authority (actual, apparent, implied or otherwise) to obligate or bind GGI or any other GGI member firm in any manner whatsoever, equally, nor does GGI have any such authority to obligate or bind any member firm. All GGI members are independent firms, as such they all render their services entirely on their own account (including benefit and risk), without any involvement of GGI and/or other GGI member firms.</p>
                </div>
                <span class="block mt-5 text-[13px] italic text-[#6b6767]">{{ __('Publicado en inglés, según lo exige GGI para este texto.') }}</span>
            </div>
        </div>
    </section>

    <x-cta-final />
</x-layout>
