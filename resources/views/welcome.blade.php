<x-layout title="Contabilidad, impuestos y auditoría en Bolivia | Otium"
    description="Firma boliviana de contabilidad, impuestos, auditoría y consultoría en La Paz y Santa Cruz. Independent Member of GGI. Agende una reunión sin costo.">
    {{-- Inicio de bienvenida: presenta a Otium y orienta. El detalle de cada tema vive en su página
         (método en Servicios, sectores en Nosotros, empresas extranjeras en International).
         Estilo de "hoja contable": líneas finas y etiquetas monoespaciadas con los colores de Otium. Solo en español por ahora. --}}
    @push('meta')
        <style>
            /* Pulso del símbolo cada vez que envía datos (decorativo, ease-out). */
            .v3-pulse { animation: v3-pulse 2.1s cubic-bezier(.22,1,.36,1) infinite; }
            @keyframes v3-pulse { from { box-shadow: 0 0 0 0 rgb(179 39 26 / .28); } to { box-shadow: 0 0 0 22px rgb(179 39 26 / 0); } }
            /* El logo se ilumina con el color del paquete cuando este llega (al ~85 % del ciclo de 4,2 s). */
            .v3-hit { animation: v3-hit 4.2s ease-out infinite; }
            @keyframes v3-hit {
                0%, 76% { border-color: #DCDCDC; box-shadow: 0 10px 24px -14px rgb(0 0 0 / .25); scale: 1; }
                86% { border-color: var(--hit); box-shadow: 0 0 0 4px color-mix(in srgb, var(--hit) 22%, transparent), 0 10px 24px -14px rgb(0 0 0 / .25); scale: 1.04; }
                100% { border-color: #DCDCDC; box-shadow: 0 10px 24px -14px rgb(0 0 0 / .25); scale: 1; }
            }
            @media (prefers-reduced-motion: reduce) {
                .v3-pulse, .v3-hit { animation: none; }
                .v3-dot { display: none; }
            }
        </style>
    @endpush
    @php
        // Tokens de esta página. Tinta casi negra para texto; el rojo de Otium para acción y líneas activas;
        // panel turquesa claro (accent al 10 %) y durazno (brand-light) para las tarjetas; tinta #04303A para bloques oscuros.
        $mono    = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $chip    = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium";
        $h2      = 'mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance';
        $h3      = 'text-[clamp(24px,2.4vw,32px)] font-medium leading-[1.25] tracking-[-0.015em] text-[#151515]';
        $body    = 'text-[16px] leading-[1.6] text-[#424242]';
        $btn     = 'inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200';
        $link    = 'inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#151515] underline decoration-[#DCDCDC] underline-offset-4 hover:decoration-primary transition-[text-decoration-color] duration-200';
        $rule    = 'border-[#DCDCDC]';
    @endphp

    {{-- Hero: distribución del inicio original (texto a la izquierda, ilustración a la derecha) con su fondo
         de manchas difuminadas. La ilustración muestra a Otium conectándose con cada herramienta: desde el logotipo
         salen paquetes cuadrados por líneas en ángulo recto y el logo se ilumina al recibirlos. --}}
    @php
        // Lienzo de 500×500, símbolo al centro (250,250).
        // [nombre (logo en <x-tool-logo>), x, y, recorrido desde Otium hasta la herramienta, color del paquete, inicio en segundos].
        $dur = 4.2;
        $tools = [
            ['QuickBooks', 70, 120, 'M250 250 H160 Q150 250 150 240 V130 Q150 120 140 120 H70', '#B3271A', 3.5],
            ['Odoo', 70, 380, 'M250 250 H160 Q150 250 150 260 V370 Q150 380 140 380 H70', '#55B9C7', 2.8],
            ['Microsoft 365', 250, 60, 'M250 250 V60', '#C48273', 0],
            ['Excel', 250, 440, 'M250 250 V440', '#B3271A', 2.1],
            ['SharePoint', 430, 120, 'M250 250 H340 Q350 250 350 240 V130 Q350 120 360 120 H430', '#55B9C7', 0.7],
            ['Power BI', 430, 380, 'M250 250 H340 Q350 250 350 260 V370 Q350 380 360 380 H430', '#C48273', 1.4],
        ];
    @endphp
    <section class="relative pt-32 md:pt-40 pb-16 md:pb-20 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 animate-blob pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 animate-blob animation-delay-2000 pointer-events-none" aria-hidden="true"></div>

        <div class="relative container-2026 grid grid-cols-1 lg:grid-cols-[1.05fr_.95fr] gap-12 lg:gap-14 items-center">
            <div>
                <p class="{{ $mono }}">Contabilidad · Impuestos · Auditoría · Consultoría</p>
                <h1 class="mt-5 text-[clamp(40px,5.2vw,64px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515] text-balance">
                    Contabilidad, impuestos y <span class="text-primary">gestión digital</span> para su empresa en Bolivia
                </h1>
                <p class="mt-6 max-w-[50ch] text-[18px] leading-[1.6] text-[#424242]">Somos Otium, una firma boliviana con oficinas en La Paz y Santa Cruz. Trabajamos sobre las herramientas que ya usa y le devolvemos información clara para decidir.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="{{ $btn }} bg-primary text-white hover:bg-[#962219]">Agende una reunión sin costo</a>
                    <a href="#quienes" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">Conózcanos</a>
                </div>
            </div>

            {{-- Ilustración: logos de las herramientas conectados al símbolo de Otium --}}
            <div class="relative w-full max-w-[520px] mx-auto aspect-square" role="img" aria-label="QuickBooks, Odoo, Microsoft 365, Excel, SharePoint y Power BI conectados con Otium">
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 500 500" fill="none" aria-hidden="true">
                    {{-- Cuadrícula de puntos de fondo --}}
                    <defs><pattern id="v3-dots" width="25" height="25" patternUnits="userSpaceOnUse"><circle cx="12.5" cy="12.5" r="1" fill="#D9D4D1"/></pattern></defs>
                    <rect x="20" y="20" width="460" height="460" rx="12" fill="url(#v3-dots)"/>
                    @foreach ($tools as $i => $t)
                        <path id="v3-l{{ $i }}" d="{{ $t[3] }}" stroke="#CFCAC7" stroke-width="1.5" stroke-linejoin="round"/>
                    @endforeach
                    {{-- Cada 4,2 s Otium envía un paquete a cada herramienta, en sentido horario y escalonado.
                         Una estela de color recorre la línea junto al paquete cuadrado. --}}
                    @foreach ($tools as $i => [$name, $x, $y, $d, $color, $begin])
                        <path class="v3-dot" d="{{ $d }}" pathLength="1" stroke="{{ $color }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="0.16 1.2" stroke-dashoffset="0.16" opacity="0">
                            <animate attributeName="stroke-dashoffset" values="0.16;-0.84" dur="{{ $dur }}s" begin="{{ $begin }}s" repeatCount="indefinite" calcMode="spline" keyTimes="0;1" keySplines=".45 0 .25 1"/>
                            <animate attributeName="opacity" values="0;.9;.9;0;0" keyTimes="0;.08;.7;.85;1" dur="{{ $dur }}s" begin="{{ $begin }}s" repeatCount="indefinite"/>
                        </path>
                        <rect class="v3-dot" x="-4.5" y="-4.5" width="9" height="9" rx="1.5" fill="{{ $color }}" opacity="0">
                            <animateMotion dur="{{ $dur }}s" begin="{{ $begin }}s" repeatCount="indefinite" calcMode="spline" keyPoints="0;1" keyTimes="0;1" keySplines=".45 0 .25 1"><mpath href="#v3-l{{ $i }}"/></animateMotion>
                            <animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.08;.8;.86;1" dur="{{ $dur }}s" begin="{{ $begin }}s" repeatCount="indefinite"/>
                        </rect>
                    @endforeach
                </svg>

                @foreach ($tools as [$name, $x, $y, $d, $color, $begin])
                    <div class="v3-hit absolute -translate-x-1/2 -translate-y-1/2 w-[17.6%] aspect-square grid place-items-center bg-white rounded-xl border border-[#DCDCDC] shadow-[0_10px_24px_-14px_rgb(0_0_0/.25)] [&>svg]:w-[50%] [&>svg]:h-[50%]"
                         style="left: {{ $x / 5 }}%; top: {{ $y / 5 }}%; --hit: {{ $color }}; animation-delay: {{ $begin }}s" title="{{ $name }}"><x-tool-logo :name="$name" /></div>
                @endforeach

                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[30%] aspect-square">
                    <span class="v3-pulse absolute inset-0 rounded-[22%]"></span>
                    <div class="relative w-full h-full grid place-items-center rounded-[22%] bg-white border border-[#DCDCDC] shadow-[0_20px_25px_-5px_rgb(0_0_0/.18),0_8px_10px_-6px_rgb(0_0_0/.12)]">
                        <img src="/images/logo-otium.svg" alt="Otium" width="992" height="284" class="w-[74%] h-auto">
                    </div>
                </div>
            </div>
        </div>
        {{-- Credenciales: GGI con más peso; oficinas y CAUB como datos de apoyo --}}
        <div class="relative container-2026 mt-20 md:mt-24 grid grid-cols-1 lg:grid-cols-[1.35fr_1fr] gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
            <div class="bg-[#EEF7F8] p-6 lg:p-8 flex flex-col">
                <p class="{{ $mono }}">Red internacional</p>
                <div class="mt-4 self-start px-4 py-3 rounded-lg bg-white border border-[#CFE3E6]">
                    <img src="/images/ggi-independent-member.png" alt="GGI Independent Member" width="1000" height="319" loading="lazy" class="h-11 w-auto">
                </div>
                <p class="mt-5 text-[17px] font-semibold text-[#151515]">Independent Member of GGI</p>
                <p class="mt-1.5 text-[15px] leading-relaxed text-[#424242]">Formamos parte de GGI, una alianza de firmas independientes de contabilidad, legal y consultoría en más de 120 países.</p>
                <a href="{{ route('international') }}#empresas-extranjeras" class="mt-auto pt-5 {{ $link }} self-start">Ver cómo acompañamos a empresas extranjeras <span aria-hidden="true">→</span></a>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-px bg-[#DCDCDC]">
                @foreach ([
                    ['Oficinas', 'La Paz y Santa Cruz', 'Dos oficinas, un mismo equipo.'],
                    ['Registro', 'Firma registrada ante el CAUB', 'Habilitada para emitir dictámenes de auditoría.'],
                ] as [$k, $t, $d])
                    <div class="bg-white p-6 lg:p-8">
                        <dt class="{{ $mono }}">{{ $k }}</dt>
                        <dd class="mt-3">
                            <span class="block text-[17px] font-semibold text-[#151515]">{{ $t }}</span>
                            <span class="block mt-1 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</span>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
        {{-- Empresas extranjeras (revisión del 2 dic. 2026, punto 5.4): lleva a la versión en inglés --}}
        <p class="relative container-2026 mt-5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[15px] text-[#424242]">
            <span><strong class="font-semibold text-[#151515]">¿Su empresa viene de afuera?</strong> Atendemos en inglés.</span>
            <a href="{{ route('en.home') }}" hreflang="en" lang="en" class="{{ $link }}">Foreign company? We work in English <span aria-hidden="true">→</span></a>
        </p>
    </section>

    {{-- Servicios: arriba la rueda (servicios del catálogo alrededor del símbolo de Otium) junto al detalle del servicio
         activo; abajo todos los servicios en filas, a la vista. Rueda y filas van sincronizadas y avanzan solas cada 4,5 s.
         Las filas son el control accesible; la rueda es un atajo visual para el mouse. --}}
    @php
        $services = config('services_catalog');
        $count = count($services);
    @endphp
    <section id="servicios" class="py-24 md:py-32 bg-white border-t {{ $rule }} scroll-mt-24">
        <div class="container-2026"
             x-data="{
                i: 0, n: {{ $count }}, rot: 0, timer: null,
                go(k) {
                    let d = ((k - this.i) % this.n + this.n) % this.n;
                    if (d > this.n / 2) d -= this.n;
                    this.rot += d * 360 / this.n;
                    this.i = k;
                },
                // Avance automático cada 4,5 s; se pausa con el mouse encima o el foco dentro, y no corre con movimiento reducido.
                start() {
                    this.stop();
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.timer = setInterval(() => this.go((this.i + 1) % this.n), 4500);
                },
                stop() { clearInterval(this.timer); this.timer = null; },
                pick(k) {
                    this.go(k);
                    // En móvil el detalle queda arriba de las filas: lo traemos a la vista.
                    if (window.innerWidth < 1024) this.$refs.detail.scrollIntoView({ block: 'center', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
                },
             }"
             x-init="start()" @mouseenter="stop()" @mouseleave="start()" @focusin="stop()" @focusout="start()">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Nuestra oferta</p>
                <h2 class="{{ $h2 }}">Nuestros servicios</h2>
            </div>

            <div class="mt-14 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-10 lg:gap-20 items-center">

                {{-- Rueda --}}
                <div class="relative w-full max-w-[320px] sm:max-w-[400px] lg:max-w-[460px] mx-auto aspect-square" aria-hidden="true">
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 100 100" fill="none">
                        <circle cx="50" cy="50" r="41" stroke="#DCDCDC" stroke-width=".3" stroke-dasharray="1 1.2"/>
                        <circle cx="50" cy="50" r="27" stroke="#EEEEEE" stroke-width=".3"/>
                    </svg>

                    {{-- Aguja: del centro al servicio activo --}}
                    <span class="absolute left-1/2 top-1/2 w-[41%] h-[2px] -mt-px origin-left bg-primary/70 transition-[rotate] duration-[280ms] ease-out" :style="`rotate: ${rot - 90}deg`" style="rotate: -90deg"></span>

                    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[24%] aspect-square grid place-items-center rounded-[22%] bg-[#1C0C0C] shadow-[0_20px_25px_-5px_rgb(0_0_0/.18),0_8px_10px_-6px_rgb(0_0_0/.12)]">
                        <img src="/images/simbolo-otium.svg" alt="" width="188" height="241" class="w-[50%] h-auto">
                    </div>

                    @foreach ($services as $k => $service)
                        @php $ang = deg2rad(-90 + $k * 360 / $count); @endphp
                        <button type="button" tabindex="-1" @click="go({{ $k }})"
                                class="absolute -translate-x-1/2 -translate-y-1/2 w-[15%] aspect-square grid place-items-center rounded-full border bg-white border-[#DCDCDC] text-primary hover:border-primary data-[on]:bg-primary data-[on]:border-primary data-[on]:text-white data-[on]:scale-110 data-[on]:shadow-[0_10px_24px_-10px_rgb(179_39_26/.6)] transition-[background-color,color,border-color,scale] duration-200 ease-out [&>svg]:w-[42%] [&>svg]:h-[42%]"
                                style="left: {{ round(50 + 41 * cos($ang), 3) }}%; top: {{ round(50 + 41 * sin($ang), 3) }}%"
                                @if (! $k) data-on @endif :data-on="i === {{ $k }}" title="{{ __($service['name']) }}">
                            <x-service-icon :name="$service['icon']" />
                        </button>
                    @endforeach
                </div>

                {{-- Detalle del servicio activo --}}
                <div class="grid scroll-mt-24" x-ref="detail" aria-live="polite">
                    @foreach ($services as $k => $service)
                        <article class="[grid-area:1/1]" x-show="i === {{ $k }}" @if ($k) style="display:none" @endif
                                 x-transition:enter="transition-opacity duration-200 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition-opacity duration-150 ease-out" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                            <div class="flex items-center gap-3">
                                <span class="w-12 h-12 grid place-items-center rounded-lg bg-brand-light text-primary"><x-service-icon :name="$service['icon']" /></span>
                                @if (! empty($service['new']))
                                    <span class="px-2 py-1 rounded bg-primary text-white text-[11px] font-bold tracking-widest uppercase">Nuevo</span>
                                @endif
                            </div>
                            <h3 class="mt-6 {{ $h3 }}">{{ __($service['name']) }}</h3>
                            <p class="mt-4 max-w-[46ch] {{ $body }} text-[17px]">{{ __($service['desc']) }}</p>
                            <a href="{{ route($service['route']) }}" class="mt-8 {{ $btn }} bg-primary text-white hover:bg-[#962219]">Ver servicio</a>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Todos los servicios en filas --}}
            <ul class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ($services as $k => $service)
                    <li class="bg-white">
                        <button type="button" @click="pick({{ $k }})"
                                aria-pressed="{{ $k ? 'false' : 'true' }}" :aria-pressed="(i === {{ $k }}).toString()"
                                class="group w-full h-full flex items-center gap-3 px-4 py-4 text-left hover:bg-[#FAFAFA] aria-pressed:bg-[#FFF3EE] transition-colors duration-200">
                            <span class="shrink-0 w-9 h-9 grid place-items-center rounded-lg text-primary bg-[#F6F6F6] group-aria-pressed:bg-brand-light transition-colors duration-200 [&>svg]:w-5 [&>svg]:h-5"><x-service-icon :name="$service['icon']" /></span>
                            <span class="flex-1 text-[15px] leading-snug font-medium text-[#424242] group-hover:text-[#151515] group-aria-pressed:text-primary group-aria-pressed:font-semibold transition-colors duration-200">{{ __($service['name']) }}</span>
                            @if (! empty($service['new']))
                                <span class="shrink-0 px-1.5 py-0.5 rounded bg-primary text-white text-[10px] font-bold tracking-widest uppercase">Nuevo</span>
                            @endif
                        </button>
                    </li>
                @endforeach
                <li class="bg-[#151515]">
                    <a href="{{ route('services.index') }}" class="w-full h-full flex items-center justify-between gap-3 px-4 py-4 text-[15px] font-semibold text-white hover:bg-primary transition-colors duration-200">
                        Ver catálogo completo <span aria-hidden="true">→</span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    {{-- Quiénes somos: texto a la izquierda y, a la derecha, mapa de Bolivia (public/images/mapa-bolivia.svg, Natural Earth
         1:50m) con las dos oficinas y líneas que llegan desde fuera: empresas extranjeras que operan en el país. --}}
    @php
        // Coordenadas en el lienzo del mapa (600×477), proyectadas desde lat/long reales.
        $lp = [178.7, 245.5];   // La Paz
        $sc = [350, 272];       // Santa Cruz (hacia el centro del departamento, no la ciudad exacta)
        $arrivals = [
            ['M555 42 Q480 130 350 272', 0],
            ['M560 430 Q480 330 350 272', 1.6],
            ['M42 42 Q100 160 178.7 245.5', 0.8],
        ];
        $globe = '<svg class="w-[55%] h-[55%]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/></svg>';
    @endphp
    <section id="quienes" class="py-24 md:py-32 bg-white border-t {{ $rule }} scroll-mt-24">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] gap-14 lg:gap-20 items-center">
            <div>
                <p class="{{ $mono }}">La firma</p>
                <h2 class="{{ $h2 }}">Quiénes somos</h2>
                <p class="mt-5 {{ $body }} text-[17px]">Otium nace en 2011 con la idea de ofrecer servicios contables, tributarios y de auditoría más cercanos y ordenados. Con los años pasamos a un modelo de contabilidad digital, con Microsoft 365, SharePoint y reportes de gestión.</p>
                <p class="mt-4 {{ $body }} text-[17px]">Hoy trabajamos desde La Paz y Santa Cruz con empresas bolivianas y con empresas extranjeras que operan en el país.</p>
                <dl class="mt-8 border-t {{ $rule }}">
                    @foreach ([
                        ['Oficinas', 'La Paz y Santa Cruz'],
                        ['Clientes', 'Empresas bolivianas y extranjeras'],
                        ['Idiomas', 'Español e inglés'],
                    ] as [$k, $v])
                        <div class="flex items-baseline justify-between gap-6 py-3.5 border-b {{ $rule }}">
                            <dt class="{{ $mono }}">{{ $k }}</dt>
                            <dd class="text-[16px] font-medium text-[#151515] text-right">{{ $v }}</dd>
                        </div>
                    @endforeach
                </dl>
                <a href="{{ route('about') }}" class="mt-8 {{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">Conozca al equipo</a>
            </div>

            {{-- Mapa --}}
            <figure>
                <div class="relative rounded-lg border {{ $rule }} bg-white overflow-hidden" role="img" aria-label="Mapa de Bolivia con las oficinas de Otium en La Paz y Santa Cruz, y líneas que llegan desde otros países">
                    <div class="relative aspect-[600/477]">
                        <img src="/images/mapa-bolivia.svg" alt="" width="600" height="477" loading="lazy" class="absolute inset-0 w-full h-full">
                        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 600 477" fill="none" aria-hidden="true">
                            {{-- Países vecinos --}}
                            <g font-family="Segoe UI, Arial, sans-serif" font-size="11" fill="#8a8585" letter-spacing=".04em">
                                <text x="40" y="100">PERÚ</text>
                                <text x="470" y="120">BRASIL</text>
                                <text x="405" y="420">PARAGUAY</text>
                                <text x="262" y="462">ARGENTINA</text>
                                <text x="96" y="410">CHILE</text>
                            </g>
                            <text x="232" y="170" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="600" fill="#8C4F43" letter-spacing=".18em">BOLIVIA</text>

                            {{-- Llegadas desde el exterior --}}
                            @foreach ($arrivals as $i => [$d, $begin])
                                <path id="v3-arr{{ $i }}" d="{{ $d }}" stroke="#B3271A" stroke-opacity=".35" stroke-width="1.25" stroke-dasharray="4 5"/>
                                <circle class="v3-dot" r="4" fill="#B3271A" opacity="0">
                                    <animateMotion dur="4s" begin="{{ $begin }}s" repeatCount="indefinite" calcMode="spline" keyPoints="0;1" keyTimes="0;1" keySplines=".45 0 .25 1"><mpath href="#v3-arr{{ $i }}"/></animateMotion>
                                    <animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.1;.75;.85;1" dur="4s" begin="{{ $begin }}s" repeatCount="indefinite"/>
                                </circle>
                            @endforeach

                            {{-- Un mismo equipo entre las dos oficinas --}}
                            <path d="M{{ $lp[0] }} {{ $lp[1] }} L{{ $sc[0] }} {{ $sc[1] }}" stroke="#B3271A" stroke-width="2"/>

                            @foreach ([$lp, $sc] as $i => [$x, $y])
                                <circle class="v3-dot" cx="{{ $x }}" cy="{{ $y }}" r="7" fill="#B3271A" opacity=".3">
                                    <animate attributeName="r" values="7;20" dur="2.4s" begin="{{ $i * 1.2 }}s" repeatCount="indefinite"/>
                                    <animate attributeName="opacity" values=".3;0" dur="2.4s" begin="{{ $i * 1.2 }}s" repeatCount="indefinite"/>
                                </circle>
                                <circle cx="{{ $x }}" cy="{{ $y }}" r="7" fill="#B3271A" stroke="#fff" stroke-width="2.5"/>
                            @endforeach
                        </svg>

                        {{-- Origen de cada llegada --}}
                        @foreach ($arrivals as [$d])
                            @php [$x, $y] = array_map('floatval', explode(' ', substr(strtok($d, 'Q'), 1))); @endphp
                            <span class="absolute -translate-x-1/2 -translate-y-1/2 w-[6.5%] aspect-square grid place-items-center rounded-full bg-white border {{ $rule }} text-primary shadow-[0_6px_14px_-8px_rgb(0_0_0/.3)]"
                                  style="left: {{ $x / 6 }}%; top: {{ round($y / 477 * 100, 2) }}%">{!! $globe !!}</span>
                        @endforeach

                        {{-- Ciudades --}}
                        <span class="absolute -translate-x-full -translate-y-1/2 pr-[3.5%] whitespace-nowrap" style="left: {{ $lp[0] / 6 }}%; top: {{ round($lp[1] / 477 * 100, 2) }}%">
                            <span class="px-2.5 py-1 rounded-[4px] bg-white border {{ $rule }} text-[13px] font-semibold text-[#151515] shadow-[0_6px_14px_-8px_rgb(0_0_0/.3)]">La Paz</span>
                        </span>
                        <span class="absolute -translate-y-1/2 pl-[3.5%] whitespace-nowrap" style="left: {{ $sc[0] / 6 }}%; top: {{ round($sc[1] / 477 * 100, 2) }}%">
                            <span class="px-2.5 py-1 rounded-[4px] bg-white border {{ $rule }} text-[13px] font-semibold text-[#151515] shadow-[0_6px_14px_-8px_rgb(0_0_0/.3)]">Santa Cruz</span>
                        </span>
                    </div>
                </div>
                <figcaption class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-[14px] text-[#424242]">
                    <span class="inline-flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-primary" aria-hidden="true"></span>Oficinas de Otium</span>
                    <span class="inline-flex items-center gap-2"><span class="w-6 border-t-[1.5px] border-dashed border-primary/60" aria-hidden="true"></span>Empresas extranjeras que operan en Bolivia</span>
                </figcaption>
            </figure>
        </div>
    </section>

    {{-- ¿Cómo podemos ayudarle?: tres caminos según lo que busca el visitante --}}
    @php
        $paths = [
            ['outsourcing-contable', 'Quiero que lleven mi contabilidad', 'Contabilidad, impuestos y planillas de su empresa, cada mes, con el mismo equipo.', 'Agende una reunión sin costo', route('contact')],
            ['consultorio', 'Tengo una duda puntual', 'Una consulta con un especialista y un informe escrito para resolver un tema contable, tributario o laboral.', 'Ir al Consultorio Otium', route('services.consultorio')],
            ['advisory', 'Mi empresa viene de afuera', 'Constitución, impuestos y contabilidad en Bolivia, o apoyo en otros países a través de GGI.', 'Ver International', route('international')],
        ];
    @endphp
    <section id="como-ayudamos" class="py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} scroll-mt-24">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Por dónde empezar</p>
                <h2 class="{{ $h2 }}">¿Cómo podemos ayudarle?</h2>
            </div>
            <ul class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ($paths as [$iconName, $title, $desc, $cta, $href])
                    <li class="bg-white">
                        <a href="{{ $href }}" class="group h-full flex flex-col p-7 lg:p-9 hover:bg-[#FFF8F5] transition-colors duration-200">
                            <span class="w-11 h-11 grid place-items-center rounded-lg bg-brand-light text-primary [&>svg]:w-5 [&>svg]:h-5" aria-hidden="true"><x-service-icon :name="$iconName" /></span>
                            <h3 class="mt-6 text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $title }}</h3>
                            <p class="mt-3 {{ $body }}">{{ $desc }}</p>
                            <span class="mt-auto pt-8 inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary">
                                {{ $cta }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Clientes: los seis testimonios a la vista, en mosaico (texto original de cada cliente, sin editar) --}}
    @php
        $testimonials = [
            ['En Intesprog valoramos el acompañamiento de Otium en temas contables y tributarios. Durante más de 7 años, su apoyo nos ha permitido trabajar con mayor criterio y tranquilidad.', 'Dalcy Aguilar', 'Gerente General, Intesprog SRL', 'Contable y tributario'],
            ['Valoro mucho el acompañamiento de Otium en temas laborales. Nos han apoyado con seriedad, criterio y claridad en situaciones importantes, dándonos mayor tranquilidad al momento de tomar decisiones.', 'Juan Carlos Medina', 'Gerente General, Casa del Camba', 'Laboral'],
            ['Otium nos ha acompañado en temas tributarios y contables en el transcurso de la expansión de la marca. Su apoyo me ha dado información valiosa para tomar decisiones.', 'Bianca Foianini', 'CEO/Founder, La Fábrica de Biancaflor', 'Contable y tributario'],
            ['En iTeam SRL valoramos el trabajo de Otium en temas contables y tributarios, porque nos ha ayudado a manejar estos procesos con más orden, claridad y confianza a lo largo de 8 años.', 'Marcelo Espinoza', 'Gerente General, iTeam SRL', 'Contable y tributario'],
            ["I have been working with Otium since the very beginning of my business journey, and honestly, it has been one of the best professional experiences I've had. Their team is always professional, supportive, and whenever I need help, they are always there for me.", 'Karan Sharma', 'Propietario, Sabor de la India', 'Cliente internacional', 'en'],
            ['Otium was a member of IECnet — they performed their activities in a very professional and good standing way during their time with us.', 'Stefano Ciccioriccio', 'Partner, Ciccioriccio e Associati', 'Red internacional', 'en'],
        ];
        $initials = fn ($name) => collect(explode(' ', $name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    @endphp
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Testimonios</p>
                <h2 class="{{ $h2 }}">Lo que dicen nuestros clientes</h2>
            </div>

            <div class="mt-12 columns-1 md:columns-2 lg:columns-3 gap-5">
                @foreach ($testimonials as $t)
                    <figure class="mb-5 break-inside-avoid rounded-lg bg-[#EEF7F8] p-7">
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-[44px] leading-[.8] font-semibold text-primary" aria-hidden="true">“</span>
                            <span class="{{ $chip }} text-[12px] text-[#2B6971]">{{ $t[3] }}</span>
                        </div>
                        <blockquote class="mt-4 text-[17px] leading-[1.6] text-[#151515] text-pretty" @isset($t[4]) lang="{{ $t[4] }}" @endisset>{{ $t[0] }}</blockquote>
                        <figcaption class="mt-6 pt-5 border-t border-[#CFE3E6] flex items-center gap-3">
                            <span class="shrink-0 w-10 h-10 grid place-items-center rounded-full bg-white text-[13px] font-semibold text-[#8C4F43]" aria-hidden="true">{{ $initials($t[1]) }}</span>
                            <span>
                                <span class="block text-[15px] font-semibold text-[#151515]">{{ $t[1] }}</span>
                                <span class="block mt-0.5 text-sm text-[#4f5455]">{{ $t[2] }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Blog --}}
    @php $latestPosts = \App\Models\Post::published()->with('category')->latest('published_at')->take(3)->get(); @endphp
    @if ($latestPosts->isNotEmpty())
    <section class="py-24 md:py-28 bg-white border-t {{ $rule }}">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Blog</p>
                <h2 class="{{ $h2 }}">Últimos artículos</h2>
            </div>
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($latestPosts as $post)
                    <article class="group">
                        <a href="{{ route('blog.show', $post->slug) }}" class="block">
                            <div class="aspect-[16/10] overflow-hidden rounded-lg border {{ $rule }} bg-[#F6F6F6]">
                                @if ($post->image)
                                    <img src="{{ $post->image_url }}" alt="" width="1600" height="1000" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                                @endif
                            </div>
                            <p class="mt-5 {{ $chip }} text-[12px] text-[#6b6767]">
                                @if ($post->category)<span class="text-[#8C4F43]">{{ $post->category->name }}</span> · @endif
                                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale('es')->isoFormat('D MMM YYYY') }}</time>
                            </p>
                            <h3 class="mt-2 text-[19px] font-medium leading-snug text-[#151515] group-hover:text-primary transition-colors line-clamp-3">{{ $post->title }}</h3>
                        </a>
                    </article>
                @endforeach
            </div>
            <div class="mt-10 text-center"><a href="{{ route('blog.index') }}" class="{{ $link }}">Ver todos los artículos <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
    @endif

    <x-cta-final />
</x-layout>
