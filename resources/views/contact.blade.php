<x-layout
    title="Agende una reunión sin costo | Otium"
    description="Una primera conversación sin costo para conocer su empresa y proponerle el servicio adecuado. La Paz y Santa Cruz, Bolivia."
>
    {{-- Reunión sin costo (antes "diagnóstico gratuito"). Encabezado con la estética del inicio, como en
         paginas_muestra/Agendar_reunion.html: a la derecha, para quién es esta página y el desvío al Consultorio. --}}
    @php
        $wa = env('WHATSAPP_NUMBER', '59170654104');
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-[#8C4F43]";
        $btn = 'inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200';
    @endphp
    <section class="relative pt-32 md:pt-40 pb-16 md:pb-20 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="relative container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,.9fr)] gap-10 lg:gap-14 items-center">
            <div>
                <nav aria-label="{{ __('Ruta') }}" class="{{ $mono }} text-[12px] text-[#6b6767]">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
                    <span aria-hidden="true" class="mx-1.5">/</span>
                    <span aria-current="page" class="text-[#151515]">{{ __('Agendar reunión') }}</span>
                </nav>
                <h1 class="mt-6 text-[clamp(40px,5.2vw,64px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515] text-balance">{{ __('Agende una reunión sin costo') }}</h1>
                <p class="mt-6 max-w-[56ch] text-[18px] leading-[1.6] text-[#424242]">{{ __('Una primera conversación sin costo para conocer su empresa y proponerle el servicio mensual adecuado: contabilidad, impuestos, planillas o auditoría.') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#formulario" class="{{ $btn }} bg-primary text-white hover:bg-[#962219]">{{ __('Completar el formulario') }}</a>
                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">{{ __('Escribir por WhatsApp') }}</a>
                </div>
            </div>
            <div class="rounded-lg border border-[#DCDCDC] bg-white overflow-hidden">
                <div class="p-6 bg-[#EEF7F8]">
                    <p class="{{ $mono }}">{{ __('Esta página es para usted si…') }}</p>
                    <p class="mt-2 text-[18px] font-semibold text-[#151515]">{{ __('Busca que lleven su contabilidad o sus impuestos') }}</p>
                    <p class="mt-1 text-[15px] text-[#424242]">{{ __('Sin costo · 30 minutos · presencial o por Teams') }}</p>
                </div>
                <div class="p-6 border-t border-[#DCDCDC]">
                    <p class="{{ $mono }}">{{ __('¿Tiene una duda puntual?') }}</p>
                    <p class="mt-2 text-[15px] leading-[1.6] text-[#424242]">{{ __('Si necesita resolver un tema concreto, con un informe escrito, le conviene el') }} <b class="text-[#151515]">{{ __('Consultorio Otium') }}</b>.</p>
                    <a href="{{ route('services.consultorio') }}" class="mt-3 inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#151515] underline decoration-[#DCDCDC] underline-offset-4 hover:decoration-primary transition-[text-decoration-color] duration-200">{{ __('Ir al Consultorio') }} <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section: Form & Info -->
    <section id="formulario" class="py-20 bg-gray-50 scroll-mt-24">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-16">

                <!-- Contact Form -->
                <div class="w-full lg:w-3/5" data-aos="fade-right">
                    <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12">
                        <h2 class="text-3xl font-bold text-gray-900 mb-8">{{ __('Envíenos un mensaje') }}</h2>

                        @if(session('success'))
                            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6 flex items-start gap-3">
                                <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm font-medium">{{ session('success') }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                            @csrf
                            {{-- Campo trampa contra spam: oculto para las personas, lo llenan los bots. --}}
                            <div class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
                                <label for="website">No llenar este campo</label>
                                <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            {{-- Row 1: Nombre + Empresa --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-gray-700 font-medium mb-2">{{ __('Nombre completo') }}</label>
                                    <input id="name" type="text" name="name" autocomplete="name" value="{{ old('name') }}"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition', 'border-red-400 bg-red-50' => $errors->has('name'), 'border-gray-300' => !$errors->has('name')])
                                        placeholder="Juan Pérez">
                                    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="empresa" class="block text-gray-700 font-medium mb-2">{{ __('Empresa') }}</label>
                                    <input id="empresa" type="text" name="empresa" autocomplete="organization" value="{{ old('empresa') }}"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition', 'border-red-400 bg-red-50' => $errors->has('empresa'), 'border-gray-300' => !$errors->has('empresa')])
                                        placeholder="Mi Empresa S.R.L.">
                                    @error('empresa')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            {{-- Row 2: Cargo + Ciudad --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="cargo" class="block text-gray-700 font-medium mb-2">{{ __('Cargo') }}</label>
                                    <input id="cargo" type="text" name="cargo" autocomplete="organization-title" value="{{ old('cargo') }}"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition', 'border-red-400 bg-red-50' => $errors->has('cargo'), 'border-gray-300' => !$errors->has('cargo')])
                                        placeholder="Gerente General">
                                    @error('cargo')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="ciudad" class="block text-gray-700 font-medium mb-2">{{ __('Ciudad') }}</label>
                                    <input id="ciudad" type="text" name="ciudad" autocomplete="address-level2" value="{{ old('ciudad') }}"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition', 'border-red-400 bg-red-50' => $errors->has('ciudad'), 'border-gray-300' => !$errors->has('ciudad')])
                                        placeholder="La Paz">
                                    @error('ciudad')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            {{-- Row 3: WhatsApp + Email --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="whatsapp" class="block text-gray-700 font-medium mb-2">WhatsApp</label>
                                    <input id="whatsapp" type="tel" name="whatsapp" autocomplete="tel" value="{{ old('whatsapp') }}"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition', 'border-red-400 bg-red-50' => $errors->has('whatsapp'), 'border-gray-300' => !$errors->has('whatsapp')])
                                        placeholder="+591 7XXXXXXX">
                                    @error('whatsapp')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 font-medium mb-2">{{ __('Correo electrónico') }}</label>
                                    <input id="email" type="email" name="email" autocomplete="email" spellcheck="false" value="{{ old('email') }}"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition', 'border-red-400 bg-red-50' => $errors->has('email'), 'border-gray-300' => !$errors->has('email')])
                                        placeholder="juan@empresa.com">
                                    @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            {{-- Row 4: Empleados + Preocupación --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="empleados" class="block text-gray-700 font-medium mb-2">{{ __('Nº de empleados') }}</label>
                                    <select id="empleados" name="empleados"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition bg-white', 'border-red-400 bg-red-50' => $errors->has('empleados'), 'border-gray-300' => !$errors->has('empleados')])>
                                        <option value="" disabled {{ old('empleados') ? '' : 'selected' }}>{{ __('Seleccionar…') }}</option>
                                        <option value="1-10"   {{ old('empleados') === '1-10'   ? 'selected' : '' }}>1 – 10</option>
                                        <option value="11-30"  {{ old('empleados') === '11-30'  ? 'selected' : '' }}>11 – 30</option>
                                        <option value="31-100" {{ old('empleados') === '31-100' ? 'selected' : '' }}>31 – 100</option>
                                        <option value="+100"   {{ old('empleados') === '+100'   ? 'selected' : '' }}>+100</option>
                                    </select>
                                    @error('empleados')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="preocupacion" class="block text-gray-700 font-medium mb-2">{{ __('Principal preocupación') }}</label>
                                    <select id="preocupacion" name="preocupacion"
                                        @class(['w-full px-4 py-3 rounded-lg border focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition bg-white', 'border-red-400 bg-red-50' => $errors->has('preocupacion'), 'border-gray-300' => !$errors->has('preocupacion')])>
                                        <option value="" disabled {{ old('preocupacion') ? '' : 'selected' }}>{{ __('Seleccionar…') }}</option>
                                        <option value="Impuestos"    {{ old('preocupacion') === 'Impuestos'    ? 'selected' : '' }}>{{ __('Impuestos') }}</option>
                                        <option value="Contabilidad" {{ old('preocupacion') === 'Contabilidad' ? 'selected' : '' }}>{{ __('Contabilidad') }}</option>
                                        <option value="Reportes"     {{ old('preocupacion') === 'Reportes'     ? 'selected' : '' }}>{{ __('Reportes') }}</option>
                                        <option value="Laboral"      {{ old('preocupacion') === 'Laboral'      ? 'selected' : '' }}>{{ __('Laboral') }}</option>
                                        <option value="Constitución de empresa" {{ old('preocupacion') === 'Constitución de empresa' ? 'selected' : '' }}>{{ __('Constitución de empresa') }}</option>
                                        <option value="Otro"         {{ old('preocupacion') === 'Otro'         ? 'selected' : '' }}>{{ __('Otro') }}</option>
                                    </select>
                                    @error('preocupacion')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full bg-primary text-white font-bold py-4 rounded-lg shadow-lg hover:bg-red-700 transition-colors transform hover:-translate-y-1">
                                {{ __('Solicitar reunión') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="w-full lg:w-2/5" data-aos="fade-left">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">{{ __('Información de Contacto') }}</h2>

                    <!-- WhatsApp CTA -->
                    
                    <a href="https://wa.me/{{ $wa }}?text=Hola%2C%20me%20comunico%20desde%20el%20sitio%20web%20de%20Otium.%20Quisiera%20m%C3%A1s%20informaci%C3%B3n."
                        target="_blank" rel="noopener"
                        class="flex items-center gap-4 p-5 rounded-2xl text-white font-semibold shadow-lg hover:shadow-xl hover:-translate-y-1 transition mb-10"
                        style="background:#25D366;">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.558 4.112 1.528 5.837L.057 23.215a.75.75 0 00.928.928l5.378-1.471A11.944 11.944 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.713 9.713 0 01-4.953-1.356l-.355-.211-3.676 1.005 1.005-3.676-.211-.355A9.713 9.713 0 012.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-white/80 font-normal">{{ __('Le respondemos en el día hábil') }}</p>
                            <p class="text-lg">{{ __('Chatear por WhatsApp') }}</p>
                        </div>
                        <svg class="w-5 h-5 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <div class="space-y-10">
                        <!-- Email -->
                        <div class="flex items-start gap-5 group">
                            <div
                                class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-primary shrink-0 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-900 mb-1">{{ __('Correo electrónico central') }}</h3>
                                <p class="text-gray-600 hover:text-primary transition-colors cursor-pointer">
                                    info@otium.com.bo</p>
                            </div>
                        </div>

                        <!-- La Paz -->
                        <div class="flex items-start gap-5 group">
                            <div
                                class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-primary shrink-0 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="flex items-center gap-1.5 font-bold text-lg text-gray-900 mb-2"><x-service-icon name="ubicacion" class="w-5 h-5 text-primary" /> La Paz</h3>
                                <p class="text-gray-600 mb-3">San Miguel, Calle Ferrecio Nro. 1154 A<br>Bloque C 14 ·
                                    Edif. Munditoys Piso 4</p>
                                <div class="space-y-1">
                                    <p class="text-gray-600 flex items-center gap-2"><span
                                            class="text-primary text-sm">Tel:</span> +591 72505583</p>
                                    <p class="text-gray-600 flex items-center gap-2"><span
                                            class="text-primary text-sm">Tel:</span> +591 2 2792824</p>
                                </div>
                                <div class="mt-4 rounded-lg overflow-hidden shadow-sm h-48 border border-gray-200">
                                    <iframe width="100%" height="100%" frameborder="0" scrolling="no"
                                        marginheight="0" marginwidth="0"
                                        src="https://maps.google.com/maps?q=San+Miguel,+Calle+Ferrecio+Nro.+1154+A,+La+Paz&t=&z=15&ie=UTF8&iwloc=&output=embed"></iframe>
                                </div>
                            </div>
                        </div>

                        <!-- Santa Cruz -->
                        <div class="flex items-start gap-5 group">
                            <div
                                class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-primary shrink-0 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="flex items-center gap-1.5 font-bold text-lg text-gray-900 mb-2"><x-service-icon name="ubicacion" class="w-5 h-5 text-primary" /> Santa Cruz</h3>
                                <p class="text-gray-600 mb-3">Equipetrol, Calle Los Lirios Nro. 100<br>Av. San Martín</p>
                                <div class="space-y-1">
                                    <p class="text-gray-600 flex items-center gap-2"><span
                                            class="text-primary text-sm">Tel:</span> +591 70654104</p>
                                    <p class="text-gray-600 flex items-center gap-2"><span
                                            class="text-primary text-sm">Tel:</span> +591 3 3419804</p>
                                </div>
                                <div class="mt-4 rounded-lg overflow-hidden shadow-sm h-48 border border-gray-200">
                                    <iframe width="100%" height="100%" frameborder="0" scrolling="no"
                                        marginheight="0" marginwidth="0"
                                        src="https://maps.google.com/maps?q=Equipetrol,+Calle+Los+Lirios+Nro.+1000,+Santa+Cruz&t=&z=15&ie=UTF8&iwloc=&output=embed"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



</x-layout>
