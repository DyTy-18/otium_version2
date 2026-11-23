<x-layout
    title="QuickBooks + Contabilidad en Bolivia | Otium"
    description="Llevamos o supervisamos su contabilidad directamente en QuickBooks, conectada con el cumplimiento tributario en Bolivia. Atención en español o inglés."
>
    {{-- QuickBooks + Contabilidad con la estética del inicio. El título y el H1 vienen de la página entregada por Otium
         (reporte, punto 2.3). Secciones: hero animado, modalidades, por qué Otium, qué recibe y preguntas frecuentes. --}}
    @php
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $check = '<svg class="w-4 h-4 mt-1 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>';
    @endphp

    <x-svc.hero :name="__('QuickBooks + Contabilidad')"
        :lead="__('Llevamos o supervisamos su contabilidad directamente en QuickBooks, conectada con los impuestos en Bolivia.')"
        secondary-href="#modalidades" :secondary-label="__('Ver modalidades')"
        :diffs="[
            [__('Criterio local'), __('Conectado con el SIN y el SIAT.')],
            [__('Acceso desde cualquier lugar'), __('Para gerencia o casa matriz.')],
            [__('Español o inglés'), __('Reuniones y reportes en ambos idiomas.')],
        ]">
        <x-slot:title>{{ __('Su operación en Bolivia.') }} <span class="text-primary">{{ __('Su contabilidad en QuickBooks.') }}</span> {{ __('Bajo control desde cualquier lugar.') }}</x-slot:title>
        <x-svc.anim.quickbooks />
    </x-svc.hero>

    {{-- Modalidades --}}
    <section id="modalidades" class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC] scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('¿Quién lleva actualmente su contabilidad?')" :title="__('Delegue la contabilidad o mantenga su equipo interno.')">
                {{ __('El alcance final se define después de entender la operación.') }}
            </x-svc.section-head>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
                @foreach ([
                    ['QB Contable', __('Otium lleva su contabilidad en QuickBooks.'), __('Para empresas que prefieren delegar y mantener acceso directo a su información.'),
                        [__('Registro de compras, ventas, bancos y asientos.'), __('Conciliaciones bancarias y de saldos.'), __('Cierre y estados financieros.'), __('Declaraciones tributarias incluidas.')]],
                    ['QB Controller', __('Su equipo contabiliza. Otium revisa y controla.'), __('Para empresas con contador propio que quieren una segunda revisión.'),
                        [__('Revisión de registros, saldos y bancos.'), __('Observaciones y ajustes.'), __('Supervisión del cierre y de los impuestos.'), __('Mensual, trimestral o semestral.')]],
                ] as [$tag, $t, $d, $items])
                    <div class="bg-white px-7 lg:px-9 py-8">
                        <span class="inline-block px-2 py-1 rounded bg-brand-light {{ $mono }}">{{ $tag }}</span>
                        <h3 class="mt-5 text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $t }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</p>
                        <ul class="mt-6 grid gap-2.5">
                            @foreach ($items as $item)
                                <li class="flex gap-2.5 text-[15px] text-[#151515]">{!! $check !!}{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
                @foreach ([
                    ['QB Checkup', __('Una revisión del último mes: diagnóstico, semáforo y plan de acción.')],
                    [__('Puesta en marcha de QuickBooks'), __('Configuramos QuickBooks, cargamos saldos y capacitamos a su equipo.')],
                ] as [$t, $d])
                    <div class="bg-white px-7 lg:px-9 py-6">
                        <h3 class="text-[17px] font-semibold text-[#151515]">{{ $t }}</h3>
                        <p class="mt-1.5 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Por qué Otium --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué resolvemos')" :title="__('Tener QuickBooks no es lo mismo que tener la contabilidad bajo control.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Visibilidad desde fuera de Bolivia')">{{ __('Gerencia o casa matriz ven QuickBooks sin esperar reportes de terceros.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Criterio contable local')">{{ __('Revisamos la información con la normativa boliviana.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Conexión con tributación')">{{ __('QuickBooks no reemplaza al SIN; nosotros conectamos ambos.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Una segunda capa de control')">{{ __('Si ya tiene contador, revisamos su trabajo y el cierre.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Su contabilidad al día, conciliada y explicada.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('QuickBooks actualizado')">{{ __('Registrado o revisado, según la modalidad.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Estados financieros')">{{ __('Balance General y Estado de Resultados.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Cumplimiento tributario')">{{ __('Declaraciones preparadas y presentadas.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Seguimiento Otium')">{{ __('Un resumen con resultados, variaciones y pendientes.') }}</x-svc.card>
            </x-svc.grid>
            <div class="mt-6 flex flex-col md:flex-row md:items-center justify-between gap-4 rounded-lg border border-[#DCDCDC] bg-white px-6 py-5">
                <p class="text-[15px] leading-relaxed text-[#424242]">{{ __('El pago de los impuestos lo hace su empresa; nosotros le avisamos los importes y los vencimientos.') }}</p>
                <a href="{{ route('services.outsourcing') }}#reporte" class="shrink-0 inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary group">
                    {{ __('Pruebe el reporte mensual') }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                </a>
            </div>
        </div>
    </section>

    <x-svc.faq :items="[
        [__('¿Necesito tener QuickBooks antes de contratar Otium?'), __('No. Si todavía no lo usa, le ayudamos a ponerlo en marcha.')],
        [__('Ya tengo contador. ¿Puedo contratar solamente revisión?'), __('Sí. Con QB Controller su equipo sigue registrando y nosotros revisamos, ajustamos y acompañamos el cierre.')],
        [__('¿QuickBooks se conecta directamente con el SIN?'), __('No. Son sistemas distintos; nosotros conciliamos la información y presentamos las declaraciones incluidas.')],
        [__('¿Otium paga los impuestos por la empresa?'), __('No. Preparamos y presentamos las declaraciones y le avisamos los importes; el pago lo hace su empresa.')],
        [__('¿Pueden trabajar en inglés?'), __('Sí. Reuniones, consultas y reportes pueden ser en inglés o en español.')],
    ]" />

    <x-svc.related :routes="['services.outsourcing', 'services.gestion-tributaria', 'services.sharepoint-documental']" />

    <x-cta-final />
</x-layout>
