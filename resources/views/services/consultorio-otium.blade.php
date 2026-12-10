<x-layout
    title="Consultorio contable y tributario | Otium"
    description="Consulta con un especialista de Otium sobre un problema contable, tributario o laboral puntual. Orientación en la reunión e informe escrito."
>
    {{-- Consultorio Otium con la estética del inicio. El H1 y los botones (WhatsApp + Microsoft Bookings) vienen
         de la página entregada por Otium (reporte, punto 2.1). La tarifa ya no se publica (revisión del 2 dic. 2026):
         se confirma por WhatsApp antes de agendar; aquí no va ningún monto, tampoco en el schema. Secciones: hero animado, casos, qué incluye el informe,
         cómo agendar, preguntas frecuentes y servicios relacionados. --}}
    @php
        $waConsulta = 'https://wa.me/59170654104?text=' . rawurlencode('Hola, quiero agendar una consulta en el Consultorio Otium. Mi tema es: ');
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
    @endphp

    <x-svc.hero :name="__('Consultorio Otium')"
        :lead="__('Para un problema contable, tributario, laboral o financiero puntual: un especialista le da su orientación en la reunión y un informe por escrito en los días siguientes.')"
        :primary-href="$waConsulta" :primary-label="__('Agendar por WhatsApp')" primary-external
        secondary-href="#reservar" :secondary-label="__('Ver horarios en línea')"
        :diffs="[
            [__('Tarifa accesible'), __('Se la confirmamos por WhatsApp antes de agendar.')],
            [__('30 a 60 minutos'), __('Presencial o por Microsoft Teams.')],
            [__('Informe en 3 días hábiles'), __('De 2 a 3 páginas, en PDF.')],
        ]">
        <x-slot:title>{{ __('Una consulta. Una respuesta clara.') }} <span class="text-primary">{{ __('Un informe por escrito.') }}</span></x-slot:title>
        <x-svc.anim.consultorio />
    </x-svc.hero>

    {{-- Casos --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Casos frecuentes')" :title="__('Para preguntas concretas que no pueden esperar.')">
                {{ __('Si su duda cabe en una frase, probablemente cabe en una consulta.') }}
            </x-svc.section-head>
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Un impuesto subió y no sabe por qué')">{{ __('La liquidación del SIN o de la alcaldía no se parece a la del año pasado.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Recibió una notificación')">{{ __('Una vista de cargo o un requerimiento con plazo.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Debe decidir algo con efecto tributario')">{{ __('Comprar un inmueble, distribuir utilidades o cambiar de régimen.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Necesita una segunda opinión')">{{ __('Sobre un cálculo o un criterio de su contador.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Un tema laboral puntual')">{{ __('Finiquitos, aguinaldos o aportes.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Una cifra que no cuadra')">{{ __('La contabilidad, los formularios y el banco no coinciden.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué incluye el informe --}}
    <section id="informe" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Un informe breve, escrito para que se entienda sin ser contador.')">
                {{ __('De 2 a 3 páginas, para compartir con su gerencia o sus socios.') }}
            </x-svc.section-head>
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Conclusión')">{{ __('La respuesta a su pregunta, al inicio.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Antecedentes')">{{ __('Los hechos y los documentos revisados.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Problemas detectados')">{{ __('Qué encontramos y qué tan seguro es cada hallazgo.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Normativa aplicada')">{{ __('Las leyes y los artículos que lo respaldan.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Recomendaciones')">{{ __('Alternativas ordenadas por prioridad.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Próximos pasos')">{{ __('Qué hacer ya y qué información falta.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 text-[15px] text-[#424242]">{{ __('La consulta orienta. Revisiones integrales, auditorías, trámites o recursos ante la Administración Tributaria se cotizan aparte.') }}</p>
        </div>
    </section>

    {{-- Cómo agendar --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,.85fr)] gap-10 lg:gap-16 items-start">
            <div>
                <p class="{{ $mono }}">{{ __('Cómo agendar') }}</p>
                <h2 class="mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance">{{ __('Traiga su pregunta. Llévese una respuesta y un plan por escrito.') }}</h2>
                <ol class="mt-8 border-t border-[#DCDCDC]">
                    @foreach ([
                        __('Escríbanos por WhatsApp y cuéntenos el tema de su consulta.'),
                        __('Le confirmamos la tarifa y coordinamos la modalidad, el día y la hora.'),
                        __('Pague por QR o transferencia; con el pago, la consulta queda confirmada.'),
                        __('Traiga a la reunión los documentos relacionados con el caso.'),
                    ] as $i => $step)
                        <li class="grid grid-cols-[32px_1fr] gap-3 py-4 border-b border-[#DCDCDC] text-[16px] text-[#151515]">
                            <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-primary tabular-nums pt-1">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            {{ $step }}
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="rounded-lg border border-[#DCDCDC] bg-white px-7 lg:px-9 py-8">
                <p class="{{ $mono }}">{{ __('Consulta + informe escrito') }}</p>
                <p class="mt-3 text-[30px] font-medium leading-tight tracking-[-0.02em] text-[#151515] text-balance">{{ __('Tarifa accesible, según su tema') }}</p>
                <p class="mt-3 text-[15px] leading-relaxed text-[#424242]">{{ __('Escríbanos por WhatsApp con su consulta y le confirmamos la tarifa antes de agendar. Con factura. Presencial o virtual.') }}</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <x-svc.btn :href="$waConsulta" external>{{ __('Agendar por WhatsApp') }}</x-svc.btn>
                    <x-svc.btn href="#reservar" variant="secondary">{{ __('Ver horarios en línea') }}</x-svc.btn>
                </div>
                <p class="mt-7 pt-5 border-t border-[#EEEEEE] text-[13px] leading-relaxed text-[#4f5455]">{{ __('Una consulta por tema. El informe se basa en la información presentada y no constituye auditoría ni dictamen.') }}</p>
            </div>
        </div>
    </section>

    <x-svc.bookings :title="__('Elija el día y la hora de su consulta.')" :lead="__('Los horarios disponibles salen del calendario de Otium.')"
        :frame-title="__('Calendario de reservas del Consultorio Otium')" />

    <x-svc.faq :items="[
        [__('¿Quién me atiende?'), __('Un especialista de Otium con experiencia en su tema. La misma persona lo atiende en la reunión y firma el informe.')],
            [__('¿Qué pasa si mi caso necesita más de una hora?'), __('Le decimos qué se resuelve con la consulta y, si hace falta más trabajo, le enviamos una propuesta antes de empezar.')],
            [__('¿El informe sirve para presentarlo ante el SIN o la alcaldía?'), __('No. Es una opinión profesional para que usted decida; no reemplaza un recurso, una declaración ni un dictamen.')],
            [__('¿En qué se diferencia de la reunión sin costo?'), __('La reunión sin costo sirve para conocer su empresa y proponerle un servicio. La consulta resuelve un problema concreto, con un informe por escrito.')],
            [__('¿La información que comparto es confidencial?'), __('Sí. Tratamos su caso con la misma reserva que en todos nuestros servicios.')],
        ]" />

    <x-svc.related :routes="['services.gestion-tributaria', 'services.outsourcing-laboral', 'services.consultoria']" />

    <x-cta-final />
</x-layout>
