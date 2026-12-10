<x-layout
    title="{{ __('Impuestos para profesionales independientes en Bolivia | Otium') }}"
    description="{{ __('Inscripción, facturación y gestión tributaria para profesionales independientes, freelancers y trabajadores remotos en Bolivia. Otium Global Professionals.') }}"
>
    {{-- Otium Global Professionals con la estética del inicio. Contenido de la página entregada por Otium
         (OTIUM_Global_Professionals_V1.html), pasado a "usted". Secciones: hero animado, para quién, el servicio,
         estructuras, qué recibe, responsabilidades, preguntas frecuentes, contacto y servicios relacionados. --}}
    @php
        $waText = app()->getLocale() === 'en'
            ? 'Hello, I am interested in Otium Global Professionals and would like to learn more.'
            : 'Hola, me interesa Otium Global Professionals. Quisiera conocer más sobre el servicio.';
        $wa = 'https://wa.me/59170654104?text=' . rawurlencode($waText);
        $mail = 'mailto:info@otium.com.bo?subject=' . rawurlencode('Otium Global Professionals') . '&body=' . rawurlencode($waText);
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
    @endphp

    <x-svc.hero :name="__('Otium Global Professionals')"
        :lead="__('Inscripción, facturación y gestión tributaria para profesionales independientes, freelancers y trabajadores remotos. Usted se ocupa de su trabajo; nosotros, de sus impuestos.')"
        :primary-href="$wa" :primary-label="__('Conversemos sobre su caso')" primary-external
        secondary-href="#servicio" :secondary-label="__('Ver cómo funciona')"
        :diffs="[
            [__('Empiece bien'), __('Definimos la figura adecuada para su actividad.')],
            [__('Facture con respaldo'), __('En Bolivia o al exterior, según corresponda.')],
            [__('Cumpla con claridad'), __('Sabe qué se declaró y qué falta.')],
        ]">
        <x-slot:title>{{ __('Su actividad profesional en Bolivia,') }} <span class="text-primary">{{ __('sin fronteras.') }}</span></x-slot:title>
        <x-svc.anim.global-professionals />
    </x-svc.hero>

    {{-- Para quién --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Para quién')" :title="__('Distintas formas de trabajar, una misma necesidad.')">
                {{ __('Si tiene ingresos por su actividad profesional, necesita saber cómo formalizarse y cumplir sus obligaciones en Bolivia.') }}
            </x-svc.section-head>
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Trabajadores remotos')">{{ __('Vive en Bolivia y presta servicios independientes a empresas de otros países.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Tecnología y servicios digitales')">{{ __('Software, datos, diseño, marketing y consultoría.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Extranjeros en Bolivia')">{{ __('Está trasladando su residencia y quiere ordenar su situación tributaria.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Profesionales bolivianos')">{{ __('Tiene clientes en el país o en el exterior y quiere delegar su gestión fiscal.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- El servicio --}}
    <section id="servicio" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Nuestro servicio')" :title="__('Desde la primera decisión hasta el cumplimiento de cada período.')" />
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Diagnóstico tributario')">{{ __('Revisamos su actividad, sus documentos y sus clientes, dónde presta el servicio y dónde se usa. Con eso definimos cómo formalizarse.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Inscripción y puesta en marcha')">{{ __('Tramitamos el alta o la actualización del NIT, la actividad económica y las obligaciones asignadas. Le ayudamos a habilitar la facturación que corresponda.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Gestión tributaria continua')">{{ __('Emitimos las facturas según sus instrucciones y el alcance contratado, revisamos la documentación, preparamos y presentamos las declaraciones, controlamos los vencimientos y ordenamos los respaldos.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 border-l-4 border-accent bg-[#EEF7F8] rounded-r-lg px-5 py-4 text-[15px] leading-relaxed text-[#2B5A60]">{{ __('Facturar a un cliente del exterior no significa, por sí solo, exportar servicios a efectos tributarios. Revisamos su caso antes de aplicar un tratamiento fiscal.') }}</p>
        </div>
    </section>

    {{-- Estructuras --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Estructuras')" :title="__('¿Necesita una empresa para empezar?')">
                {{ __('Depende. Comparamos las alternativas según su actividad, los requisitos de inscripción y la forma en que trabaja.') }}
            </x-svc.section-head>
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Profesional independiente')">{{ __('Para actividades profesionales a título personal que cumplan las condiciones de inscripción.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Empresa unipersonal')">{{ __('Para actividades empresariales de una sola persona, cuando esa figura corresponde.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Sociedad de responsabilidad limitada (SRL)')">{{ __('Para proyectos que necesitan una sociedad y una organización propia. La constitución y la contabilidad se cotizan por separado.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section id="entregables" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe')" :title="__('Sabe qué se hizo, qué debe pagar y qué falta.')" />
            <x-svc.grid :cols="2">
                <x-svc.card :n="1" :title="__('Facturas y declaraciones')">{{ __('Las facturas emitidas dentro del servicio y las declaraciones presentadas según sus obligaciones.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Resumen tributario del período')">{{ __('Importes a pagar, vencimientos, constancias y observaciones, con los respaldos digitales que incluya el alcance.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Cada parte sabe qué le toca.')" />
            <x-svc.responsibilities :client-title="__('Usted')"
                :otium="[__('Emite las facturas con su autorización y sus datos.'), __('Prepara y presenta las declaraciones contratadas y controla los vencimientos.'), __('Le informa importes, observaciones y pendientes.')]"
                :client="[__('Envía la información y los respaldos a tiempo.'), __('Administra sus cobros, sus gastos y el pago de sus impuestos.'), __('Nos avisa si cambia su actividad, sus clientes o su residencia.')]" />
        </div>
    </section>

    <x-svc.faq white :items="[
        [__('¿Puedo facturar a clientes del exterior?'), __('Revisamos su actividad y los requisitos de facturación, incluida la factura de exportación de servicios cuando corresponda.')],
        [__('¿Qué impuestos voy a pagar?'), __('Depende de su figura, sus ingresos y el tipo de servicio. Según el caso revisamos IVA, IT, RC-IVA o IUE.')],
        [__('¿Tengo que emitir mis propias facturas?'), __('No necesariamente. Con su autorización podemos emitirlas nosotros, con los datos que nos envíe y dentro del alcance contratado.')],
        [__('¿Puedo contratar el servicio si ya tengo NIT?'), __('Sí. Revisamos su inscripción y sus obligaciones, hacemos los ajustes necesarios y empezamos con la gestión continua.')],
        [__('¿Incluye trámites migratorios o impuestos en otro país?'), __('No. El servicio cubre la gestión tributaria en Bolivia. Los trámites migratorios y la asesoría en otros países se coordinan o se cotizan aparte.')],
        [__('¿Cuánto cuesta?'), __('Los honorarios de inscripción y de gestión continua dependen de su figura, de la complejidad y del volumen de operaciones. Primero conocemos su caso y luego le enviamos una propuesta.')],
    ]" />

    {{-- Contacto directo: WhatsApp o correo --}}
    <section id="contacto" class="py-20 md:py-24 bg-[#FAFAFA] border-y border-[#DCDCDC] scroll-mt-24">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-8 lg:gap-16 items-end">
            <div>
                <p class="{{ $mono }}">{{ __('Empiece por una conversación') }}</p>
                <h2 class="mt-3 max-w-[26ch] text-[clamp(30px,3.4vw,44px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance">{{ __('Su trabajo puede ser global. Sus impuestos, en orden en Bolivia.') }}</h2>
                <p class="mt-4 max-w-[60ch] text-[16px] leading-[1.6] text-[#424242]">{{ __('Cuéntenos a qué se dedica, desde dónde trabaja y dónde están sus clientes. Con eso le proponemos el siguiente paso.') }}</p>
            </div>
            <div class="flex flex-wrap gap-3 lg:justify-end">
                <x-svc.btn :href="$wa" external>{{ __('Escríbanos por WhatsApp') }}</x-svc.btn>
                <x-svc.btn href="#reservar" variant="secondary">{{ __('Ver horarios en línea') }}</x-svc.btn>
                <x-svc.btn :href="$mail" variant="secondary">{{ __('Enviar un correo') }}</x-svc.btn>
            </div>
        </div>
    </section>

    <x-svc.bookings :title="__('Reserve una reunión para conversar sobre su caso.')" :lead="__('Elija el día y la hora que le queden mejor.')" />

    <x-svc.related :routes="['services.gestion-tributaria', 'services.constitucion-empresas', 'services.consultorio']" />

    <x-cta-final />
</x-layout>
