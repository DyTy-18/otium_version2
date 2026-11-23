<x-layout
    title="Consultoría empresarial y financiera en Bolivia | Otium"
    description="Diagnóstico financiero, modelos de decisión y acompañamiento gerencial para empresas en Bolivia. Análisis sobre números reales, no recomendaciones genéricas."
>
    {{-- Consultoría empresarial con la estética del inicio: hero con el método animado, cuándo se necesita, frentes de
         trabajo, qué recibe, responsabilidades y servicios relacionados. --}}
    <x-svc.hero :name="__('Consultoría empresarial')"
        :lead="__('Analizamos sus costos, márgenes, caja y procesos para que la gerencia decida con información clara.')"
        secondary-href="#frentes" :secondary-label="__('Ver qué analizamos')"
        :diffs="[
            [__('Datos reales'), __('Sobre su información, no sobre supuestos.')],
            [__('Modelos y escenarios'), __('Caja, inversiones y rentabilidad.')],
            [__('Plan de acción'), __('Próximos pasos priorizados.')],
        ]">
        <x-slot:title>{{ __('Entienda sus números.') }} <span class="text-primary">{{ __('Decida mejor.') }}</span></x-slot:title>
        <x-svc.anim.consultoria />
    </x-svc.hero>

    {{-- Cuándo se necesita --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué problema resolvemos')" :title="__('Cuando la empresa crece, la información también debe ordenarse.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Poca lectura gerencial')">{{ __('Hay datos, pero cuesta usarlos para decidir.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Números sin contexto')">{{ __('Dudas sobre costos, márgenes, caja o rentabilidad.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Procesos poco claros')">{{ __('La operación depende de personas y controles manuales.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Decisiones con información incompleta')">{{ __('Invertir o ajustar precios sin comparar escenarios.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Frentes de trabajo --}}
    <section id="frentes" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué hacemos por su empresa')" :title="__('Seis frentes para entender y mejorar su gestión.')">
                {{ __('No todos los proyectos necesitan todos los frentes.') }}
            </x-svc.section-head>
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Diagnóstico y plan de mejora')">{{ __('Problemas, riesgos y prioridades de su empresa.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Costos y márgenes')">{{ __('Qué deja cada producto, cliente o línea de negocio.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Flujo de caja y modelos')">{{ __('Escenarios para anticipar necesidades de caja.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('CAPEX y OPEX')">{{ __('El impacto de cada inversión en caja y presupuesto.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Procesos y control interno')">{{ __('Responsables, controles y puntos críticos.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Reportes gerenciales')">{{ __('Indicadores para seguir el desempeño.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Algo que se pueda usar, no solo un informe.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Informe de diagnóstico')">{{ __('Hallazgos, riesgos y prioridades.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Modelo financiero')">{{ __('Escenarios de caja y capacidad de pago.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Matriz CAPEX/OPEX')">{{ __('Inversiones y alternativas comparadas.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Plan de acción')">{{ __('Próximos pasos ordenados por prioridad.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Nosotros analizamos; usted decide.')" />
            <x-svc.responsibilities
                :otium="[__('Definimos el problema y el alcance.'), __('Analizamos la información.'), __('Preparamos modelos y recomendaciones.'), __('Le presentamos los hallazgos.')]"
                :client="[__('Facilita la información necesaria.'), __('Designa a una persona de contacto.'), __('Valida los supuestos de su operación.'), __('Toma las decisiones finales.')]" />
        </div>
    </section>

    <x-svc.related :routes="['services.audit', 'services.outsourcing', 'services.consultorio']" />

    <x-cta-final />
</x-layout>
