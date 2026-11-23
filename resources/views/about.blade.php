<x-layout
    title="Nosotros: equipo y forma de trabajo | Otium"
    description="Conozca al equipo de Otium en La Paz y Santa Cruz: contabilidad, impuestos y consultoría con criterio profesional y herramientas digitales."
>
    {{-- Nosotros con la estética del inicio. Es la página del equipo: historia, Zaulo y Brian, propósito y valores,
         sectores (salió del inicio) y registros profesionales. El método vive en Servicios; GGI, en International. --}}
    @php
        // Mismos tokens que el inicio (welcome.blade.php).
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $chip = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium";
        $h2   = 'mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance';
        $body = 'text-[16px] leading-[1.6] text-[#424242]';
        $btn  = 'inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200';
        $link = 'inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#151515] underline decoration-[#DCDCDC] underline-offset-4 hover:decoration-primary transition-[text-decoration-color] duration-200';
        $rule = 'border-[#DCDCDC]';
        $icon = fn ($d) => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="'.$d.'"/></svg>';
    @endphp

    {{-- Encabezado: foto de la cumbre (reemplaza la imagen 3D, punto 7.5 del reporte) --}}
    <section class="relative pt-32 md:pt-40 pb-16 md:pb-24 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>

        <div class="relative container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] gap-12 lg:gap-16 items-center">
            <div>
                <nav aria-label="{{ __('Ruta') }}" class="{{ $chip }} text-[12px] text-[#6b6767]">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
                    <span aria-hidden="true" class="mx-1.5">/</span>
                    <span aria-current="page" class="text-[#151515]">{{ __('Nosotros') }}</span>
                </nav>
                <h1 class="mt-6 text-[clamp(40px,5.2vw,64px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515]">{{ __('Sobre') }} <span class="text-primary">Otium</span></h1>
                <p class="mt-6 max-w-[50ch] text-[18px] leading-[1.6] text-[#424242]">{{ __('Contabilidad, impuestos y consultoría con criterio profesional, desde 2011. Acompañamos a empresas que buscan ordenar su gestión contable, tributaria y documental, entender mejor sus números y decidir con más respaldo.') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="{{ $btn }} bg-primary text-white hover:bg-[#962219]">{{ __('Agende su diagnóstico gratuito') }}</a>
                    <a href="{{ route('services.index') }}" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">{{ __('Ver servicios') }}</a>
                </div>
            </div>
            <figure>
                <img src="/images/otium/chouse/img_seccion_porqueelegrinos.webp" alt="{{ __('Brian y Marco, del equipo de Otium, con la bandera de la firma en una cumbre de los Andes bolivianos') }}"
                     width="1200" height="675" fetchpriority="high" class="w-full aspect-[16/9] object-cover rounded-lg border {{ $rule }}">
                <figcaption class="mt-3 text-[13px] text-[#4f5455]">{{ __('Brian y Marco, del equipo de Otium, en una cumbre de los Andes bolivianos.') }}</figcaption>
            </figure>
        </div>
    </section>

    {{-- Historia --}}
    <section class="py-24 md:py-32 bg-white border-t {{ $rule }}">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-12 lg:gap-20 items-center">
            <div>
                <p class="{{ $mono }}">{{ __('Nuestra historia') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Una forma distinta de acompañar la gestión empresarial') }}</h2>
                <p class="mt-6 {{ $body }} text-[17px]">{{ __('Otium nace en 2011 con la idea de ofrecer servicios contables, tributarios y de auditoría más cercanos y ordenados, apoyados en tecnología.') }}</p>
                <p class="mt-4 {{ $body }} text-[17px]">{{ __('En sus primeros años, la firma acompañó a empresas en contabilidad mensual, auditoría y asesoramiento tributario. Con el tiempo pasó a un modelo de outsourcing contable digital, con Microsoft 365, SharePoint, reportes de gestión y procesos documentales que se pueden seguir paso a paso.') }}</p>
                <p class="mt-4 {{ $body }} text-[17px]">{{ __('Hoy trabajamos desde Santa Cruz y La Paz con empresas locales y extranjeras que operan en Bolivia.') }}</p>

                {{-- GGI: solo el resumen; el detalle está en International --}}
                <div class="mt-8 flex items-center gap-5 rounded-lg border {{ $rule }} bg-[#EEF7F8] p-5">
                    <span class="shrink-0 px-3 py-2 rounded-md bg-white border border-[#CFE3E6]"><img src="/images/ggi-independent-member.png" alt="GGI Independent Member" width="1000" height="319" loading="lazy" class="h-8 w-auto"></span>
                    <div>
                        <p class="text-[15px] font-semibold text-[#151515]">{{ __('Otium es Independent Member of GGI') }}</p>
                        <a href="{{ route('international') }}" class="mt-1 {{ $link }} text-[14px]">{{ __('Conocer nuestro alcance internacional') }} <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </div>
            <figure>
                <img src="/images/otium/about-us/about_us.webp" alt="{{ __('Integrantes del equipo de Otium en la oficina') }}" width="1448" height="1086" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-lg border {{ $rule }}">
            </figure>
        </div>
    </section>

    {{-- Equipo: Zaulo y Brian, con foto en blanco y negro, LinkedIn y WhatsApp --}}
    @php
        $team = [
            ['Zaulo Vásquez', 'zaulo-vasquez_bn.webp', __('Manager · Impuestos, consultoría y datos'), 'Santa Cruz', 'https://www.linkedin.com/in/zaulo-vasquez/', '59170654104',
                __('Zaulo acompaña a empresas en temas contables y tributarios, combinando experiencia en distintos modelos de negocio con consultoría empresarial, análisis de datos y herramientas digitales. Su trabajo parte del cumplimiento y la revisión de riesgos, y se extiende al control de gestión, la automatización y la toma de decisiones con más respaldo. Fuera de la oficina estudia filosofía y dedica tiempo a la historia griega y romana.')],
            ['Brian Jauregui', 'brian-jauregui_bn.webp', __('Manager · Impuestos, auditoría y finanzas'), 'La Paz', 'https://www.linkedin.com/in/brian-jauregui-oc/', '59172505583',
                __('Brian acompaña a empresas en gestión tributaria, auditoría y finanzas, con experiencia en contingencias tributarias, auditorías financieras y proyectos especiales bajo NIIF. Desde la oficina de La Paz trabaja con empresas que necesitan cumplimiento, criterio técnico y una lectura clara de sus riesgos financieros y fiscales. Conoce a fondo el mundo de las historietas y, en su tiempo libre, juega fútbol y videojuegos en línea.')],
        ];
    @endphp
    <section id="equipo" class="py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} scroll-mt-24">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">{{ __('Equipo') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Las personas que atienden su empresa') }}</h2>
            </div>
            <div class="mt-14 grid grid-cols-1 lg:grid-cols-2 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ($team as [$name, $photo, $role, $city, $linkedin, $wa, $bio])
                    <article class="bg-white p-7 lg:p-10 flex flex-col">
                        <div class="flex items-center gap-5">
                            <img src="/images/equipo/{{ $photo }}" alt="{{ $name }}, Manager de Otium" width="112" height="112" loading="lazy" class="w-24 h-24 lg:w-28 lg:h-28 rounded-full object-cover shrink-0 border {{ $rule }}">
                            <div>
                                <h3 class="text-[22px] font-medium tracking-[-0.01em] text-[#151515]">{{ $name }}</h3>
                                <p class="mt-1 text-[15px] font-medium text-primary">{{ $role }}</p>
                                <p class="mt-1.5 {{ $chip }} text-[12px] text-[#6b6767]">{{ $city }}, Bolivia</p>
                            </div>
                        </div>
                        <p class="mt-6 flex-1 {{ $body }}">{{ $bio }}</p>
                        <div class="mt-7 pt-5 border-t border-[#EEEEEE] flex flex-wrap gap-3">
                            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="{{ $btn }} bg-[#151515] text-white hover:bg-primary gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                {{ __('WhatsApp') }}
                            </a>
                            <a href="{{ $linkedin }}" target="_blank" rel="noopener" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#DCDCDC] hover:shadow-[inset_0_0_0_1px_#151515] gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                LinkedIn
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Propósito y valores --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">{{ __('Lo que nos mueve') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Propósito y valores') }}</h2>
            </div>

            <div class="mt-14 grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ([
                    [__('Nuestro propósito'), __('Ayudamos a ordenar la gestión contable, tributaria y documental de las empresas mediante criterio profesional y herramientas digitales.')],
                    [__('Nuestra mirada al futuro'), __('Buscamos acompañar a empresas que quieren ordenar su gestión, entender mejor sus números y tomar decisiones con mayor respaldo.')],
                ] as [$t, $d])
                    <div class="bg-[#FFF3EE] px-7 lg:px-10 py-9">
                        <h3 class="{{ $chip }} text-[#8C4F43]">{{ $t }}</h3>
                        <p class="mt-4 text-[clamp(20px,1.9vw,24px)] font-normal leading-[1.4] tracking-[-0.01em] text-[#151515] text-pretty">{{ $d }}</p>
                    </div>
                @endforeach
            </div>

            <ul class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ([
                    [__('Compromiso con el resultado'), __('Nos hacemos cargo del trabajo asumido y cuidamos que cada entrega tenga sentido para el cliente.')],
                    [__('Transparencia'), __('Trabajamos con comunicación clara, criterios visibles y respaldo documental.')],
                    [__('Criterio profesional'), __('No nos limitamos a procesar información: analizamos, revisamos y advertimos riesgos relevantes.')],
                    [__('Orden y trazabilidad'), __('Buscamos que la información, los documentos y los procesos puedan seguirse con claridad.')],
                    [__('Tecnología con criterio humano'), __('Usamos herramientas digitales para mejorar el orden y la eficiencia, sin reemplazar el juicio profesional.')],
                    [__('Aprendizaje continuo'), __('Actualizamos nuestra forma de trabajar para responder mejor a los cambios normativos, tecnológicos y empresariales.')],
                ] as $i => [$t, $d])
                    <li class="bg-white px-6 lg:px-8 py-8">
                        <span class="{{ $chip }} text-primary tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-4 text-[18px] font-semibold text-[#151515]">{{ $t }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</p>
                    </li>
                @endforeach
            </ul>

            {{-- El método completo está en Servicios; aquí solo el apunte sobre IA y el enlace --}}
            <div class="mt-6 flex flex-col md:flex-row md:items-center justify-between gap-4 rounded-lg border {{ $rule }} bg-[#FAFAFA] px-6 py-5">
                <p class="{{ $body }} max-w-[80ch]"><strong class="font-semibold text-[#151515]">{{ __('Uso de inteligencia artificial:') }}</strong> {{ __('usamos herramientas de IA como apoyo interno para revisar, organizar y analizar información. No reemplazan el criterio profesional del equipo.') }}</p>
                <a href="{{ route('services.index') }}#como-trabajamos" class="shrink-0 inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary group">
                    {{ __('Cómo trabajamos') }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Sectores (salió del inicio) --}}
    <section class="py-24 md:py-28 bg-[#FAFAFA] border-y {{ $rule }}">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">{{ __('Experiencia sectorial') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Sectores en los que trabajamos') }}</h2>
                <p class="mt-5 {{ $body }} text-[17px]">{{ __('Trabajamos con empresas locales y extranjeras en Bolivia, de rubros muy distintos.') }}</p>
            </div>
            <ul class="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ([__('Comercio'), __('Servicios profesionales'), __('Industria'), __('Gastronomía y alimentos'), __('Importación y distribución'), __('Construcción e inmobiliario'), __('Tecnología'), __('Exportadores'), __('Asociaciones y fundaciones'), __('Restaurantes y franquicias'), __('Empresas extranjeras en Bolivia')] as $sector)
                    <li class="px-5 py-6 flex items-center {{ $loop->last ? 'bg-[#FFF3EE]' : 'bg-white' }}">
                        <span class="text-[16px] font-medium {{ $loop->last ? 'text-primary' : 'text-[#151515]' }}">{{ $sector }}</span>
                    </li>
                @endforeach
                <li class="bg-white">
                    <a href="{{ route('international') }}#empresas-extranjeras" class="h-full px-5 py-6 flex items-center gap-2 text-[16px] font-semibold text-[#151515] hover:bg-[#F6F6F6] transition-colors duration-200">{{ __('¿Viene de afuera?') }} <span aria-hidden="true">→</span></a>
                </li>
            </ul>
        </div>
    </section>

    {{-- Registros profesionales --}}
    <section class="py-24 md:py-28 bg-white">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">{{ __('Registros profesionales') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Firma y profesionales habilitados') }}</h2>
            </div>
            <dl class="mt-12 max-w-[900px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ([
                    [__('Firma registrada'), 'CAUB', __('Colegio de Auditores de Bolivia'), 'M3 9.5 12 4l9 5.5M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18'],
                    [__('Profesionales registrados'), 'CAULP · CAUCRUZ · CAUB', __('Colegios de auditores de La Paz, de Santa Cruz y de Bolivia'), 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
                ] as [$k, $v, $d, $path])
                    <div class="bg-white px-7 lg:px-9 py-8 flex flex-col">
                        <span class="w-10 h-10 grid place-items-center rounded-lg bg-brand-light text-primary">{!! $icon($path) !!}</span>
                        <dt class="mt-5 {{ $chip }} text-[12px] text-[#8C4F43]">{{ $k }}</dt>
                        <dd class="mt-2">
                            <span class="block text-[24px] font-medium tracking-[-0.01em] text-[#151515]">{{ $v }}</span>
                            <span class="block mt-1 text-[15px] text-[#424242]">{{ $d }}</span>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <x-cta-final />
</x-layout>
