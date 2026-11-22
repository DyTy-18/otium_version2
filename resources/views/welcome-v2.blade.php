<x-layout title="Contabilidad, impuestos y auditoría en Bolivia | Otium"
    description="Firma boliviana de contabilidad, impuestos, auditoría y consultoría en La Paz y Santa Cruz. Independent Member of GGI. Agende su diagnóstico gratuito."
    :noindex="true">
    {{-- Inicio v2 (en prueba en /inicio-v2): dirección editorial clara. Fondo blanco cálido,
         titulares grandes a la izquierda, rojo solo como acento. Solo en español por ahora. --}}
    @php
        // Encabezado de sección editorial: número + etiqueta, título grande y bajada opcional.
        $eyebrow = 'flex items-center gap-3 text-[13px] font-semibold tracking-[.08em] uppercase text-[#8a7f7a]';
        $num     = 'font-bold text-primary tabular-nums';
        $h2      = 'mt-4 text-[clamp(32px,3.8vw,52px)] font-bold leading-[1.04] tracking-[-0.03em] text-[#1c1715] text-balance';
        $lead    = 'mt-5 text-[18px] leading-[1.6] text-[#5c5350] text-pretty';
        $link    = 'inline-flex items-center gap-2 text-[15px] font-semibold text-primary hover:gap-3 transition-[gap] duration-200';
    @endphp

    {{-- 01 · Hero --}}
    <section class="pt-32 md:pt-40 pb-16 md:pb-24 bg-[#FBF8F5]">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,.95fr)] gap-12 lg:gap-16 items-center">
            <div>
                <p class="text-[13px] font-semibold tracking-[.14em] uppercase text-primary">Contabilidad · Impuestos · Auditoría · Consultoría</p>
                <h1 class="mt-6 text-[clamp(42px,5.6vw,78px)] font-bold leading-[.98] tracking-[-0.035em] text-[#1c1715] text-balance">
                    Contabilidad, impuestos y <span class="text-primary">gestión digital</span> para su empresa en Bolivia
                </h1>
                <p class="mt-7 max-w-[46ch] text-[19px] leading-[1.6] text-[#5c5350]">Llevamos su contabilidad, impuestos y planillas con un equipo dedicado, y cada mes le entregamos información clara para decidir.</p>
                <div class="mt-9 flex flex-wrap items-center gap-x-7 gap-y-4">
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-4 rounded-lg bg-primary text-white text-[15px] font-semibold hover:bg-[#962219] transition-colors">Agende su diagnóstico gratuito</a>
                    <a href="#servicios" class="{{ $link }}">Ver servicios <span aria-hidden="true">→</span></a>
                </div>
            </div>
            <figure class="relative">
                <img src="/images/otium/about-us/about_us.webp" alt="Equipo de Otium en la oficina" width="1448" height="1086" fetchpriority="high"
                     class="w-full aspect-[4/3.4] object-cover rounded-[22px]">
                <div class="absolute -bottom-3 left-8 right-8 grid grid-cols-4 h-1.5 rounded-full overflow-hidden" aria-hidden="true">
                    <span class="bg-primary"></span><span class="bg-secondary"></span><span class="bg-brand-light"></span><span class="bg-accent"></span>
                </div>
            </figure>
        </div>

        {{-- Credenciales --}}
        <dl class="container-2026 mt-20 md:mt-24 grid grid-cols-2 lg:grid-cols-4 border-y border-[#E8DFD9]">
            @foreach ([
                ['Desde 2011', 'en contabilidad, impuestos y auditoría'],
                ['La Paz y Santa Cruz', 'dos oficinas, un mismo equipo'],
                ['Independent Member of GGI', 'red en más de 120 países'],
                ['Firma registrada', 'ante el CAUB, con dictamen de auditoría'],
            ] as $i => [$t, $d])
                <div class="py-6 lg:py-7 {{ $i % 2 ? 'pl-5 lg:pl-7' : 'pr-5' }} {{ $i ? 'lg:pl-7 lg:border-l border-[#E8DFD9]' : '' }} {{ $i % 2 ? 'border-l border-[#E8DFD9]' : '' }} {{ $i > 1 ? 'border-t lg:border-t-0 border-[#E8DFD9]' : '' }}">
                    <dt class="text-[17px] font-bold text-[#1c1715]">{{ $t }}</dt>
                    <dd class="mt-1 text-sm text-[#6f6562]">{{ $d }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- 02 · Servicios --}}
    @php
        $catalog = collect(config('services_catalog'))->keyBy('route');
        $groups = [
            ['Acompañamiento mensual', 'Llevamos el proceso con usted todos los meses.', ['services.outsourcing', 'services.gestion-tributaria', 'services.outsourcing-laboral', 'services.quickbooks']],
            ['Proyectos', 'Un encargo con alcance, plazo y entregable definidos.', ['services.audit', 'services.consultoria', 'services.sharepoint-documental', 'services.revaluo-activos', 'services.constitucion-empresas']],
        ];
        $n = 0;
    @endphp
    <section id="servicios" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-6 lg:gap-16 items-end">
                <div>
                    <p class="{{ $eyebrow }}"><span class="{{ $num }}">01</span> Servicios</p>
                    <h2 class="{{ $h2 }}">Lo que hacemos por su empresa</h2>
                </div>
                <p class="{{ $lead }} lg:mt-0 max-w-[48ch]">Un servicio mensual, un proyecto con fecha de entrega o una sola consulta. En el diagnóstico gratuito le ayudamos a elegir.</p>
            </div>

            <div class="mt-16 grid grid-cols-1 lg:grid-cols-2 gap-x-16 gap-y-14">
                @foreach ($groups as [$gTitle, $gDesc, $routes])
                    <div>
                        <div class="pb-4 border-b-2 border-[#1c1715]">
                            <h3 class="text-xl font-bold text-[#1c1715]">{{ $gTitle }}</h3>
                            <p class="mt-1 text-sm text-[#6f6562]">{{ $gDesc }}</p>
                        </div>
                        <ul>
                            @foreach ($routes as $r)
                                @php $svc = $catalog[$r]; $n++; @endphp
                                <li class="border-b border-[#EDE6E1]">
                                    <a href="{{ route($r) }}" class="group grid grid-cols-[36px_minmax(0,1fr)_auto] gap-4 items-baseline py-5">
                                        <span class="text-sm font-semibold tabular-nums text-[#a89c97] group-hover:text-primary transition-colors">{{ str_pad($n, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="min-w-0">
                                            <span class="block text-[18px] font-semibold text-[#1c1715] group-hover:text-primary transition-colors">{{ __($svc['name']) }}</span>
                                            <span class="block mt-1 text-[14.5px] leading-snug text-[#6f6562]">{{ __($svc['desc']) }}</span>
                                        </span>
                                        <span class="text-lg text-[#c9bdb7] group-hover:text-primary transition-[color,transform] duration-200 ease-out group-hover:translate-x-1" aria-hidden="true">→</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('services.consultorio') }}" class="group mt-14 flex flex-col md:flex-row md:items-center gap-5 md:gap-10 p-8 md:p-10 rounded-[22px] bg-[#FBF1EC] hover:bg-[#F8E8E0] transition-colors">
                <span class="md:w-[34%] shrink-0">
                    <span class="block text-[13px] font-semibold tracking-[.08em] uppercase text-primary">¿Un problema puntual?</span>
                    <span class="block mt-2 text-[26px] font-bold leading-tight tracking-[-0.02em] text-[#1c1715]">Consultorio Otium</span>
                </span>
                <span class="flex-1 text-[16px] leading-relaxed text-[#5c5350]">Una reunión con un especialista, el diagnóstico en el momento y un informe escrito con la normativa que lo respalda. Sin contratar un servicio completo.</span>
                <span class="inline-flex items-center gap-2 text-[15px] font-semibold text-primary whitespace-nowrap">Ver cómo funciona <span class="transition-transform duration-200 ease-out group-hover:translate-x-1" aria-hidden="true">→</span></span>
            </a>
        </div>
    </section>

    {{-- 03 · Por qué elegirnos --}}
    <section class="py-24 md:py-32 bg-[#FBF8F5]">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,.85fr)_minmax(0,1.15fr)] gap-12 lg:gap-20">
            <div class="lg:sticky lg:top-28 self-start">
                <p class="{{ $eyebrow }}"><span class="{{ $num }}">02</span> Por qué elegirnos</p>
                <h2 class="{{ $h2 }}">Un equipo que trabaja con usted, no un proveedor más</h2>
                <p class="{{ $lead }} max-w-[40ch]">Lo vemos todos los meses, no solo el día del vencimiento.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-12 gap-y-12">
                @foreach ([
                    ['Cierres antes del día 10', 'Con la información entregada a tiempo, cerramos el mes antes del día 10 y le enviamos el reporte para gerencia.'],
                    ['Revisión antes de declarar', 'Cada declaración pasa por una revisión previa. Usted ve los vencimientos del mes antes de que lleguen.'],
                    ['Un equipo que conoce su empresa', 'Su contador, su especialista tributario y su analista. Las mismas personas, mes a mes.'],
                    ['Su información en un solo lugar', 'Documentos, reportes y declaraciones en SharePoint. Consulta todo desde donde esté, sin pedir archivos por correo.'],
                ] as $i => [$t, $d])
                    <div class="pt-6 border-t border-[#E3D9D3]">
                        <p class="text-[44px] font-bold leading-none tracking-[-0.04em] text-[#E7D3CA] tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-5 text-[20px] font-bold text-[#1c1715]">{{ $t }}</h3>
                        <p class="mt-2 text-[15.5px] leading-relaxed text-[#5c5350]">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 04 · Cómo trabajamos + tecnología --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <p class="{{ $eyebrow }}"><span class="{{ $num }}">03</span> Cómo trabajamos</p>
            <h2 class="{{ $h2 }} max-w-[18ch]">De la primera conversación al reporte de cada mes</h2>

            <ol class="mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">
                @foreach ([
                    ['Diagnóstico gratuito', 'Conversamos sobre su empresa, su situación actual y lo que necesita resolver.'],
                    ['Propuesta y alcance', 'Le enviamos una propuesta con el alcance, los entregables y el equipo asignado.'],
                    ['Orden y puesta en marcha', 'Ordenamos la documentación y conectamos su sistema con SharePoint o Microsoft 365.'],
                    ['Seguimiento mensual', 'Cierre, revisión tributaria, reporte para gerencia y una reunión para revisar pendientes.'],
                ] as $i => [$t, $d])
                    <li class="relative">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 grid place-items-center rounded-full {{ $i === 0 ? 'bg-primary text-white' : 'bg-[#F4ECE7] text-[#1c1715]' }} text-sm font-bold tabular-nums">{{ $i + 1 }}</span>
                            <span class="hidden lg:block flex-1 h-px bg-[#E3D9D3]" aria-hidden="true"></span>
                        </div>
                        <h3 class="mt-5 text-[19px] font-bold text-[#1c1715]">{{ $t }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-[#5c5350]">{{ $d }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-20 pt-10 border-t border-[#EDE6E1] grid grid-cols-1 lg:grid-cols-[minmax(0,.7fr)_minmax(0,1.3fr)] gap-8 items-center">
                <p class="text-[17px] leading-relaxed text-[#5c5350]"><strong class="text-[#1c1715]">Trabajamos sobre las herramientas que ya usa.</strong> Si todavía no las tiene, le ayudamos a ponerlas en marcha.</p>
                <ul class="flex flex-wrap items-center gap-x-10 gap-y-6" aria-label="Herramientas con las que trabajamos">
                    <li class="flex items-center gap-2.5 text-[15px] font-semibold text-[#3a3230]"><svg class="h-7 w-auto" aria-hidden="true" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg"> <rect x="1" y="1" width="10" height="10" fill="#F25022"/> <rect x="12" y="1" width="10" height="10" fill="#7FBA00"/> <rect x="1" y="12" width="10" height="10" fill="#00A4EF"/> <rect x="12" y="12" width="10" height="10" fill="#FFB900"/> </svg>Microsoft 365</li>
                    <li class="flex items-center gap-2.5 text-[15px] font-semibold text-[#3a3230]"><svg class="h-7 w-auto" aria-hidden="true" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"> <circle cx="30" cy="18" r="12" fill="#0364B8"/> <circle cx="18" cy="28" r="10" fill="#0078D4"/> <circle cx="10" cy="36" r="8" fill="#1490DF"/> <rect x="10" y="28" width="28" height="14" rx="2" fill="#1490DF"/> </svg>SharePoint</li>
                    <li class="flex items-center gap-2.5 text-[15px] font-semibold text-[#3a3230]"><svg class="h-7 w-auto" aria-hidden="true" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"> <rect x="6" y="28" width="8" height="14" rx="2" fill="#F2C811"/> <rect x="18" y="20" width="8" height="22" rx="2" fill="#F2C811"/> <rect x="30" y="10" width="8" height="32" rx="2" fill="#F2C811"/> </svg>Power BI</li>
                    <li class="flex items-center gap-2.5 text-[15px] font-semibold text-[#3a3230]"><span class="h-7 w-7 grid place-items-center rounded-full bg-[#2CA01C] text-white text-[11px] font-bold" aria-hidden="true">qb</span>QuickBooks</li>
                    <li class="flex items-center gap-2.5 text-[15px] font-semibold text-[#3a3230]"><svg class="h-7 w-auto" aria-hidden="true" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"> <circle cx="24" cy="24" r="22" fill="#714B67"/> <circle cx="24" cy="24" r="10" fill="white"/> <circle cx="24" cy="24" r="5" fill="#714B67"/> </svg>Odoo</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- 05 · Quiénes somos / equipo --}}
    <section class="py-24 md:py-32 bg-[#FBF8F5]">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-14 lg:gap-20 items-start">
            <div>
                <p class="{{ $eyebrow }}"><span class="{{ $num }}">04</span> Quiénes somos</p>
                <h2 class="{{ $h2 }}">Una firma boliviana, desde 2011</h2>
                <p class="{{ $lead }}">Otium nace en 2011 con la idea de ofrecer servicios contables, tributarios y de auditoría más cercanos y ordenados. Con los años pasamos a un modelo de contabilidad digital, con Microsoft 365, SharePoint y reportes de gestión.</p>
                <p class="mt-4 text-[18px] leading-[1.6] text-[#5c5350]">Hoy trabajamos desde Santa Cruz y La Paz con empresas locales y extranjeras que operan en Bolivia.</p>
                <a href="{{ route('about') }}" class="{{ $link }} mt-8">Conozca al equipo <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid grid-cols-2 gap-6">
                @foreach ([
                    ['zaulo-vasquez_bn.webp', 'Zaulo Vásquez', 'Manager · Impuestos, Consultoría y Datos', 'Santa Cruz'],
                    ['brian-jauregui_bn.webp', 'Brian Jauregui', 'Manager · Impuestos, Auditoría y Finanzas', 'La Paz'],
                ] as $i => [$img, $name, $role, $city])
                    <figure class="{{ $i ? 'mt-12' : '' }}">
                        <img src="/images/equipo/{{ $img }}" alt="{{ $name }}, Manager de Otium" width="800" height="800" loading="lazy" class="w-full aspect-[4/5] object-cover rounded-[18px]">
                        <figcaption class="mt-4">
                            <span class="block text-[17px] font-bold text-[#1c1715]">{{ $name }}</span>
                            <span class="block mt-0.5 text-sm text-[#6f6562]">{{ $role }}</span>
                            <span class="block mt-0.5 text-sm text-[#a89c97]">{{ $city }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 06 · Sectores --}}
    <section class="py-24 md:py-28 bg-white">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,.7fr)_minmax(0,1.3fr)] gap-10 lg:gap-16">
            <div>
                <p class="{{ $eyebrow }}"><span class="{{ $num }}">05</span> Sectores</p>
                <h2 class="{{ $h2 }} text-[clamp(28px,3vw,40px)]!">Empresas con las que trabajamos</h2>
            </div>
            <ul class="flex flex-wrap gap-x-3 gap-y-3 content-start">
                @foreach (['Comercio', 'Servicios profesionales', 'Industria', 'Gastronomía y alimentos', 'Importación y distribución', 'Construcción e inmobiliario', 'Tecnología', 'Exportadores', 'Asociaciones y fundaciones', 'Restaurantes y franquicias', 'Empresas extranjeras en Bolivia'] as $sector)
                    <li class="px-5 py-3 rounded-full border text-[16px] font-medium {{ $loop->last ? 'border-primary bg-primary text-white' : 'border-[#E3D9D3] text-[#3a3230]' }}">{{ $sector }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- 07 · Internacional / GGI --}}
    <section id="internacional" class="py-24 md:py-32 bg-[#F3EDE8] scroll-mt-24">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,.9fr)_minmax(0,1.1fr)] gap-12 lg:gap-20 items-start">
            <div>
                <p class="{{ $eyebrow }}"><span class="{{ $num }}">06</span> Empresas extranjeras</p>
                <h2 class="{{ $h2 }}">Su equipo en Bolivia, en su idioma</h2>
                <p class="{{ $lead }} max-w-[44ch]">Acompañamos a empresas que evalúan Bolivia, que se instalan en el país o que ya operan aquí y necesitan apoyo afuera. En español e inglés.</p>
                <div class="mt-9 flex items-center gap-5">
                    <img src="/images/ggi-independent-member.png" alt="GGI Independent Member" width="1000" height="319" loading="lazy" class="h-10 w-auto mix-blend-multiply">
                    <span class="max-w-[26ch] text-sm leading-snug text-[#6f6562]">Acceso a especialistas de GGI en más de 120 países.</span>
                </div>
            </div>
            <ol class="border-t-2 border-[#1c1715]">
                @foreach ([
                    ['Evaluar', 'Otium Advisory', 'Mercado, socios y proveedores, antes de comprometer recursos.', route('services.advisory')],
                    ['Instalarse', 'Doing Business in Bolivia', 'Constitución, NIT, impuestos y contabilidad desde el primer día.', route('doing-business')],
                    ['Operar afuera', 'International Support', 'Especialistas de GGI en otros países, coordinados desde Bolivia.', route('international-support')],
                ] as [$step, $title, $desc, $href])
                    <li class="border-b border-[#DCD0C9]">
                        <a href="{{ $href }}" class="group grid grid-cols-1 sm:grid-cols-[120px_minmax(0,1fr)_auto] gap-x-6 gap-y-1 items-baseline py-7">
                            <span class="text-[13px] font-semibold tracking-[.08em] uppercase text-primary">{{ $step }}</span>
                            <span>
                                <span class="block text-[22px] font-bold tracking-[-0.01em] text-[#1c1715] group-hover:text-primary transition-colors">{{ $title }}</span>
                                <span class="block mt-1 text-[15px] leading-relaxed text-[#5c5350]">{{ $desc }}</span>
                            </span>
                            <span class="hidden sm:block text-lg text-[#b5a7a1] group-hover:text-primary transition-[color,transform] duration-200 ease-out group-hover:translate-x-1" aria-hidden="true">→</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- 08 · Testimonios (texto original de cada cliente, sin editar) --}}
    @php
        $testimonials = [
            ['En Intesprog valoramos el acompañamiento de Otium en temas contables y tributarios. Durante más de 7 años, su apoyo nos ha permitido trabajar con mayor criterio y tranquilidad.', 'Dalcy Aguilar', 'Gerente General, Intesprog SRL'],
            ['Valoro mucho el acompañamiento de Otium en temas laborales. Nos han apoyado con seriedad, criterio y claridad en situaciones importantes, dándonos mayor tranquilidad al momento de tomar decisiones.', 'Juan Carlos Medina', 'Gerente General, Casa del Camba'],
            ['Otium nos ha acompañado en temas tributarios y contables en el transcurso de la expansión de la marca. Su apoyo me ha dado información valiosa para tomar decisiones.', 'Bianca Foianini', 'CEO/Founder, La Fábrica de Biancaflor'],
            ['En iTeam SRL valoramos el trabajo de Otium en temas contables y tributarios, porque nos ha ayudado a manejar estos procesos con más orden, claridad y confianza a lo largo de 8 años.', 'Marcelo Espinoza', 'Gerente General, iTeam SRL'],
            ["I have been working with Otium since the very beginning of my business journey, and honestly, it has been one of the best professional experiences I've had. Their team is always professional, supportive, and whenever I need help, they are always there for me.", 'Karan Sharma', 'Propietario, Sabor de la India', 'en'],
            ['Otium was a member of IECnet — they performed their activities in a very professional and good standing way during their time with us.', 'Stefano Ciccioriccio', 'Partner, Ciccioriccio e Associati', 'en'],
        ];
        $featured = array_shift($testimonials);
    @endphp
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <p class="{{ $eyebrow }}"><span class="{{ $num }}">07</span> Clientes</p>
            <h2 class="sr-only">Lo que dicen nuestros clientes</h2>
            <figure class="mt-8 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_260px] gap-8 lg:gap-16 items-end">
                <blockquote class="text-[clamp(26px,3.2vw,44px)] font-semibold leading-[1.18] tracking-[-0.025em] text-[#1c1715] text-balance">
                    <span class="text-primary">“</span>{{ $featured[0] }}<span class="text-primary">”</span>
                </blockquote>
                <figcaption class="lg:pb-2 border-l-2 border-primary pl-5">
                    <span class="block text-[17px] font-bold text-[#1c1715]">{{ $featured[1] }}</span>
                    <span class="block mt-1 text-sm text-[#6f6562]">{{ $featured[2] }}</span>
                </figcaption>
            </figure>

            <div class="mt-20 columns-1 md:columns-2 lg:columns-3 gap-10">
                @foreach ($testimonials as $t)
                    <figure class="break-inside-avoid mb-10 pt-6 border-t border-[#EDE6E1]" @isset($t[3]) lang="{{ $t[3] }}" @endisset>
                        <blockquote class="text-[16px] leading-[1.65] text-[#3a3230]">“{{ $t[0] }}”</blockquote>
                        <figcaption class="mt-4 text-sm"><span class="font-bold text-[#1c1715]">{{ $t[1] }}</span><span class="text-[#6f6562]"> · {{ $t[2] }}</span></figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 09 · Blog --}}
    @php $latestPosts = \App\Models\Post::published()->with('category')->latest('published_at')->take(3)->get(); @endphp
    @if ($latestPosts->isNotEmpty())
    <section class="py-24 md:py-32 bg-[#FBF8F5]">
        <div class="container-2026">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="{{ $eyebrow }}"><span class="{{ $num }}">08</span> Blog</p>
                    <h2 class="{{ $h2 }}">Normativa y cambios que afectan a su empresa</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="{{ $link }}">Ver todos los artículos <span aria-hidden="true">→</span></a>
            </div>
            <div class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach ($latestPosts as $post)
                    <article class="group">
                        <a href="{{ route('blog.show', $post->slug) }}" class="block">
                            <div class="aspect-[16/10] overflow-hidden rounded-[16px] bg-[#EFE7E2]">
                                @if ($post->image)
                                    <img src="{{ $post->image_url }}" alt="" width="1600" height="1000" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                                @endif
                            </div>
                            <p class="mt-5 text-[13px] font-semibold text-[#8a7f7a]">
                                @if ($post->category)<span class="text-primary">{{ $post->category->name }}</span> · @endif
                                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale('es')->isoFormat('D MMM YYYY') }}</time>
                            </p>
                            <h3 class="mt-2 text-[19px] font-bold leading-snug text-[#1c1715] group-hover:text-primary transition-colors line-clamp-3">{{ $post->title }}</h3>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 10 · Cierre --}}
    <x-cta-final />
</x-layout>
