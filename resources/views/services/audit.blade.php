<x-layout
    title="Auditoría y revisión financiera en Bolivia | CAUB | Otium"
    description="Auditoría y revisión financiera con dictamen formal registrado ante el CAUB. Revisión independiente con criterio técnico para empresas en Bolivia."
>
    {{-- Auditoría con la estética del inicio: hero con el flujo de auditoría animado, cuándo se necesita, tipos de trabajo,
         qué recibe, responsabilidades y servicios relacionados. --}}
    <x-svc.hero :name="__('Auditoría y revisión financiera')"
        :lead="__('Revisamos su información financiera con un alcance definido y le entregamos hallazgos claros para gerencia, socios o directorio.')"
        secondary-href="#tipos" :secondary-label="__('Tipos de auditoría')"
        :diffs="[
            [__('Firma registrada ante el CAUB'), __('Habilitada para emitir dictámenes de auditoría.')],
            [__('Alcance definido'), __('Sabe qué se revisa antes de empezar.')],
            [__('Hallazgos trazables'), __('Cada observación, con su evidencia.')],
        ]">
        <x-slot:title>{{ __('Información revisada.') }} <span class="text-primary">{{ __('Riesgos a la vista.') }}</span></x-slot:title>
        <x-svc.anim.auditoria />
    </x-svc.hero>

    {{-- Cuándo se necesita --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué problema resolvemos')" :title="__('Cuando la información existe, pero no da certeza.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Información que no concilia')">{{ __('Reportes, saldos y extractos que no coinciden.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Respaldo disperso')">{{ __('Evidencias repartidas entre sistemas, carpetas y personas.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Controles poco visibles')">{{ __('No está claro qué controles existen ni dónde fallan.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Decisiones sin revisión independiente')">{{ __('Gerencia o socios necesitan una lectura técnica antes de decidir.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Tipos de trabajo --}}
    <section id="tipos" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Tipos de auditoría')" :title="__('El alcance se adapta al objetivo del encargo.')" />
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Estados financieros')">{{ __('Con dictamen formal, si así se acuerda en la propuesta.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Revisión limitada')">{{ __('Menor alcance que una auditoría completa.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Auditorías especiales')">{{ __('Cuentas, operaciones o situaciones concretas.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Fondos')">{{ __('Origen, uso y respaldo de recursos o proyectos.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Inventarios')">{{ __('Registros, saldos, valorización y diferencias.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Revisión tributaria preventiva')">{{ __('Contingencias detectadas antes de una fiscalización.') }}</x-svc.card>
                <x-svc.card :n="7" :title="__('Procesos y control interno')">{{ __('Debilidades y riesgos en sus procesos.') }}</x-svc.card>
                <x-svc.card :n="8" :title="__('Procedimientos acordados')">{{ __('Pruebas específicas definidas con usted.') }}</x-svc.card>
                <x-svc.card :n="9" :title="__('Seguimiento posterior')">{{ __('Revisión de avances sobre los hallazgos.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Resultados que se pueden leer, discutir y usar.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Informe de resultados')">{{ __('Alcance, hallazgos, conclusiones y recomendaciones.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Matriz de hallazgos')">{{ __('Cada punto con su evidencia y seguimiento.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Anexos de soporte')">{{ __('Conciliaciones, cruces y análisis.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Reunión de cierre')">{{ __('Para explicar hallazgos y próximos pasos.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 text-[15px] text-[#424242]">{{ __('La auditoría no reemplaza la contabilidad: correcciones, declaraciones o defensa ante fiscalizaciones se cotizan aparte.') }}</p>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Usted aporta la información; nosotros, la revisión.')" />
            <x-svc.responsibilities
                :otium="[__('Definimos el alcance del encargo.'), __('Preparamos el pedido de documentación.'), __('Ejecutamos las pruebas y revisiones.'), __('Documentamos evidencia y hallazgos.'), __('Le presentamos los resultados.')]"
                :client="[__('Entrega la información y los respaldos.'), __('Da acceso a responsables y sistemas.'), __('Aclara las operaciones que lo requieran.'), __('Decide las acciones posteriores.')]" />
        </div>
    </section>

    <x-svc.related :routes="['services.consultoria', 'services.gestion-tributaria', 'services.revaluo-activos']" />

    <x-cta-final />
</x-layout>
