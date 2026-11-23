<x-layout
    title="Revalúo técnico de activos fijos en Bolivia | Otium"
    description="Inventario físico, etiquetado QR, análisis contable y base patrimonial digital para empresas en Bolivia. Control de activos fijos con respaldo técnico."
>
    {{-- Revalúo y gestión de activos fijos con la estética del inicio: hero con el proyecto animado, antes/después,
         qué hacemos, qué recibe, responsabilidades y servicios relacionados. --}}
    <x-svc.hero :name="__('Revalúo y gestión de activos fijos')"
        :lead="__('Inventariamos sus activos fijos, los etiquetamos con QR, los cruzamos con la contabilidad y, si hace falta, los revaluamos.')"
        secondary-href="#entregables" :secondary-label="__('Ver qué recibe')"
        :diffs="[
            [__('Etiquetado QR'), __('Cada bien vinculado a su registro.')],
            [__('Cruce con la contabilidad'), __('Diferencias y faltantes a la vista.')],
            [__('Revalúo técnico'), __('Con peritos cuando el activo lo exige.')],
        ]">
        <x-slot:title>{{ __('Sepa qué activos tiene') }} <span class="text-primary">{{ __('y dónde están.') }}</span></x-slot:title>
        <x-svc.anim.revaluo />
    </x-svc.hero>

    {{-- Antes / después --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué cambia para el cliente')" :title="__('El activo existe; el problema es que la información no coincide.')" />
            <x-svc.change :pairs="[
                [__('No se sabe qué bienes siguen en uso ni dónde están.'), __('Cada activo ubicado y con responsable.')],
                [__('Activos sin registrar o registros sin activo.'), __('Inventario físico cruzado con la contabilidad.')],
                [__('Facturas y fotos en carpetas distintas.'), __('El respaldo de cada bien en una sola base.')],
                [__('Altas, bajas y traslados sin seguimiento.'), __('Una base que se puede seguir actualizando.')],
            ]" />
        </div>
    </section>

    {{-- Qué hacemos --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué hacemos por su empresa')" :title="__('Del inventario físico a una base de activos confiable.')">
                {{ __('El alcance se define según la situación de su empresa.') }}
            </x-svc.section-head>
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Inventario físico')">{{ __('Ubicación, responsable, estado y fotos de cada bien.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Etiquetado QR')">{{ __('Códigos que vinculan el bien con su registro.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Revisión documental')">{{ __('Facturas y antecedentes de cada activo.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Análisis contable')">{{ __('Diferencias entre lo físico y lo registrado.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Revalúo técnico')">{{ __('Con peritos externos cuando el activo lo requiere.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Base maestra')">{{ __('Toda la información consolidada y, si se acuerda, la propuesta de ajuste contable.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section id="entregables" class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC] scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Una base para seguir controlando sus activos.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Inventario y base maestra')">{{ __('La relación de todos sus activos.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Etiquetas QR')">{{ __('Identificación física de cada bien.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Registro fotográfico')">{{ __('Evidencia de cada activo.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Informe de hallazgos')">{{ __('Diferencias y lo que requiere decisión.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 text-[15px] text-[#424242]">{{ __('Según el alcance, también: revalúo técnico, propuesta de ajuste contable y base en SharePoint. Sugerimos una revisión anual.') }}</p>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Nosotros levantamos y analizamos; usted valida.')" />
            <x-svc.responsibilities
                :otium="[__('Hacemos el inventario en campo.'), __('Etiquetamos los activos.'), __('Cruzamos con la contabilidad.'), __('Coordinamos el revalúo cuando aplica.'), __('Entregamos la base y el informe.')]"
                :client="[__('Nos da acceso a las ubicaciones.'), __('Entrega registros y documentación.'), __('Designa a una persona de contacto.'), __('Valida los hallazgos y decide los ajustes.')]" />
        </div>
    </section>

    <x-svc.related :routes="['services.audit', 'services.outsourcing', 'services.sharepoint-documental']" />

    <x-cta-final />
</x-layout>
