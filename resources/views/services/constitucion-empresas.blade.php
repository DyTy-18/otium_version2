<x-layout
    title="{{ __('Constitución de empresas en Bolivia | Otium') }}"
    description="{{ __('Constitución de empresas en Bolivia: SEPREC, NIT, facturación electrónica y documentación ordenada desde el primer día, con acompañamiento contable.') }}"
>
    {{-- Constitución de empresas con la estética del inicio: hero con la ruta de constitución animada, antes/después,
         qué hacemos, qué recibe, responsabilidades y servicios relacionados. --}}
    <x-svc.hero :name="__('Constitución de empresas en Bolivia')"
        :lead="__('Coordinamos la parte legal con un estudio jurídico asociado y gestionamos SEPREC, NIT, facturación y la organización de sus documentos.')"
        secondary-href="#entregables" :secondary-label="__('Ver qué recibe')"
        :diffs="[
            [__('Un solo proceso'), __('Legal, registro, NIT y facturación.')],
            [__('Plazo referencial'), __('Alrededor de 20 días, según el caso.')],
            [__('Documentos ordenados'), __('Todo en un repositorio desde el inicio.')],
        ]">
        <x-slot:title>{{ __('Su empresa constituida') }} <span class="text-primary">{{ __('y lista para operar.') }}</span></x-slot:title>
        <x-svc.anim.constitucion />
    </x-svc.hero>

    {{-- Antes / después --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué cambia para el cliente')" :title="__('El desorden de origen se arrastra después.')" />
            <x-svc.change :pairs="[
                [__('Legal, registro y NIT avanzan por separado.'), __('Un solo proceso coordinado.')],
                [__('Se abre el NIT sin saber qué obligaciones nacen.'), __('Obligaciones iniciales explicadas.')],
                [__('Minutas, poderes y registros repartidos en correos.'), __('Documentos centralizados desde el primer día.')],
                [__('Permisos que aparecen cuando ya urge operar.'), __('Próximos pasos identificados a tiempo.')],
            ]" />
        </div>
    </section>

    {{-- Qué hacemos --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué hacemos por su empresa')" :title="__('Un solo proceso para ordenar el inicio de la empresa.')">
                {{ __('S.R.L., S.A., unipersonal, sucursal de sociedad extranjera y otras estructuras.') }}
            </x-svc.section-head>
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Relevamos el caso')">{{ __('Actividad, socios, estructura y documentos.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Coordinamos lo societario')">{{ __('Minuta, escritura y poderes, con un estudio jurídico asociado.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Gestionamos SEPREC')">{{ __('La inscripción en el registro de comercio.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Abrimos el NIT')">{{ __('Alta en Impuestos Nacionales y configuración inicial.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Preparamos facturación')">{{ __('Según la modalidad que le asignen.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Organizamos documentos')">{{ __('Todo en un repositorio digital básico.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section id="entregables" class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC] scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Una empresa lista para empezar a operar.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Documentación societaria')">{{ __('Preparada con el estudio jurídico asociado.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('SEPREC y NIT')">{{ __('Registro comercial y alta tributaria.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Facturación lista')">{{ __('Configuración inicial para empezar a facturar.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Próximos pasos')">{{ __('Obligaciones y permisos que podrían aplicar.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 text-[15px] text-[#424242]">{{ __('Empresas extranjeras, permisos, banca, Aduana y RUEX se evalúan y cotizan según el caso.') }}</p>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Nosotros coordinamos; usted decide y firma.')" />
            <x-svc.responsibilities
                :otium="[__('Coordinamos con el estudio jurídico.'), __('Gestionamos SEPREC, NIT y facturación.'), __('Organizamos sus documentos.'), __('Le explicamos las obligaciones iniciales.')]"
                :client="[__('Define la actividad, los socios y la estructura.'), __('Entrega documentos y datos.'), __('Firma cuando hace falta.'), __('Responde a tiempo para no frenar el trámite.')]" />
        </div>
    </section>

    <x-svc.related :routes="['services.outsourcing', 'services.gestion-tributaria', 'services.outsourcing-laboral']" />

    <x-cta-final />
</x-layout>
