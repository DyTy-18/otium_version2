<x-layout
    title="Outsourcing contable digital en Bolivia | Otium"
    description="Equipo contable externo con gestión tributaria incluida, SharePoint y reportes en la nube para empresas en Bolivia."
>
    {{-- Outsourcing contable con la estética del inicio. Seis secciones: hero con el ciclo mensual animado, antes/después,
         qué hacemos, reporte mensual interactivo (punto 7.6 del reporte; destino de "Pruebe el reporte mensual" en /servicios),
         responsabilidades y servicios relacionados. --}}
    @php
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $chip = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium";
        $rule = 'border-[#DCDCDC]';

    @endphp

    <x-svc.hero :name="__('Outsourcing contable digital')"
        :lead="__('Llevamos la contabilidad y los impuestos de su empresa mes a mes, con todos los respaldos ordenados en SharePoint.')"
        secondary-href="#reporte" :secondary-label="__('Vea un reporte de ejemplo')"
        :diffs="[
            [__('Gestión tributaria incluida'), __('Contabilidad e impuestos en un solo proceso.')],
            [__('SharePoint documental'), __('Respaldos y reportes en la nube.')],
            [__('Equipo contable externo'), __('Las mismas personas todos los meses.')],
        ]">
        <x-slot:title>{{ __('Su contabilidad,') }} <span class="text-primary">{{ __('ordenada y cerrada') }}</span> {{ __('cada mes.') }}</x-slot:title>
        <x-svc.cycle :label="__('El ciclo contable mensual')" :top="__('Cierre antes del')" :main="__('día 10')" :steps="[
            [__('Información'), 'M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h4'],
            [__('Organización'), 'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z'],
            [__('Registro'), 'M4 6h16M4 12h16M4 18h10'],
            [__('Conciliación'), 'M4 8h13l-3-3M20 16H7l3 3'],
            [__('Cierre + tributos'), 'M8 7V3m8 4V3M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zM9 14l2 2 4-4'],
            [__('Reportes'), 'M5 20V11M12 20V5M19 20v-6'],
        ]" />
    </x-svc.hero>

    {{-- Antes / después: el problema y lo que cambia, en un solo bloque --}}
    <section id="cambio" class="py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué cambia para el cliente')" :title="__('Tener contabilidad no es lo mismo que tenerla bajo control.')">
                {{ __('No eliminamos todo riesgo, pero sí logramos que el proceso mensual sea ordenado y visible para su gerencia.') }}
            </x-svc.section-head>
            <x-svc.change :pairs="[
                [__('Documentos repartidos en correos, chats y carpetas.'), __('Todo centralizado y ordenado en SharePoint.')],
                [__('El cierre empieza cuando el mes ya terminó.'), __('La información se trabaja durante el mes.')],
                [__('Las diferencias bancarias aparecen recién en una revisión.'), __('Conciliaciones y pendientes siempre a la vista.')],
                [__('La contabilidad solo sirve para cumplir.'), __('La contabilidad también sirve para decidir.')],
            ]" />
        </div>
    </section>

    {{-- Qué hacemos --}}
    <section id="que-hacemos" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué hacemos por su empresa')" :title="__('Un equipo que registra, concilia y cierra su mes.')">
                {{ __('El alcance se ajusta al tamaño y al movimiento de su empresa.') }}
            </x-svc.section-head>
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Registro contable')">{{ __('Compras, ventas, gastos, bancos, sueldos e impuestos.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Conciliaciones')">{{ __('Cruzamos los bancos con los registros y respaldos del mes.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Revisión documental')">{{ __('Señalamos a tiempo los respaldos que faltan y lo que no cuadra.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Gestión tributaria')">{{ __('Declaraciones mensuales conectadas con la contabilidad.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Cierre contable')">{{ __('Cierres mensuales y anuales, según lo acordado.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Reportes base')">{{ __('Balance, estado de resultados, mayores y saldos.') }}</x-svc.card>
                <x-svc.card :n="7" :title="__('Preparación para auditoría')">{{ __('Información lista para una revisión externa.') }}</x-svc.card>
                <x-svc.card :n="8" :title="__('Seguimiento')">{{ __('Pendientes y observaciones siempre a la vista.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 rounded-lg border border-[#CFE3E6] bg-[#EEF7F8] px-6 py-5 text-[15px] leading-relaxed text-[#424242]">
                <strong class="font-semibold text-[#151515]">{{ __('Objetivo de cierre:') }}</strong> {{ __('si recibimos la documentación a tiempo, trabajamos con el día 10 del mes siguiente como fecha objetivo.') }}
            </p>
        </div>
    </section>

    {{-- Lo que recibe: entregables + reporte mensual interactivo (punto 7.6 del reporte) --}}
    <section id="reporte" class="py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }} scroll-mt-24">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,.8fr)_minmax(0,1.2fr)] gap-10 lg:gap-16 items-start">
            <div class="lg:sticky lg:top-28">
                <p class="{{ $mono }}">{{ __('Qué recibe el cliente') }}</p>
                <h2 class="mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance">{{ __('Así se ve su reporte mensual') }}</h2>
                <p class="mt-5 text-[17px] leading-[1.6] text-[#424242]">{{ __('Junto al cierre, su gerencia recibe cada mes un resumen como este, con alertas sobre lo que conviene revisar.') }}</p>
                <ol class="mt-7 border-t {{ $rule }}">
                    @foreach ([
                        [__('Estados financieros'), __('Balance General y Estado de Resultados del mes.')],
                        [__('Mayores y saldos'), __('Mayores, sumas y saldos y análisis de cuentas.')],
                        [__('Conciliaciones'), __('Bancarias, con las diferencias aclaradas.')],
                        [__('Observaciones + pendientes'), __('Lo que falta y lo que necesita su respuesta.')],
                    ] as $i => [$t, $d])
                        <li class="grid grid-cols-[28px_1fr] gap-3 py-4 border-b {{ $rule }}">
                            <span class="{{ $chip }} text-[12px] text-primary tabular-nums pt-0.5">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>
                                <strong class="block text-[16px] font-semibold text-[#151515]">{{ $t }}</strong>
                                <span class="block mt-1 text-[14px] leading-relaxed text-[#424242]">{{ $d }}</span>
                            </span>
                        </li>
                    @endforeach
                </ol>
            </div>
            <x-reporte-mensual />
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section id="responsabilidades" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Un buen cierre se hace entre los dos.')">
                {{ __('Funciona mejor cuando en su empresa hay una persona que nos envía la información y responde las dudas.') }}
            </x-svc.section-head>
            <x-svc.responsibilities
                :otium="[
                    __('Registramos y clasificamos la información.'),
                    __('Conciliamos los bancos y revisamos los respaldos.'),
                    __('Presentamos los impuestos mensuales.'),
                    __('Cerramos el mes y le enviamos el reporte.'),
                    __('Archivamos todo en SharePoint.'),
                ]"
                :client="[
                    __('Envía facturas, extractos y comprobantes.'),
                    __('Nos da acceso a sus sistemas cuando hace falta.'),
                    __('Responde las dudas sobre sus operaciones.'),
                    __('Designa a una persona de contacto.'),
                    __('Decide los ajustes de su operación interna.'),
                ]" />
        </div>
    </section>

    <x-svc.related :routes="['services.gestion-tributaria', 'services.quickbooks', 'services.sharepoint-documental']" />

    <x-cta-final />
</x-layout>
