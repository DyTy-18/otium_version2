<x-layout title="Contabilidad, impuestos y auditoría en Bolivia | Otium"
    description="Firma boliviana de contabilidad, impuestos, auditoría y consultoría en La Paz y Santa Cruz. Independent Member of GGI. Agende su diagnóstico gratuito."
    :noindex="true">
    {{-- Inicio v3 (en prueba en /inicio-v3): estructura de "hoja contable" inspirada en Modern Treasury
         (papel cuadriculado, líneas finas, diagrama de flujo, etiquetas monoespaciadas) con los colores de Otium.
         Solo en español por ahora. --}}
    @push('meta')
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
        <style>
            .v3-grid {
                background-image: linear-gradient(#ECE9E7 1px, transparent 1px), linear-gradient(90deg, #ECE9E7 1px, transparent 1px);
                background-size: 44px 44px;
                background-position: center top;
            }
            .v3-grid-dark {
                background-image: linear-gradient(rgb(255 255 255 / .06) 1px, transparent 1px), linear-gradient(90deg, rgb(255 255 255 / .06) 1px, transparent 1px);
                background-size: 44px 44px;
            }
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
         de manchas difuminadas. La ilustración muestra a Otium conectándose con cada herramienta: desde el símbolo
         salen paquetes cuadrados por líneas en ángulo recto y el logo se ilumina al recibirlos. --}}
    @php
        // Lienzo de 500×500, símbolo al centro (250,250).
        // [nombre, logo, x, y, recorrido desde Otium hasta la herramienta, color del paquete, inicio en segundos].
        $dur = 4.2;
        $tools = [
            ['QuickBooks', '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="12" fill="#2CA01C"/><path fill="#fff" d="M12.642 4.1335c.9554 0 1.7296.776 1.7296 1.7332v9.0667h1.6c1.614 0 2.9275-1.3156 2.9275-2.933 0-1.6173-1.3136-2.9333-2.9276-2.9333h-.6654V7.3334h.6654c2.5722 0 4.6577 2.0897 4.6577 4.667 0 2.5774-2.0855 4.6666-4.6577 4.6666H12.642zM7.9837 7.333h3.3291v12.533c-.9555 0-1.73-.7759-1.73-1.7332V9.0662H7.9837c-1.6146 0-2.9277 1.316-2.9277 2.9334 0 1.6175 1.3131 2.9333 2.9277 2.9333h.6654v1.7332h-.6654c-2.5725 0-4.6577-2.0892-4.6577-4.6665 0-2.5771 2.0852-4.6666 4.6577-4.6666Z"/></svg>',
                70, 120, 'M250 250 H160 Q150 250 150 240 V130 Q150 120 140 120 H70', '#B3271A', 3.5],
            ['Odoo', '<svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="22" fill="#714B67"/><circle cx="24" cy="24" r="10" fill="white"/><circle cx="24" cy="24" r="5" fill="#714B67"/></svg>',
                70, 380, 'M250 250 H160 Q150 250 150 260 V370 Q150 380 140 380 H70', '#55B9C7', 2.8],
            ['Microsoft 365', '<svg viewBox="0 0 23 23" fill="none"><rect x="1" y="1" width="10" height="10" fill="#F25022"/><rect x="12" y="1" width="10" height="10" fill="#7FBA00"/><rect x="1" y="12" width="10" height="10" fill="#00A4EF"/><rect x="12" y="12" width="10" height="10" fill="#FFB900"/></svg>',
                250, 60, 'M250 250 V60', '#C48273', 0],
            ['Excel', '<svg viewBox="0 0 48 48" fill="none"><rect x="14" y="6" width="28" height="36" rx="3" fill="#21A366"/><rect x="28" y="6" width="14" height="12" fill="#33C481"/><rect x="28" y="18" width="14" height="12" fill="#107C41"/><rect x="28" y="30" width="14" height="12" fill="#185C37"/><rect x="6" y="13" width="22" height="22" rx="3" fill="#107C41"/><path d="M11.5 18.5h3.6l2.4 4.3 2.5-4.3h3.4l-4.1 6.6 4.2 6.4h-3.6l-2.5-4.3-2.5 4.3h-3.5l4.2-6.4z" fill="#fff" transform="translate(0 -1.5)"/></svg>',
                250, 440, 'M250 250 V440', '#B3271A', 2.1],
            ['SharePoint', '<svg viewBox="0 0 48 48" fill="none"><circle cx="30" cy="18" r="12" fill="#0364B8"/><circle cx="18" cy="28" r="10" fill="#0078D4"/><circle cx="10" cy="36" r="8" fill="#1490DF"/><rect x="10" y="28" width="28" height="14" rx="2" fill="#1490DF"/></svg>',
                430, 120, 'M250 250 H340 Q350 250 350 240 V130 Q350 120 360 120 H430', '#55B9C7', 0.7],
            ['Power BI', '<svg viewBox="0 0 48 48" fill="none"><rect x="6" y="28" width="8" height="14" rx="2" fill="#F2C811"/><rect x="18" y="20" width="8" height="22" rx="2" fill="#F2C811"/><rect x="30" y="10" width="8" height="32" rx="2" fill="#F2C811"/></svg>',
                430, 380, 'M250 250 H340 Q350 250 350 260 V370 Q350 380 360 380 H430', '#C48273', 1.4],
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
                <p class="mt-6 max-w-[50ch] text-[18px] leading-[1.6] text-[#424242]">Trabajamos sobre las herramientas que ya usa. Llevamos su contabilidad, impuestos y planillas, y le devolvemos información clara para decidir.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="{{ $btn }} bg-primary text-white hover:bg-[#962219]">Agende su diagnóstico gratuito</a>
                    <a href="#servicios" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">Ver servicios</a>
                </div>
            </div>

            {{-- Ilustración: logos de las herramientas conectados al símbolo de Otium --}}
            <div class="relative w-full max-w-[520px] mx-auto aspect-square" role="img" aria-label="QuickBooks, Odoo, Microsoft 365, Excel, SharePoint y Power BI conectados con Otium">
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 500 500" fill="none" aria-hidden="true">
                    {{-- Cuadrícula de puntos de fondo --}}
                    <defs><pattern id="v3-dots" width="25" height="25" patternUnits="userSpaceOnUse"><circle cx="12.5" cy="12.5" r="1" fill="#D9D4D1"/></pattern></defs>
                    <rect x="20" y="20" width="460" height="460" rx="12" fill="url(#v3-dots)"/>
                    @foreach ($tools as $i => $t)
                        <path id="v3-l{{ $i }}" d="{{ $t[4] }}" stroke="#CFCAC7" stroke-width="1.5" stroke-linejoin="round"/>
                    @endforeach
                    {{-- Cada 4,2 s Otium envía un paquete a cada herramienta, en sentido horario y escalonado.
                         Una estela de color recorre la línea junto al paquete cuadrado. --}}
                    @foreach ($tools as $i => [$name, $svg, $x, $y, $d, $color, $begin])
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

                @foreach ($tools as [$name, $svg, $x, $y, $d, $color, $begin])
                    <div class="v3-hit absolute -translate-x-1/2 -translate-y-1/2 w-[17.6%] aspect-square grid place-items-center bg-white rounded-xl border border-[#DCDCDC] shadow-[0_10px_24px_-14px_rgb(0_0_0/.25)] [&>svg]:w-[50%] [&>svg]:h-[50%]"
                         style="left: {{ $x / 5 }}%; top: {{ $y / 5 }}%; --hit: {{ $color }}; animation-delay: {{ $begin }}s" title="{{ $name }}">{!! $svg !!}</div>
                @endforeach

                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[26%] aspect-square">
                    <span class="v3-pulse absolute inset-0 rounded-[22%]"></span>
                    <div class="relative w-full h-full grid place-items-center rounded-[22%] bg-[#1C0C0C] shadow-[0_20px_25px_-5px_rgb(0_0_0/.18),0_8px_10px_-6px_rgb(0_0_0/.12)]">
                        <img src="/images/simbolo-otium.svg" alt="" width="188" height="241" class="w-[52%] h-auto">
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
                <a href="#internacional" class="mt-auto pt-5 {{ $link }} self-start">Ver cómo acompañamos a empresas extranjeras <span aria-hidden="true">→</span></a>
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
                <p class="{{ $mono }}">Nuestra Oferta</p>
                <h2 class="{{ $h2 }}">Nuestros Servicios</h2>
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

    {{-- Cómo trabajamos / Nuestro enfoque: los seis pilares del inicio original en una hoja con reglas finas --}}
    @php
        $icon = fn ($d) => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="'.$d.'"/></svg>';
        $pillars = [
            ['Cierres contables a tiempo', 'Cerramos su contabilidad cada mes en fechas acordadas, para que tenga sus números cuando los necesita.', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Cumplimiento tributario', 'Revisamos cada declaración antes de presentarla y le avisamos de los vencimientos con anticipación.', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Integración de sistemas', 'Conectamos QuickBooks u Odoo con Microsoft 365, SharePoint y Power BI.', 'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z'],
            ['Trazabilidad documental', 'Sus documentos ordenados en SharePoint. Los encuentra desde donde esté, sin buscar en correos.', 'M3 7a2 2 0 012-2h3l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7zM8 13h8'],
            ['Tableros en Power BI', 'Ventas, gastos, impuestos y flujo de caja en un tablero que su gerencia entiende.', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['Acompañamiento estratégico', 'Además de cumplir con el SIN, le ayudamos a entender sus números y a decidir con ellos.', 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
        ];
    @endphp
    <section id="como-trabajamos" class="relative py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} overflow-hidden scroll-mt-24">
        <div class="v3-grid absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="relative container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Cómo trabajamos</p>
                <h2 class="{{ $h2 }}">Nuestro Enfoque</h2>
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

            {{-- Herramientas: las del hero, con nombre y para qué las usamos --}}
            @php
                $logos = collect($tools)->mapWithKeys(fn ($t) => [$t[0] => $t[1]]);
                $techRoles = [
                    'QuickBooks'    => 'Contabilidad en la nube',
                    'Odoo'          => 'ERP y contabilidad',
                    'Excel'         => 'Análisis y conciliaciones',
                    'Microsoft 365' => 'Correo y trabajo en equipo',
                    'SharePoint'    => 'Documentos y archivo',
                    'Power BI'      => 'Tableros para gerencia',
                ];
            @endphp
            <div class="mt-16">
                <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                    <h3 class="text-[20px] font-medium tracking-[-0.01em] text-[#151515]">Trabajamos con la tecnología que ya conoce</h3>
                    <p class="{{ $body }}">O le ayudamos a adoptarla.</p>
                </div>
                <ul class="mt-5 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                    @foreach ($techRoles as $name => $role)
                        <li class="bg-white flex items-center gap-3 px-4 py-4">
                            <span class="shrink-0 w-9 h-9 grid place-items-center [&>svg]:w-8 [&>svg]:h-8" aria-hidden="true">{!! $logos[$name] !!}</span>
                            <span class="min-w-0">
                                <span class="block text-[15px] font-semibold text-[#151515]">{{ $name }}</span>
                                <span class="block {{ $chip }} text-[11px] leading-snug text-[#6b6767]">{{ $role }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Sectores: tabla de celdas con reglas finas --}}
    <section class="py-24 md:py-28 bg-white border-t {{ $rule }}">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Experiencia sectorial</p>
                <h2 class="{{ $h2 }}">Sectores en los que trabajamos</h2>
            </div>
            <ul class="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach (['Comercio', 'Servicios profesionales', 'Industria', 'Gastronomía y alimentos', 'Importación y distribución', 'Construcción e inmobiliario', 'Tecnología', 'Exportadores', 'Asociaciones y fundaciones', 'Restaurantes y franquicias', 'Empresas extranjeras en Bolivia'] as $sector)
                    <li class="px-5 py-6 flex items-center {{ $loop->last ? 'bg-[#FFF3EE]' : 'bg-white' }}">
                        <span class="text-[16px] font-medium {{ $loop->last ? 'text-primary' : 'text-[#151515]' }}">{{ $sector }}</span>
                    </li>
                @endforeach
                <li class="bg-white">
                    <a href="#internacional" class="h-full px-5 py-6 flex items-center gap-2 text-[16px] font-semibold text-[#151515] hover:bg-[#F6F6F6] transition-colors">¿Viene de afuera? <span aria-hidden="true">→</span></a>
                </li>
            </ul>
        </div>
    </section>

    {{-- Empresas extranjeras: contenido del inicio original (Doing Business in Bolivia + International Reach de GGI)
         en una sola banda oscura. Arriba qué hacemos por una empresa que llega a Bolivia, con cifras;
         abajo la red GGI para cuando necesita apoyo en otros países. --}}
    @php $monoAccent = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-accent"; @endphp
    <section id="internacional" class="relative py-24 md:py-32 bg-ink text-white overflow-hidden scroll-mt-24">
        <div class="v3-grid-dark absolute inset-0" aria-hidden="true"></div>
        <div class="relative container-2026">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] gap-12 lg:gap-20 items-center">
                <div>
                    <p class="{{ $monoAccent }}">Empresas extranjeras · Doing Business in Bolivia</p>
                    <h2 class="mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-white text-balance">¿Su empresa quiere operar en Bolivia?</h2>
                    <p class="mt-5 max-w-[52ch] text-[17px] leading-[1.6] text-white/75">Lo acompañamos en cada paso: constitución legal, NIT, impuestos y contabilidad, desde el primer día y en su idioma.</p>
                    <ul class="mt-8 space-y-3.5">
                        @foreach ([
                            'Constitución de sucursal o sociedad nueva en Bolivia',
                            'Apostillas, poderes y documentación internacional',
                            'Contabilidad, impuestos y planillas bajo normativa boliviana',
                        ] as $item)
                            <li class="flex items-start gap-3 text-[16px] text-white/90">
                                <svg class="w-5 h-5 mt-0.5 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('doing-business') }}" class="mt-10 {{ $btn }} bg-brand-light text-[#151515] hover:bg-white">Ver guía completa</a>
                </div>

                {{-- Cifras --}}
                <dl class="grid grid-cols-2 gap-px bg-white/15 border border-white/15 rounded-lg overflow-hidden">
                    @foreach ([
                        ['25 %', 'Tasa del IUE para empresas'],
                        ['20', 'Días hábiles para constituir una empresa'],
                        ['3', 'Idiomas de atención'],
                        ['15+', 'Años trabajando con clientes internacionales'],
                    ] as [$n, $label])
                        <div class="bg-ink px-6 py-8 md:px-8 md:py-10 flex flex-col">
                            <dt class="mt-2 text-[14px] leading-snug text-white/70">{{ $label }}</dt>
                            <dd class="order-first text-[clamp(36px,4vw,52px)] font-medium leading-none tracking-[-0.03em] text-white tabular-nums">{{ $n }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Red GGI --}}
            <div class="mt-16 pt-10 border-t border-white/15 grid grid-cols-1 md:grid-cols-[auto_minmax(0,1fr)_auto] gap-6 md:gap-10 items-center">
                <span class="justify-self-start px-4 py-3 rounded-lg bg-white"><img src="/images/ggi-independent-member.png" alt="GGI Independent Member" width="1000" height="319" loading="lazy" class="h-10 w-auto"></span>
                <div>
                    <p class="text-[20px] font-medium text-white">Experiencia en Bolivia, alcance global</p>
                    <p class="mt-2 max-w-[70ch] text-[15px] leading-relaxed text-white/70">Como miembro independiente de GGI, Otium trabaja con una red de firmas profesionales en más de 120 países. Si su empresa necesita apoyo fuera de Bolivia, lo coordinamos con el mismo equipo de siempre.</p>
                </div>
                <a href="{{ route('international') }}" class="inline-flex items-center gap-2 text-[15px] font-semibold text-white underline decoration-white/30 underline-offset-4 hover:decoration-accent transition-[text-decoration-color] duration-200 whitespace-nowrap">Explorar alcance internacional <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    {{-- Quiénes somos: texto a la izquierda y, a la derecha, mapa de Bolivia (public/images/mapa-bolivia.svg, Natural Earth
         1:50m) con las dos oficinas y líneas que llegan desde fuera: empresas extranjeras que operan en el país. --}}
    @php
        // Coordenadas en el lienzo del mapa (600×477), proyectadas desde lat/long reales.
        $lp = [178.7, 245.5];   // La Paz
        $sc = [308.3, 280.4];   // Santa Cruz
        $arrivals = [
            ['M555 42 Q470 130 308.3 280.4', 0],
            ['M560 430 Q460 330 308.3 280.4', 1.6],
            ['M42 42 Q100 160 178.7 245.5', 0.8],
        ];
        $globe = '<svg class="w-[55%] h-[55%]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/></svg>';
    @endphp
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] gap-14 lg:gap-20 items-center">
            <div>
                <p class="{{ $mono }}">La firma</p>
                <h2 class="{{ $h2 }}">Quiénes Somos</h2>
                <p class="mt-5 {{ $body }} text-[17px]">Otium nace en 2011 con la idea de ofrecer servicios contables, tributarios y de auditoría más cercanos y ordenados. Con los años pasamos a un modelo de contabilidad digital, con Microsoft 365, SharePoint y reportes de gestión.</p>
                <p class="mt-4 {{ $body }} text-[17px]">Hoy trabajamos desde La Paz y Santa Cruz con empresas bolivianas y con empresas extranjeras que operan en el país.</p>
                <dl class="mt-8 border-t {{ $rule }}">
                    @foreach ([
                        ['Oficinas', 'La Paz y Santa Cruz'],
                        ['Clientes', 'Empresas bolivianas y extranjeras'],
                        ['Idiomas', 'Español, inglés y portugués'],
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
                            <g font-family="IBM Plex Mono, ui-monospace, monospace" font-size="11" fill="#8a8585" letter-spacing=".04em">
                                <text x="40" y="100">PERÚ</text>
                                <text x="470" y="120">BRASIL</text>
                                <text x="405" y="420">PARAGUAY</text>
                                <text x="262" y="462">ARGENTINA</text>
                                <text x="96" y="410">CHILE</text>
                            </g>
                            <text x="232" y="170" font-family="IBM Plex Mono, ui-monospace, monospace" font-size="13" font-weight="500" fill="#8C4F43" letter-spacing=".18em">BOLIVIA</text>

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

    {{-- Por qué elegirnos: contenido del inicio original (cuatro ventajas + foto del equipo), en hoja con reglas finas --}}
    <section class="relative py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} overflow-hidden">
        <div class="v3-grid absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="relative container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Nuestras ventajas</p>
                <h2 class="{{ $h2 }}">Por Qué Elegirnos</h2>
            </div>

            <div class="mt-14 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                <figure class="relative bg-white min-h-[320px]">
                    <img src="/images/otium/chouse/img_seccion_porqueelegrinos.webp" alt="Integrantes de Otium con la bandera de la firma en la cumbre de una montaña" width="1200" height="675" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                </figure>
                <ul class="bg-white">
                    @foreach ([
                        ['Cierre antes del día 10', 'Es un compromiso de fecha: con la información a tiempo, el día 10 usted ya tiene el mes cerrado y el reporte para gerencia.', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['Siempre el mismo equipo', 'Su contador, su especialista tributario y su analista son las mismas personas todos los meses. No tiene que volver a explicar su empresa.', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['Dos oficinas, un solo equipo', 'Lo atendemos en persona en La Paz o en Santa Cruz, con los mismos procesos en las dos ciudades.', 'M12 21s7-6.5 7-11.5a7 7 0 00-14 0C5 14.5 12 21 12 21zM12 11.8a2.3 2.3 0 100-4.6 2.3 2.3 0 000 4.6z'],
                        ['Firma registrada ante el CAUB', 'Estamos habilitados para emitir dictámenes de auditoría, además de llevar su contabilidad e impuestos.', 'M3 9.5 12 4l9 5.5M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18'],
                    ] as [$t, $d, $path])
                        <li class="flex gap-5 px-6 lg:px-8 py-6 {{ $loop->last ? '' : 'border-b border-[#EEEEEE]' }}">
                            <span class="shrink-0 w-10 h-10 grid place-items-center rounded-lg border {{ $rule }} text-[#151515]">{!! $icon($path) !!}</span>
                            <span>
                                <span class="block text-[18px] font-semibold text-[#151515]">{{ $t }}</span>
                                <span class="block mt-1.5 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Clientes: tarjeta amplia con carrusel (texto original de cada cliente, sin editar) --}}
    @php
        $testimonials = [
            ['En Intesprog valoramos el acompañamiento de Otium en temas contables y tributarios. Durante más de 7 años, su apoyo nos ha permitido trabajar con mayor criterio y tranquilidad.', 'Dalcy Aguilar', 'Gerente General, Intesprog SRL'],
            ['Valoro mucho el acompañamiento de Otium en temas laborales. Nos han apoyado con seriedad, criterio y claridad en situaciones importantes, dándonos mayor tranquilidad al momento de tomar decisiones.', 'Juan Carlos Medina', 'Gerente General, Casa del Camba'],
            ['Otium nos ha acompañado en temas tributarios y contables en el transcurso de la expansión de la marca. Su apoyo me ha dado información valiosa para tomar decisiones.', 'Bianca Foianini', 'CEO/Founder, La Fábrica de Biancaflor'],
            ['En iTeam SRL valoramos el trabajo de Otium en temas contables y tributarios, porque nos ha ayudado a manejar estos procesos con más orden, claridad y confianza a lo largo de 8 años.', 'Marcelo Espinoza', 'Gerente General, iTeam SRL'],
            ["I have been working with Otium since the very beginning of my business journey, and honestly, it has been one of the best professional experiences I've had. Their team is always professional, supportive, and whenever I need help, they are always there for me.", 'Karan Sharma', 'Propietario, Sabor de la India', 'en'],
            ['Otium was a member of IECnet — they performed their activities in a very professional and good standing way during their time with us.', 'Stefano Ciccioriccio', 'Partner, Ciccioriccio e Associati', 'en'],
        ];
        $total = count($testimonials);
    @endphp
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026" x-data="{ i: 0, n: {{ $total }} }">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Testimonios</p>
                <h2 class="{{ $h2 }}">Lo que dicen nuestros clientes</h2>
            </div>

            <div class="mt-10 grid rounded-lg bg-[#EEF7F8] p-6 md:p-12 min-h-[300px]" aria-live="polite">
                @foreach ($testimonials as $k => $t)
                    <figure class="[grid-area:1/1] grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_240px] gap-8 lg:gap-14 items-end"
                            x-show="i === {{ $k }}" @if ($k) style="display:none" @endif
                            x-transition:enter="transition-opacity duration-200 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="transition-opacity duration-150 ease-out" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                            @isset($t[3]) lang="{{ $t[3] }}" @endisset>
                        <blockquote class="text-[clamp(21px,2.3vw,30px)] font-normal leading-[1.4] tracking-[-0.01em] text-[#151515] text-pretty">“{{ $t[0] }}”</blockquote>
                        <figcaption class="lg:pb-1 border-t lg:border-t-0 lg:border-l border-[#CFE3E6] pt-4 lg:pt-0 lg:pl-6">
                            <span class="block text-[16px] font-semibold text-[#151515]">{{ $t[1] }}</span>
                            <span class="block mt-1 text-sm text-[#4f5455]">{{ $t[2] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-center gap-3">
                    <span class="{{ $chip }} text-[#6b6767] tabular-nums" aria-hidden="true"><span x-text="String(i + 1).padStart(2, '0')">01</span> / {{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" @click="i = (i - 1 + n) % n" class="w-10 h-10 grid place-items-center rounded-full bg-[#151515] text-white hover:bg-primary transition-colors" aria-label="Testimonio anterior">
                        <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
                    </button>
                    <button type="button" @click="i = (i + 1) % n" class="w-10 h-10 grid place-items-center rounded-full bg-[#151515] text-white hover:bg-primary transition-colors" aria-label="Testimonio siguiente">
                        <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="m6 3 5 5-5 5"/></svg>
                    </button>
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
                <h2 class="{{ $h2 }}">Últimos Insights</h2>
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

    {{-- Cierre: banda oscura con la tinta de Otium --}}
    <section class="relative py-20 md:py-24 bg-ink text-white overflow-hidden">
        <div class="v3-grid-dark absolute inset-0" aria-hidden="true"></div>
        <div class="relative container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_auto] gap-10 items-center">
            <div>
                <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-accent">Diagnóstico gratuito</p>
                <h2 class="mt-3 max-w-[22ch] text-[clamp(30px,3.4vw,44px)] font-medium leading-[1.15] tracking-[-0.025em] text-white text-balance">¿Quiere ordenar las finanzas de su empresa?</h2>
                <p class="mt-4 max-w-[56ch] text-[17px] leading-[1.6] text-white/75">Escríbanos y uno de nuestros especialistas hará una primera revisión gratuita de su contabilidad, impuestos y reportes.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="{{ $btn }} bg-brand-light text-[#151515] hover:bg-white">Agende su diagnóstico gratuito</a>
                <a href="{{ route('services.consultorio') }}" class="{{ $btn }} text-white shadow-[inset_0_0_0_1px_rgb(255_255_255/.4)] hover:bg-white/10">Consultorio Otium</a>
            </div>
        </div>
    </section>
</x-layout>
