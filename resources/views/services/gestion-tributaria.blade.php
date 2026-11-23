<x-layout
    title="Gestión tributaria en Bolivia: IVA, IT e IUE | Otium"
    description="Gestión tributaria con revisión, criterio técnico y soporte continuo para empresas en Bolivia. IVA, IT, IUE, RCV y más."
>
    {{-- Gestión tributaria con la estética del inicio: hero con el ciclo tributario animado, antes/después, qué hacemos,
         qué recibe, responsabilidades y servicios relacionados. --}}
    <x-svc.hero :name="__('Gestión tributaria')"
        :lead="__('Revisamos su información tributaria antes de cada vencimiento, presentamos las declaraciones y dejamos documentado lo que queda pendiente.')"
        secondary-href="#entregables" :secondary-label="__('Ver qué recibe')"
        :diffs="[
            [__('Revisión previa'), __('Antes de cada vencimiento.')],
            [__('RCV y bancarización'), __('Controlados mes a mes.')],
            [__('Solo o con Outsourcing'), __('Se contrata por separado o junto a la contabilidad.')],
        ]">
        <x-slot:title>{{ __('Declarar es una parte.') }} <span class="text-primary">{{ __('Gestionar bien es revisar antes.') }}</span></x-slot:title>
        <x-svc.anim.gestion />
    </x-svc.hero>

    {{-- Antes / después --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué cambia para el cliente')" :title="__('Cumplir no debería ser trabajar contra el reloj.')">
                {{ __('No eliminamos todo riesgo tributario, pero sí los errores que se evitan con orden y revisión previa.') }}
            </x-svc.section-head>
            <x-svc.change :pairs="[
                [__('La información llega con poco tiempo para revisar.'), __('Revisión previa antes de declarar.')],
                [__('Documentos repartidos entre archivos y personas.'), __('Respaldos ordenados y fáciles de encontrar.')],
                [__('Los mismos errores vuelven a aparecer.'), __('Pendientes con seguimiento mes a mes.')],
                [__('Se declaró, pero nadie sabe qué quedó pendiente.'), __('Su gerencia ve lo hecho y lo que falta.')],
            ]" />
        </div>
    </section>

    {{-- Qué hacemos --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué hacemos por su empresa')" :title="__('Revisar, declarar y dejar todo documentado.')">
                {{ __('Formularios 200 (IVA), 210 (IVA exportadores), 400 (IT), 500 (IUE) y otras obligaciones según su rubro.') }}
            </x-svc.section-head>
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Revisamos')">{{ __('Su información tributaria, antes de cada vencimiento.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Controlamos')">{{ __('RCV, bancarización y respaldos de lo que se declara.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Observamos')">{{ __('Lo que no cuadra o necesita su decisión.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Preparamos')">{{ __('Las declaraciones del período, según el alcance.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Respondemos')">{{ __('Sus consultas tributarias del día a día.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Reportamos')">{{ __('Observaciones y resultados en la fecha acordada.') }}</x-svc.card>
                <x-svc.card :n="7" :title="__('Documentamos')">{{ __('Todo el trabajo, respaldado en la nube.') }}</x-svc.card>
                <x-svc.card :n="8" :title="__('Damos seguimiento')">{{ __('Vencimientos y temas abiertos, siempre a la vista.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section id="entregables" class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC] scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Sabe qué se declaró y qué sigue pendiente.')">
                {{ __('La combinación exacta depende del alcance acordado.') }}
            </x-svc.section-head>
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Declaraciones')">{{ __('Preparadas o revisadas según el alcance.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Observaciones')">{{ __('Hallazgos sobre RCV, bancarización y respaldos.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Reportes')">{{ __('Mensuales, trimestrales o anuales, según lo acordado.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Respaldo digital')">{{ __('El trabajo documentado en la nube.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 text-[15px] text-[#424242]">{{ __('Las fiscalizaciones y las consultorías tributarias extensas se cotizan aparte.') }}</p>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Un buen cumplimiento se hace entre los dos.')">
                {{ __('Funciona mejor cuando nos envía la información a tiempo y responde las dudas.') }}
            </x-svc.section-head>
            <x-svc.responsibilities
                :otium="[__('Revisamos la información tributaria.'), __('Señalamos lo que requiere atención.'), __('Preparamos o revisamos las declaraciones.'), __('Documentamos y reportamos el trabajo.'), __('Respondemos sus consultas puntuales.')]"
                :client="[__('Envía la información del período.'), __('Responde las dudas sobre su operación.'), __('Hace las correcciones internas que correspondan.'), __('Coordina con su administración o gerencia.')]" />
        </div>
    </section>

    <x-svc.related :routes="['services.outsourcing', 'services.quickbooks', 'services.consultorio']" />

    <x-cta-final />
</x-layout>
