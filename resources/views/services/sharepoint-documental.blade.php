<x-layout
    title="Gestión documental en SharePoint en Bolivia | Otium"
    description="Implementamos SharePoint como el centro documental de su empresa: bibliotecas, permisos, listas de control y acceso remoto dentro de Microsoft 365. Bolivia."
>
    {{-- Gestión documental en SharePoint con la estética del inicio: hero con el proceso de implementación animado,
         antes/después, ejemplos, qué recibe, responsabilidades y servicios relacionados. --}}
    <x-svc.hero :name="__('Gestión documental en SharePoint')"
        :lead="__('Diseñamos e implementamos la estructura documental de su empresa en SharePoint: respaldos, responsables y vencimientos en un solo lugar.')"
        secondary-href="#ejemplos" :secondary-label="__('Ver ejemplos')"
        :diffs="[
            [__('Dentro de Microsoft 365'), __('Con Teams, OneDrive y Excel.')],
            [__('Permisos por persona'), __('Cada uno ve lo que necesita.')],
            [__('Capacitación incluida'), __('Su equipo aprende a usarlo.')],
        ]">
        <x-slot:title>{{ __('Sus documentos,') }} <span class="text-primary">{{ __('ordenados en SharePoint.') }}</span></x-slot:title>
        <x-svc.anim.sharepoint />
    </x-svc.hero>

    {{-- Antes / después --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué cambia para el cliente')" :title="__('El problema no es que falten archivos: es que están dispersos.')" />
            <x-svc.change :pairs="[
                [__('Documentos en correos, WhatsApp y computadoras personales.'), __('Todo en un solo lugar, con permisos.')],
                [__('No está claro quién debe actualizar cada documento.'), __('Cada documento con su responsable.')],
                [__('Vencimientos que dependen de la memoria.'), __('Listas de control con las fechas a la vista.')],
                [__('Si alguien se va, se pierde la información.'), __('La información se queda en la empresa.')],
            ]" />
        </div>
    </section>

    {{-- Ejemplos --}}
    <section id="ejemplos" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Ejemplos de aplicación')" :title="__('La estructura se adapta a lo que necesita controlar.')" />
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Archivo contable mensual')">{{ __('Documentos por gestión, mes o proceso.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Archivo tributario y vencimientos')">{{ __('Declaraciones, pagos y fechas clave.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('File digital del trabajador')">{{ __('Contratos, planillas, vacaciones y finiquitos.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Contratos y societario')">{{ __('Actas, poderes y documentos corporativos.') }}</x-svc.card>
                <x-svc.card :n="5" :title="__('Respaldos para auditoría')">{{ __('Evidencia lista para cualquier revisión.') }}</x-svc.card>
                <x-svc.card :n="6" :title="__('Reportes y listas maestras')">{{ __('Clientes, personal, activos y tareas.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Qué recibe --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué recibe el cliente')" :title="__('Un sistema listo para usar, no solo una configuración.')" />
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Diagnóstico documental')">{{ __('Cómo está organizada hoy su información.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Estructura implementada')">{{ __('Bibliotecas, listas y vistas listas para usar.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Permisos configurados')">{{ __('Accesos según cada área o persona.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Guía y capacitación')">{{ __('Para que su equipo lo use desde el primer día.') }}</x-svc.card>
            </x-svc.grid>
            <p class="mt-6 text-[15px] text-[#424242]">{{ __('Las alertas automáticas con Power Automate y los tableros en Power BI se cotizan como módulos aparte.') }}</p>
        </div>
    </section>

    {{-- Responsabilidades --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Responsabilidades')" :title="__('Lo diseñamos juntos; su equipo lo usa.')" />
            <x-svc.responsibilities
                :otium="[__('Diagnosticamos su información actual.'), __('Diseñamos e implementamos la estructura.'), __('Configuramos permisos y listas.'), __('Capacitamos a su equipo.')]"
                :client="[__('Nos explica cómo trabaja cada área.'), __('Designa a una persona de contacto.'), __('Valida la estructura propuesta.'), __('Usa y mantiene el sistema en el día a día.')]" />
        </div>
    </section>

    <x-svc.related :routes="['services.outsourcing', 'services.outsourcing-laboral', 'services.consultoria']" />

    <x-cta-final />
</x-layout>
