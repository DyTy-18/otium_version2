<x-layout
    title="Servicios de contabilidad, impuestos y auditoría | Otium"
    description="Outsourcing contable, gestión tributaria, auditoría, administración laboral, QuickBooks, SharePoint y constitución de empresas en Bolivia."
>
    {{-- Servicios con la estética del inicio (líneas finas, etiquetas monoespaciadas). Es la página que explica el método:
         catálogo, "Cómo trabajamos" (enfoque + por qué elegirnos + herramientas), proceso y preguntas frecuentes. --}}
    @push('meta')
        <style>
            .v3-grid {
                background-image: linear-gradient(#ECE9E7 1px, transparent 1px), linear-gradient(90deg, #ECE9E7 1px, transparent 1px);
                background-size: 44px 44px;
                background-position: center top;
            }
        </style>
    @endpush
    @php
        // Mismos tokens que el inicio (welcome.blade.php).
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $chip = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium";
        $h2   = 'mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance';
        $body = 'text-[16px] leading-[1.6] text-[#424242]';
        $btn  = 'inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200';
        $rule = 'border-[#DCDCDC]';
        $icon = fn ($d) => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="'.$d.'"/></svg>';
    @endphp

    {{-- Encabezado --}}
    <section class="relative pt-32 md:pt-40 pb-16 md:pb-20 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>

        <div class="relative container-2026">
            <nav aria-label="{{ __('Ruta') }}" class="{{ $chip }} text-[12px] text-[#6b6767]">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
                <span aria-hidden="true" class="mx-1.5">/</span>
                <span aria-current="page" class="text-[#151515]">{{ __('Servicios') }}</span>
            </nav>
            <h1 class="mt-6 max-w-[18ch] text-[clamp(40px,5.2vw,64px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515] text-balance">{{ __('Servicios de contabilidad, impuestos y auditoría') }}</h1>
            <p class="mt-6 max-w-[56ch] text-[18px] leading-[1.6] text-[#424242]">{{ __('Contabilidad, impuestos, auditoría y gestión digital para empresas en Bolivia, con el mismo equipo todos los meses.') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="{{ $btn }} bg-primary text-white hover:bg-[#962219]">{{ __('Agende una reunión sin costo') }}</a>
                <a href="#como-trabajamos" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">{{ __('Cómo trabajamos') }}</a>
            </div>
        </div>
    </section>

    {{-- Catálogo (config/services_catalog.php) --}}
    <section class="pb-24 md:pb-32 bg-white" aria-labelledby="catalogo-servicios">
        <div class="container-2026">
            <h2 id="catalogo-servicios" class="sr-only">{{ __('Catálogo de servicios') }}</h2>
            <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach (config('services_catalog') as $service)
                    <li class="bg-white">
                        <a href="{{ route($service['route']) }}" class="group h-full flex flex-col p-7 lg:p-8 hover:bg-[#FFF8F5] transition-colors duration-200">
                            <span class="flex items-center justify-between gap-3">
                                <span class="w-11 h-11 grid place-items-center rounded-lg bg-brand-light text-primary [&>svg]:w-5 [&>svg]:h-5" aria-hidden="true"><x-service-icon :name="$service['icon']" /></span>
                                @if (! empty($service['new']))
                                    <span class="px-1.5 py-0.5 rounded bg-primary text-white text-[10px] font-bold tracking-widest uppercase">{{ __('Nuevo') }}</span>
                                @endif
                            </span>
                            <h3 class="mt-6 text-[20px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ __($service['name']) }}</h3>
                            <p class="mt-2.5 flex-1 text-[15px] leading-relaxed text-[#424242]">{{ __($service['desc']) }}</p>
                            <span class="mt-6 inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary">
                                {{ __('Ver servicio') }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                            </span>
                        </a>
                    </li>
                @endforeach
                <li class="bg-[#151515]">
                    <a href="{{ route('contact') }}" class="group h-full flex flex-col p-7 lg:p-8 text-white hover:bg-primary transition-colors duration-200">
                        <span class="{{ $chip }} text-[12px] text-accent group-hover:text-white transition-colors duration-200">{{ __('Reunión sin costo') }}</span>
                        <span class="mt-6 text-[20px] font-medium leading-snug tracking-[-0.01em]">{{ __('¿No sabe cuál necesita?') }}</span>
                        <span class="mt-2.5 flex-1 text-[15px] leading-relaxed text-white/75 group-hover:text-white/90 transition-colors duration-200">{{ __('Revisamos su caso sin costo y le recomendamos por dónde empezar.') }}</span>
                        <span class="mt-6 inline-flex items-center gap-1.5 text-[15px] font-semibold">
                            {{ __('Agende una reunión sin costo') }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    {{-- Cómo trabajamos: enfoque (salió del inicio), por qué elegirnos y herramientas, en un solo bloque --}}
    @php
        $pillars = [
            [__('Cierres contables a tiempo'), __('Cerramos su contabilidad cada mes en fechas acordadas, para que tenga sus números cuando los necesita.'), 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            [__('Cumplimiento tributario'), __('Revisamos cada declaración antes de presentarla y le avisamos de los vencimientos con anticipación.'), 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            [__('Integración de sistemas'), __('Conectamos QuickBooks u Odoo con Microsoft 365, SharePoint y Power BI.'), 'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z'],
            [__('Trazabilidad documental'), __('Sus documentos ordenados en SharePoint. Los encuentra desde donde esté, sin buscar en correos.'), 'M3 7a2 2 0 012-2h3l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7zM8 13h8'],
            [__('Tableros en Power BI'), __('Ventas, gastos, impuestos y flujo de caja en un tablero que su gerencia entiende.'), 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            [__('Acompañamiento estratégico'), __('Además de cumplir con el SIN, le ayudamos a entender sus números y a decidir con ellos.'), 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
        ];
        $reasons = [
            [__('Cierre antes del día 10'), __('Con la información a tiempo, el día 10 usted ya tiene el mes cerrado y el reporte para gerencia.'), 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            [__('Siempre el mismo equipo'), __('Su contador, su especialista tributario y su analista son las mismas personas todos los meses.'), 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            [__('Dos oficinas, un solo equipo'), __('Lo atendemos en persona en La Paz o en Santa Cruz, con los mismos procesos en las dos ciudades.'), 'M12 21s7-6.5 7-11.5a7 7 0 00-14 0C5 14.5 12 21 12 21zM12 11.8a2.3 2.3 0 100-4.6 2.3 2.3 0 000 4.6z'],
            [__('Firma registrada ante el CAUB'), __('Estamos habilitados para emitir dictámenes de auditoría, además de llevar su contabilidad e impuestos.'), 'M3 9.5 12 4l9 5.5M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18'],
        ];
        $techRoles = [
            'QuickBooks'    => __('Contabilidad en la nube'),
            'Odoo'          => __('ERP y contabilidad'),
            'Excel'         => __('Análisis y conciliaciones'),
            'Microsoft 365' => __('Correo y trabajo en equipo'),
            'SharePoint'    => __('Documentos y archivo'),
            'Power BI'      => __('Tableros para gerencia'),
        ];
    @endphp
    <section id="como-trabajamos" class="relative py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} overflow-hidden scroll-mt-24">
        <div class="v3-grid absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="relative container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">{{ __('Cómo trabajamos') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Nuestro enfoque') }}</h2>
            </div>

            <ul class="mt-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ($pillars as [$t, $d, $path])
                    <li class="bg-white px-6 lg:px-8 py-8">
                        <span class="w-10 h-10 grid place-items-center rounded-lg border {{ $rule }} text-[#151515]">{!! $icon($path) !!}</span>
                        <h3 class="mt-5 text-[18px] font-semibold text-[#151515]">{{ $t }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</p>
                    </li>
                @endforeach
            </ul>

            {{-- Por qué elegirnos: compromisos concretos, sin repetir los pilares --}}
            <div class="mt-16">
                <h3 class="text-[20px] font-medium tracking-[-0.01em] text-[#151515]">{{ __('Por qué elegirnos') }}</h3>
                <ul class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                    @foreach ($reasons as [$t, $d, $path])
                        <li class="bg-white px-6 py-7">
                            <span class="w-10 h-10 grid place-items-center rounded-lg bg-brand-light text-primary">{!! $icon($path) !!}</span>
                            <span class="mt-5 block text-[17px] font-semibold text-[#151515]">{{ $t }}</span>
                            <span class="mt-2 block text-[15px] leading-relaxed text-[#424242]">{{ $d }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Herramientas: las mismas del hero del inicio --}}
            <div class="mt-16">
                <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                    <h3 class="text-[20px] font-medium tracking-[-0.01em] text-[#151515]">{{ __('Trabajamos con la tecnología que ya conoce') }}</h3>
                    <p class="{{ $body }}">{{ __('O le ayudamos a adoptarla.') }}</p>
                </div>
                <ul class="mt-5 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                    @foreach ($techRoles as $name => $role)
                        <li class="bg-white flex items-center gap-3 px-4 py-4">
                            <span class="shrink-0 w-9 h-9 grid place-items-center [&>svg]:w-8 [&>svg]:h-8" aria-hidden="true"><x-tool-logo :name="$name" /></span>
                            <span class="min-w-0">
                                <span class="block text-[15px] font-semibold text-[#151515]">{{ $name }}</span>
                                <span class="block {{ $chip }} text-[11px] leading-snug text-[#6b6767]">{{ $role }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Reporte mensual (componente interactivo en Outsourcing contable) --}}
            <div class="mt-10 flex flex-wrap items-center justify-between gap-4 rounded-lg border {{ $rule }} bg-white px-6 py-5">
                <p class="{{ $body }}">{{ __('¿Quiere ver lo que recibe su gerencia cada mes?') }}</p>
                <a href="{{ route('services.outsourcing') }}#reporte" class="inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary group">
                    {{ __('Pruebe el reporte mensual') }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Proceso --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">{{ __('Cómo empezamos') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Nuestro proceso') }}</h2>
            </div>
            <ol class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ([
                    [__('Diagnóstico'), __('Revisamos cómo están hoy su contabilidad, sus impuestos y sus reportes, y definimos juntos el alcance del trabajo.')],
                    [__('Propuesta y puesta en marcha'), __('Le enviamos una propuesta con alcance y tarifa. Si la acepta, ordenamos la información pendiente y empezamos con su equipo.')],
                    [__('Seguimiento mensual'), __('Cada mes recibe el cierre, las declaraciones y el reporte para gerencia, y nos reunimos cuando hace falta revisar algo.')],
                ] as $i => [$title, $desc])
                    <li class="bg-white px-6 lg:px-8 py-8">
                        <span class="{{ $chip }} text-primary tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-5 text-[20px] font-medium tracking-[-0.01em] text-[#151515]">{{ $title }}</h3>
                        <p class="mt-2.5 text-[15px] leading-relaxed text-[#424242]">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Preguntas frecuentes --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-t {{ $rule }}">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.6fr)] gap-10 lg:gap-20">
            <div>
                <p class="{{ $mono }}">{{ __('Dudas comunes') }}</p>
                <h2 class="{{ $h2 }}">{{ __('Preguntas frecuentes') }}</h2>
            </div>
            <div class="border-t {{ $rule }}">
                @php $faqs = [
                    [__('¿Trabajan con empresas de todos los tamaños?'), __('Sí, adaptamos nuestros servicios tanto para startups y PYMES como para grandes corporaciones.')],
                    [__('¿Ofrecen servicios internacionales?'),          __('Sí, contamos con experiencia en normativas internacionales y podemos asistir a empresas con operaciones en el extranjero.')],
                    [__('¿Cómo se estructuran sus tarifas?'),            __('Nuestras tarifas se basan en la complejidad y alcance del proyecto. Ofrecemos cotizaciones personalizadas tras una evaluación inicial gratuita.')],
                ]; @endphp
                <x-faq-schema :items="$faqs" />
                @foreach ($faqs as [$q, $a])
                    <details class="group border-b {{ $rule }}">
                        <summary class="flex items-center justify-between gap-6 py-5 text-[17px] font-medium text-[#151515] cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                            {{ $q }}
                            <span class="shrink-0 w-8 h-8 grid place-items-center rounded-full border {{ $rule }} text-primary transition-[rotate] duration-200 ease-out group-open:rotate-45" aria-hidden="true">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M8 3v10M3 8h10"/></svg>
                            </span>
                        </summary>
                        <p class="pb-6 pr-14 {{ $body }}">{{ $a }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-final />
</x-layout>
