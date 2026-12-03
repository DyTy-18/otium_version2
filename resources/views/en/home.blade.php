<x-layout title="Accounting, tax and audit firm in Bolivia | Otium"
    description="Bolivian accounting, tax, audit and advisory firm in La Paz and Santa Cruz. Independent Member of GGI. We help foreign companies set up and operate in Bolivia.">
    {{-- Inicio en inglés (/en). Textos de EN_Textos_Paginas_Ingles.md, punto 1, con la estética del inicio en español:
         hero, franja de confianza, "How can we help?", servicios, quiénes somos, testimonios y cierre.
         Los servicios que todavía no tienen versión en inglés enlazan a su página en español. --}}
    @php
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium leading-tight text-[#8C4F43]";
        $h2   = 'mt-3 text-[clamp(32px,3.6vw,46px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515] text-balance';
        $body = 'text-[16px] leading-[1.6] text-[#424242]';
        $btn  = 'inline-flex items-center justify-center px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200';
        $link = 'inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#151515] underline decoration-[#DCDCDC] underline-offset-4 hover:decoration-primary transition-[text-decoration-color] duration-200';
        $rule = 'border-[#DCDCDC]';

        $trust = [
            ['Since 2011', 'Accounting, tax and audit in Bolivia.'],
            ['La Paz and Santa Cruz', 'Two offices, one team.'],
            ['Audit firm registered with CAUB', 'Authorized to issue audit opinions.'],
            ['Independent Member of GGI', 'Member firms in more than 120 countries.'],
        ];

        $paths = [
            ['constitucion', 'Setting up in Bolivia', 'Company or branch formation, tax registration (NIT), e-invoicing and payroll, managed as one process.', 'Doing business in Bolivia', route('en.doing-business')],
            ['advisory', 'Evaluating the Bolivian market', 'Market research, supplier and partner screening, and an independent recommendation before you invest.', 'Otium Advisory', route('en.services.advisory')],
            ['outsourcing-contable', 'Running your Bolivian entity', 'Monthly accounting, tax filings, payroll and management reports in English, with the same team every month.', 'Our services', route('services.index')],
        ];

        // [ruta del catálogo, nombre en inglés]; lroute() lleva a /en/... cuando la página ya está traducida.
        $services = [
            ['services.outsourcing', 'Outsourced accounting'],
            ['services.gestion-tributaria', 'Tax compliance'],
            ['services.quickbooks', 'QuickBooks accounting'],
            ['services.outsourcing-laboral', 'Payroll and labor compliance'],
            ['services.audit', 'Audit and financial review'],
            ['services.consultoria', 'Business advisory'],
            ['services.sharepoint-documental', 'SharePoint document management'],
            ['services.revaluo-activos', 'Fixed-asset revaluation'],
            ['services.constitucion-empresas', 'Company formation'],
            ['services.advisory', 'Otium Advisory'],
        ];
        $icons = collect(config('services_catalog'))->pluck('icon', 'route');

        $team = [
            ['Zaulo Vásquez', 'zaulo-vasquez_bn.webp', 'Manager · Tax, Advisory and Data', 'Santa Cruz'],
            ['Brian Jauregui', 'brian-jauregui_bn.webp', 'Manager · Tax, Audit and Finance', 'La Paz'],
        ];

        $testimonials = [
            ["I have been working with Otium since the very beginning of my business journey, and honestly, it has been one of the best professional experiences I've had. Their team is always professional, supportive, and whenever I need help, they are always there for me.", 'Karan Sharma', 'Owner, Sabor de la India'],
            ['Otium was a member of IECnet — they performed their activities in a very professional and good standing way during their time with us.', 'Stefano Ciccioriccio', 'Partner, Ciccioriccio e Associati'],
        ];
        $initials = fn ($name) => collect(explode(' ', $name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    @endphp

    {{-- Hero --}}
    <section class="relative pt-32 md:pt-40 pb-16 md:pb-20 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 animate-blob pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 animate-blob animation-delay-2000 pointer-events-none" aria-hidden="true"></div>

        <div class="relative container-2026">
            <p class="{{ $mono }}">Accounting · Tax · Audit · Advisory</p>
            <h1 class="mt-5 max-w-[20ch] text-[clamp(40px,5.2vw,64px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515] text-balance">
                Your accounting and tax team <span class="text-primary">in Bolivia</span>
            </h1>
            <p class="mt-6 max-w-[60ch] text-[18px] leading-[1.6] text-[#424242]">Otium is a Bolivian firm with offices in La Paz and Santa Cruz, and an Independent Member of GGI. We help local and foreign companies with accounting, tax, payroll and audit, and we report to you in English.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="{{ $btn }} bg-primary text-white hover:bg-[#962219]">Book a free meeting</a>
                <a href="{{ route('en.doing-business') }}" class="{{ $btn }} bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]">Doing business in Bolivia <span aria-hidden="true" class="ml-1.5">→</span></a>
            </div>
        </div>

        {{-- Franja de confianza --}}
        <dl class="relative container-2026 mt-16 md:mt-20 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
            @foreach ($trust as [$title, $text])
                <div class="bg-white p-6">
                    <dt class="text-[17px] font-semibold text-[#151515]">{{ $title }}</dt>
                    <dd class="mt-1.5 text-[15px] leading-relaxed text-[#424242]">{{ $text }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- How can we help? --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-y {{ $rule }}">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Where to start</p>
                <h2 class="{{ $h2 }}">How can we help?</h2>
            </div>
            <ul class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ($paths as [$icon, $title, $desc, $cta, $href])
                    <li class="bg-white">
                        <a href="{{ $href }}" class="group h-full flex flex-col p-7 lg:p-9 hover:bg-[#FFF8F5] transition-colors duration-200">
                            <span class="w-11 h-11 grid place-items-center rounded-lg bg-brand-light text-primary [&>svg]:w-5 [&>svg]:h-5" aria-hidden="true"><x-service-icon :name="$icon" /></span>
                            <h3 class="mt-6 text-[22px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ $title }}</h3>
                            <p class="mt-3 {{ $body }}">{{ $desc }}</p>
                            <span class="mt-auto pt-8 inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary">
                                {{ $cta }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Services --}}
    <section class="py-24 md:py-32 bg-white">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">What we do</p>
                <h2 class="{{ $h2 }}">Services</h2>
                <p class="mt-5 {{ $body }}">Pages marked “In Spanish” are not translated yet. Our team can walk you through any service in English.</p>
            </div>
            <ul class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ($services as [$route, $name])
                    @php $translated = Route::has('en.' . $route); @endphp
                    <li class="bg-white">
                        <a href="{{ lroute($route) }}" @unless ($translated) hreflang="es" @endunless class="group h-full flex flex-col gap-3 px-5 py-5 hover:bg-[#FAFAFA] transition-colors duration-200">
                            <span class="w-9 h-9 grid place-items-center rounded-lg text-primary bg-[#F6F6F6] group-hover:bg-brand-light transition-colors duration-200 [&>svg]:w-5 [&>svg]:h-5" aria-hidden="true"><x-service-icon :name="$icons[$route] ?? 'consultoria'" /></span>
                            <span class="text-[15px] leading-snug font-medium text-[#151515] group-hover:text-primary transition-colors duration-200">{{ $name }}</span>
                            @unless ($translated)
                                <span class="mt-auto text-[12px] text-[#6b6767]">In Spanish</span>
                            @endunless
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Who we are --}}
    <section class="py-24 md:py-32 bg-white border-t {{ $rule }}">
        <div class="container-2026 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] gap-14 lg:gap-20 items-center">
            <div>
                <p class="{{ $mono }}">The firm</p>
                <h2 class="{{ $h2 }}">Who we are</h2>
                <p class="mt-5 {{ $body }} text-[17px]">Otium was founded in 2011 to offer closer, better-organized accounting, tax and audit services. Today we work with Bolivian and foreign companies from La Paz and Santa Cruz, with digital processes and the same team every month.</p>
                <a href="{{ route('about') }}" hreflang="es" class="mt-8 {{ $link }}">Meet the team <span class="text-[13px] font-normal text-[#6b6767]">(in Spanish)</span> <span aria-hidden="true">→</span></a>
            </div>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-px bg-[#DCDCDC] border {{ $rule }} rounded-lg overflow-hidden">
                @foreach ($team as [$name, $photo, $role, $city])
                    <li class="bg-white p-7 flex flex-col items-start">
                        <img src="/images/equipo/{{ $photo }}" alt="{{ $name }}, Manager at Otium" width="112" height="112" loading="lazy" class="w-24 h-24 rounded-full object-cover border {{ $rule }}">
                        <p class="mt-5 text-[20px] font-medium tracking-[-0.01em] text-[#151515]">{{ $name }}</p>
                        <p class="mt-1 text-[15px] font-medium text-primary">{{ $role }}</p>
                        <p class="mt-1.5 {{ $mono }} text-[12px] text-[#6b6767]">{{ $city }}, Bolivia</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="py-24 md:py-32 bg-[#FAFAFA] border-t {{ $rule }}">
        <div class="container-2026">
            <div class="text-center max-w-[760px] mx-auto">
                <p class="{{ $mono }}">Testimonials</p>
                <h2 class="{{ $h2 }}">What our clients say</h2>
            </div>
            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($testimonials as [$quote, $name, $role])
                    <figure class="rounded-lg bg-[#EEF7F8] p-7 flex flex-col">
                        <span class="text-[44px] leading-[.8] font-semibold text-primary" aria-hidden="true">“</span>
                        <blockquote class="mt-4 text-[17px] leading-[1.6] text-[#151515] text-pretty">{{ $quote }}</blockquote>
                        <figcaption class="mt-auto pt-6 flex items-center gap-3">
                            <span class="shrink-0 w-10 h-10 grid place-items-center rounded-full bg-white text-[13px] font-semibold text-[#8C4F43]" aria-hidden="true">{{ $initials($name) }}</span>
                            <span>
                                <span class="block text-[15px] font-semibold text-[#151515]">{{ $name }}</span>
                                <span class="block mt-0.5 text-sm text-[#4f5455]">{{ $role }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-final />
</x-layout>
