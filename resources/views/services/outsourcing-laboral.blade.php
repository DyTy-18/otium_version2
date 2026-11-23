<x-layout
    title="Administración laboral y planillas en Bolivia | Otium"
    description="Planillas, declaraciones ante Ministerio de Trabajo, Caja de Salud y Gestora, contratos, finiquitos y respaldo digital en SharePoint para empresas en Bolivia."
>
    {{-- Administración laboral con la estética del inicio: hero con el ciclo laboral animado, antes/después, qué hacemos,
         modalidades, responsabilidades y servicios relacionados. --}}
    <x-svc.hero :name="__('Administración laboral')"
        :lead="__('Preparamos o revisamos su planilla, presentamos las obligaciones laborales y le mostramos cada mes qué se hizo y qué falta.')"
        secondary-href="#modalidades" :secondary-label="__('Ver modalidades')"
        :diffs="[
            [__('Planilla calculada o revisada'), __('Usted elige la modalidad.')],
            [__('Obligaciones presentadas'), __('Ministerio de Trabajo, Gestora y Caja de Salud.')],
            [__('Reporte mensual'), __('Lo hecho, lo pendiente y lo que sigue.')],
        ]">
        <x-slot:title>{{ __('Sus planillas y obligaciones laborales,') }} <span class="text-primary">{{ __('al día cada mes.') }}</span></x-slot:title>
        <x-svc.anim.laboral />
    </x-svc.hero>

    {{-- Antes / después --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué cambia para el cliente')" :title="__('Administrar personal no debería ser perseguir planillas y vencimientos.')">
                {{ __('Convertimos tareas sueltas en un proceso mensual con responsables y seguimiento.') }}
            </x-svc.section-head>
            <x-svc.change :pairs="[
                [__('Archivos y constancias repartidos en distintos lugares.'), __('Respaldos ordenados y fáciles de encontrar.')],
                [__('El control depende de la agenda o de la memoria.'), __('Un calendario con cada vencimiento.')],
                [__('Todo depende de una sola persona.'), __('Un proceso que cualquiera puede seguir.')],
                [__('La gerencia tiene que preguntar qué falta.'), __('Un reporte mensual con lo hecho y lo pendiente.')],
            ]" />
        </div>
    </section>

    {{-- Qué hacemos --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué hacemos por su empresa')" :title="__('Administramos el ciclo laboral de cada mes.')">
                {{ __('El alcance exacto depende de su operación.') }}
            </x-svc.section-head>
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Recibimos novedades')">{{ __('Altas, bajas, ausencias, vacaciones y cambios de sueldo.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Calculamos o revisamos')">{{ __('Preparamos la planilla o revisamos la suya.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Presentamos')">{{ __('Ministerio de Trabajo, Gestora, Caja de Salud y RC-IVA.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Documentamos')">{{ __('Constancias y respaldos de cada trámite.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Damos seguimiento')">{{ __('Documentos faltantes y próximos vencimientos.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Reportamos')">{{ __('Un reporte mensual para su gerencia.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Modalidades --}}
    <section id="modalidades" class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC] scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Modalidades')" :title="__('Calculamos su planilla o revisamos la que ya hace.')" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
                @foreach ([
                    [__('Otium prepara la planilla'), __('Con las novedades que usted nos envía.'), [__('Cálculo de la planilla.'), __('Presentación de las obligaciones.'), __('Respaldos y reporte mensual.')]],
                    [__('Otium revisa su planilla'), __('Su equipo la prepara; nosotros la controlamos.'), [__('Revisión de la planilla.'), __('Presentación de las obligaciones.'), __('Pendientes y próximas acciones.')]],
                ] as [$t, $d, $items])
                    <div class="bg-white px-7 lg:px-9 py-8">
                        <h3 class="text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $t }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-[#424242]">{{ $d }}</p>
                        <ul class="mt-6 grid gap-2.5">
                            @foreach ($items as $item)
                                <li class="flex gap-2.5 text-[15px] text-[#151515]"><svg class="w-4 h-4 mt-1 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Usted decide; nosotros administramos el proceso.')" />
            <x-svc.responsibilities
                :otium="[__('Preparamos o revisamos planillas y trámites.'), __('Presentamos las obligaciones a tiempo.'), __('Guardamos constancias y respaldos.'), __('Le enviamos el reporte mensual.')]"
                :client="[__('Envía las novedades del personal.'), __('Aprueba la planilla y los pagos.'), __('Nos da accesos, firmas y fondos cuando hace falta.'), __('Coordina con su equipo interno.')]" />
            <p class="mt-6 text-[15px] text-[#424242]">{{ __('Contratos, finiquitos, fiscalizaciones y regularizaciones se cotizan aparte.') }}</p>
        </div>
    </section>

    <x-svc.related :routes="['services.outsourcing', 'services.gestion-tributaria', 'services.consultorio']" />

    <x-cta-final />
</x-layout>
