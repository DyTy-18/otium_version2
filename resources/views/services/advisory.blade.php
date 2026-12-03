<x-layout
    title="{{ __('Advisory: inteligencia comercial en Bolivia | Otium') }}"
    description="{{ __('Otium Advisory ayuda a empresas internacionales a investigar oportunidades, evaluar proveedores y socios, y coordinar relaciones comerciales en Bolivia.') }}"
>
    {{-- Otium Advisory con la estética del inicio. El H1 y el formulario (arma el resumen y lo abre por correo o WhatsApp,
         sin backend) vienen de la página entregada por Otium (reporte, punto 2.2). Secciones: hero animado, el problema,
         servicios, fases, consulta con preguntas frecuentes y servicios relacionados. --}}
    @php
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $types = [
            'market'   => __('Inteligencia de mercado'),
            'sourcing' => __('Evaluación de proveedores'),
            'partners' => __('Socios comerciales / acceso al mercado'),
            'support'  => __('Acompañamiento comercial local'),
            'other'    => __('Otra / aún no estoy seguro'),
        ];
        $field = 'mt-1.5 w-full rounded-[4px] border border-[#DCDCDC] bg-white px-3.5 py-2.5 text-[15px] text-[#151515] focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20';
    @endphp

    <x-svc.hero :name="__('Otium Advisory')"
        :lead="__('Investigamos el mercado, evaluamos proveedores y posibles socios, y le damos una recomendación independiente antes de que invierta en Bolivia.')"
        primary-href="#consulta" :primary-label="__('Describa su consulta')"
        secondary-href="#fases" :secondary-label="__('Ver cómo trabajamos')"
        :diffs="[
            [__('Sin empresa en Bolivia'), __('Puede evaluar antes de instalarse.')],
            [__('Recomendación independiente'), __('No vendemos una transacción.')],
            [__('Usted decide'), __('Conserva el control comercial.')],
        ]">
        <x-slot:title>{{ __('Explore oportunidades en Bolivia.') }} <span class="text-primary">{{ __('Decida con conocimiento local.') }}</span></x-slot:title>
        <x-svc.anim.advisory />
    </x-svc.hero>

    {{-- El problema --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC]">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué problema resolvemos')" :title="__('Explorar un mercado a distancia plantea preguntas concretas.')" />
            <x-svc.grid :cols="3">
                <x-svc.card :n="1" :title="__('Visibilidad local limitada')">{{ __('A distancia cuesta identificar a los actores relevantes.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Alternativas no verificadas')">{{ __('Un proveedor o socio puede parecer adecuado sin serlo.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Decisiones con vacíos')">{{ __('Negociar o invertir sin conocer las restricciones locales.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Servicios --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Qué hacemos por su empresa')" :title="__('Inteligencia comercial y acompañamiento local orientados a una decisión.')">
                {{ __('Contrate solo lo que su decisión necesita.') }}
            </x-svc.section-head>
            <x-svc.grid>
                <x-svc.card :n="1" :title="__('Inteligencia de mercado y evaluación de oportunidades')">{{ __('Sectores, actores, barreras y condiciones comerciales.') }}</x-svc.card>
                <x-svc.card :n="2" :title="__('Búsqueda estratégica y evaluación de proveedores')">{{ __('Alternativas de abastecimiento y sus capacidades reales.') }}</x-svc.card>
                <x-svc.card :n="3" :title="__('Búsqueda de socios comerciales y acceso al mercado')">{{ __('Distribuidores, compradores o representantes.') }}</x-svc.card>
                <x-svc.card :n="4" :title="__('Acompañamiento para el desarrollo comercial local')">{{ __('Reuniones, visitas y seguimiento, como fase opcional.') }}</x-svc.card>
            </x-svc.grid>
        </div>
    </section>

    {{-- Fases --}}
    <section id="fases" class="py-24 md:py-32 bg-[#FAFAFA] border-y border-[#DCDCDC] scroll-mt-24">
        <div class="container-2026">
            <x-svc.section-head :eyebrow="__('Cómo trabajamos')" :title="__('Primero, una evaluación clara. Luego, acompañamiento solo si decide avanzar.')" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
                @foreach ([
                    [__('Fase I · servicio principal'), __('Investigación y evaluación comercial'), [__('Definimos la pregunta'), __('Investigamos el mercado'), __('Contactamos y evaluamos'), __('Informamos y recomendamos')], false],
                    [__('Fase II · opcional'), __('Acompañamiento para el desarrollo comercial local'), [__('Coordinamos'), __('Facilitamos'), __('Damos seguimiento')], true],
                ] as [$tag, $t, $steps, $optional])
                    <div class="bg-white px-7 lg:px-9 py-8">
                        <span class="inline-block px-2 py-1 rounded {{ $optional ? 'bg-[#EEF7F8] text-[#2B6971]' : 'bg-brand-light text-[#8C4F43]' }} font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium">{{ $tag }}</span>
                        <h3 class="mt-5 text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $t }}</h3>
                        <ol class="mt-6 border-t border-[#EEEEEE]">
                            @foreach ($steps as $i => $s)
                                <li class="grid grid-cols-[32px_1fr] gap-3 py-3 border-b border-[#EEEEEE] text-[15px] text-[#151515]">
                                    <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-primary tabular-nums pt-0.5">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $s }}
                                </li>
                            @endforeach
                        </ol>
                        @if ($optional)
                            <p class="mt-5 text-[14px] text-[#4f5455]">{{ __('No es automática: se acuerda aparte.') }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
            <p class="mt-6 rounded-lg border border-[#CFE3E6] bg-[#EEF7F8] px-6 py-5 text-[15px] leading-relaxed text-[#424242]">
                <strong class="font-semibold text-[#151515]">{{ __('Informe Ejecutivo de Evaluación:') }}</strong> {{ __('hallazgos, riesgos y una recomendación clara: avanzar, avanzar con condiciones o no avanzar.') }}
            </p>
        </div>
    </section>

    {{-- Consulta: el formulario arma el resumen y lo abre por correo o WhatsApp --}}
    <section id="consulta" class="py-24 md:py-32 bg-white scroll-mt-24">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-10 lg:gap-16 items-start">
            <div>
                <p class="{{ $mono }}">{{ __('Cómo empezamos') }}</p>
                <h2 class="mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance">{{ __('Cuéntenos qué necesita averiguar sobre Bolivia.') }}</h2>
                <p class="mt-5 text-[17px] leading-[1.6] text-[#424242]">{{ __('Con su pregunta definimos qué investigar y le proponemos alcance, entregables y plazos.') }}</p>
                <div class="mt-8 border-t border-[#DCDCDC]">
                    @php $faqs = [
                        [__('¿Necesitamos tener una empresa constituida en Bolivia?'), __('No. Puede contratar una evaluación antes de establecer una operación local.')],
                        [__('¿Otium puede negociar o firmar contratos en nuestro nombre?'), __('No. Coordinamos y facilitamos, pero no podemos obligar a su empresa.')],
                        [__('¿Cómo se determinan los honorarios?'), __('Cada proyecto se cotiza según su alcance, profundidad y plazos.')],
                    ]; @endphp
                    <x-faq-schema :items="$faqs" />
                    @foreach ($faqs as [$q, $a])
                        <details class="group border-b border-[#DCDCDC]">
                            <summary class="flex items-center justify-between gap-6 py-4 text-[16px] font-medium text-[#151515] cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                                {{ $q }}
                                <span class="shrink-0 w-7 h-7 grid place-items-center rounded-full border border-[#DCDCDC] text-primary transition-[rotate] duration-200 ease-out group-open:rotate-45" aria-hidden="true">
                                    <svg class="w-3 h-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M8 3v10M3 8h10"/></svg>
                                </span>
                            </summary>
                            <p class="pb-5 pr-12 text-[15px] leading-relaxed text-[#424242]">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </div>

            <div class="rounded-lg border border-[#DCDCDC] bg-[#FAFAFA] px-6 lg:px-8 py-8"
                 x-data="{
                    company: '', type: 'market', goal: '', brief: '', status: '',
                    types: @js($types),
                    build() {
                        if (! this.goal.trim()) { this.$refs.goal.focus(); return; }
                        const company = this.company.trim() || '—';
                        this.brief = `{{ __('Resumen de proyecto · Otium Advisory') }}\n{{ __('Empresa') }}: ${company}\n{{ __('Área de interés') }}: ${this.types[this.type]}\n{{ __('Consulta / objetivo') }}: ${this.goal.trim()}`;
                        this.status = '';
                    },
                    get mail() { return 'mailto:info@otium.com.bo?subject=' + encodeURIComponent('Consulta Otium Advisory' + (this.company.trim() ? ' · ' + this.company.trim() : '')) + '&body=' + encodeURIComponent(this.brief); },
                    get wa() { return 'https://wa.me/59170654104?text=' + encodeURIComponent(this.brief); },
                    async copy() {
                        try { await navigator.clipboard.writeText(this.brief); this.status = @js(__('Resumen copiado. Puede compartirlo por el canal que prefiera.')); }
                        catch (e) { this.status = @js(__('No se pudo copiar. Seleccione y copie el texto del resumen.')); }
                    },
                 }">
                <h3 class="text-[22px] font-medium tracking-[-0.01em] text-[#151515]">{{ __('Describa su consulta') }}</h3>
                <p class="mt-2 text-[15px] leading-relaxed text-[#424242]">{{ __('Complete estos datos y envíenos el resumen por correo o WhatsApp.') }}</p>
                <form class="mt-6 grid gap-4" @submit.prevent="build()">
                    <label class="block text-[14px] font-medium text-[#151515]">{{ __('Empresa (opcional)') }}
                        <input x-model="company" autocomplete="organization" maxlength="120" class="{{ $field }}">
                    </label>
                    <label class="block text-[14px] font-medium text-[#151515]">{{ __('Área de interés') }}
                        <select x-model="type" class="{{ $field }}">
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-[14px] font-medium text-[#151515]">{{ __('¿Qué necesita evaluar?') }}
                        <textarea x-model="goal" x-ref="goal" required maxlength="1200" rows="4" placeholder="{{ __('Describa su pregunta de negocio, producto, sector u oportunidad...') }}" class="{{ $field }}"></textarea>
                    </label>
                    <div><button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold bg-[#151515] text-white hover:bg-primary transition-colors duration-200">{{ __('Preparar mi consulta') }}</button></div>
                </form>

                <div x-show="brief" x-cloak class="mt-6 pt-6 border-t border-[#DCDCDC]" aria-live="polite">
                    <p class="{{ $mono }}">{{ __('Resumen de su proyecto') }}</p>
                    <pre class="mt-3 whitespace-pre-wrap rounded-[4px] border border-[#DCDCDC] bg-white p-4 font-sans text-[14px] leading-relaxed text-[#151515]" x-text="brief"></pre>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="#" :href="mail" class="inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold bg-primary text-white hover:bg-[#962219] transition-colors duration-200">{{ __('Enviar por correo') }}</a>
                        <a href="#" :href="wa" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6] transition-colors duration-200">{{ __('Enviar por WhatsApp') }}</a>
                        <button type="button" @click="copy()" class="text-[14px] font-semibold text-[#151515] underline underline-offset-4">{{ __('Copiar resumen') }}</button>
                    </div>
                    <p class="mt-3 text-[13px] text-[#4f5455]" x-text="status"></p>
                </div>
            </div>
        </div>
    </section>

    <x-svc.related :routes="['services.constitucion-empresas', 'services.consultoria', 'services.gestion-tributaria']" />

    <x-cta-final />
</x-layout>
