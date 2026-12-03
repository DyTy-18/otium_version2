@props([
    'title'       => 'Contabilidad, impuestos y auditoría en Bolivia | Otium',
    'description' => 'Firma boliviana especializada en outsourcing contable, auditoría integral y transformación digital para medianas y grandes empresas.',
    'ogImage'     => '/images/og/otium-og.jpg',
    'headerOverlay' => false, // header blanco sobre un hero oscuro
    'noindex'     => false,   // páginas de prueba que Google no debe indexar
])
@php
    // La marca va una sola vez al final: "… | OTIUM" (títulos cargados en el panel) pasa a "… | Otium"
    // y "… | OTIUM | Otium" queda en "… | Otium".
    $pageTitle = preg_replace('/(\s*\|\s*otium)+\s*$/iu', ' | Otium', trim($title));
    $pageTitle = str_contains($pageTitle, 'Otium') ? $pageTitle : $pageTitle . ' | Otium';
    $canonical = url()->current();
    // Redes sociales (WhatsApp, LinkedIn, Facebook) solo cargan og:image con URL absoluta.
    $ogImageUrl = str_starts_with($ogImage, 'http') ? $ogImage : url($ogImage);
    // /blog?tag= y /blog?categoria= repiten el contenido de /blog.
    $noindex = $noindex || (request()->routeIs('blog.index') && request()->hasAny(['tag', 'categoria']));
    $locale = app()->getLocale();

    // Par de idiomas de esta página (rutas "en.*"): hreflang solo cuando existen las dos versiones.
    $pair = route_pair();
    $urls = localized_urls();
    $alternates = ($urls['es'] && $urls['en'])
        ? ['es' => $urls['es'], 'en' => $urls['en'], 'x-default' => $urls['en']]
        : [];

    // Datos estructurados: la firma completa en el inicio y un Service en cada página de servicio.
    // Las páginas con preguntas frecuentes y los artículos agregan los suyos con <x-json-ld> (stack "meta").
    $site = 'https://www.otium.com.bo';
    $org = ['@id' => $site . '/#org'];
    $schema = null;
    if (request()->routeIs('home', 'en.home')) {
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['Organization', 'AccountingService'],
                    '@id' => $site . '/#org',
                    'name' => 'Otium',
                    'url' => $site . '/',
                    'logo' => $site . '/images/logo-otium.svg',
                    'image' => $site . '/images/og/otium-og.jpg',
                    'foundingDate' => '2011',
                    'description' => $locale === 'en'
                        ? 'Bolivian accounting, tax, audit and advisory firm in La Paz and Santa Cruz. Independent Member of GGI. Works with Bolivian companies and with foreign companies operating in Bolivia.'
                        : 'Firma boliviana de contabilidad, impuestos, auditoría y consultoría en La Paz y Santa Cruz. Independent Member of GGI. Acompaña a empresas bolivianas y a empresas extranjeras que operan en Bolivia.',
                    'email' => 'info@otium.com.bo',
                    'telephone' => ['+59170654104', '+59172505583'],
                    'areaServed' => [['@type' => 'Country', 'name' => 'Bolivia']],
                    'knowsLanguage' => ['es', 'en'],
                    'memberOf' => ['@type' => 'Organization', 'name' => 'GGI', 'url' => 'https://www.ggi.com'],
                    'sameAs' => ['https://www.linkedin.com/company/otiumbo/'],
                    'address' => [
                        ['@type' => 'PostalAddress', 'streetAddress' => 'San Miguel, Calle Ferrecio Nro. 1154 A, Bloque C 14, Edif. Munditoys Piso 4', 'addressLocality' => 'La Paz', 'addressCountry' => 'BO'],
                        ['@type' => 'PostalAddress', 'streetAddress' => 'Equipetrol, Calle Los Lirios Nro. 100, Av. San Martín', 'addressLocality' => 'Santa Cruz de la Sierra', 'addressCountry' => 'BO'],
                    ],
                    'employee' => [
                        ['@type' => 'Person', 'name' => 'Zaulo Vásquez', 'jobTitle' => 'Manager · Impuestos, Consultoría y Datos', 'telephone' => '+59170654104', 'sameAs' => ['https://www.linkedin.com/in/zaulo-vasquez/']],
                        ['@type' => 'Person', 'name' => 'Brian Jauregui', 'jobTitle' => 'Manager · Impuestos, Auditoría y Finanzas', 'telephone' => '+59172505583', 'sameAs' => ['https://www.linkedin.com/in/brian-jauregui-oc/']],
                    ],
                ],
                ['@type' => 'WebSite', '@id' => $site . '/#website', 'url' => $site . '/', 'name' => 'Otium', 'inLanguage' => ['es-BO', 'en'], 'publisher' => $org],
            ],
        ];
    } elseif (request()->routeIs('services.*', 'en.services.*') && ! request()->routeIs('services.index')) {
        // Nombre del catálogo (config/services_catalog.php); si la ruta no está, el título sin la marca.
        $catalogName = collect(config('services_catalog'))->firstWhere('route', $pair['es'])['name'] ?? null;
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $catalogName ? __($catalogName) : preg_replace('/\s*\|\s*Otium$/', '', $pageTitle),
            'url' => $canonical,
            'description' => $description,
            'areaServed' => ['@type' => 'Country', 'name' => 'Bolivia'],
            'provider' => $org + ['name' => 'Otium', 'url' => $site . '/'],
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @foreach ($alternates as $hreflang => $href)
    <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
    @endforeach
    @if($noindex)
    <meta name="robots" content="noindex, follow">
    @endif
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="{{ $canonical }}">
    <meta property="og:title"       content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image"       content="{{ $ogImageUrl }}">
    <meta property="og:locale"      content="{{ $locale === 'en' ? 'en_US' : 'es_BO' }}">
    @if ($alternates)
    <meta property="og:locale:alternate" content="{{ $locale === 'en' ? 'es_BO' : 'en_US' }}">
    @endif
    <meta property="og:site_name"   content="Otium">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image"       content="{{ $ogImageUrl }}">

    @if ($schema)
    <x-json-ld :data="$schema" />
    @endif

    {{-- Tipografía de marca (Brand Guidelines 2026): Segoe UI y Arial, fuentes del sistema; ya no se cargan
         Inter ni IBM Plex Mono desde Google Fonts (ver resources/css/app.css). --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('meta')
</head>

<body class="font-sans antialiased text-gray-800 bg-brand-light">

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-white focus:text-gray-900 focus:font-semibold focus:shadow-lg">
        {{ __('Saltar al contenido') }}
    </a>

    <x-header :overlay="$headerOverlay" />

    <main id="main-content" tabindex="-1" class="outline-none">
        {{ $slot }}
    </main>

    <x-footer />

    {{-- Popup de entrada eliminado (Brief Web Otium 2026, cambio 8): tapaba la página al abrir.
         Se mantiene el botón flotante rojo con el último artículo. --}}

    {{-- Botones flotantes (columna derecha) --}}
    @php
        $wa          = env('WHATSAPP_NUMBER', '59170654104');
        $latestPost  = \App\Models\Post::published()->latest('published_at')->first();
        // Mensaje de WhatsApp en el idioma de la página (el de inglés viene de EN_Textos_Paginas_Ingles.md).
        $waText      = app()->getLocale() === 'en'
            ? 'Hello%2C%20I%27m%20contacting%20you%20from%20the%20Otium%20website.%20I%27d%20like%20to%20talk%20about%20doing%20business%20in%20Bolivia.'
            : 'Hola%2C%20me%20comunico%20desde%20el%20sitio%20web%20de%20Otium.%20Quisiera%20m%C3%A1s%20informaci%C3%B3n.';
    @endphp
    <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-4">

        {{-- Blog: último artículo --}}
        @if($latestPost)
        <div class="relative flex items-center gap-3 group">
            <span class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-0 transition duration-300 bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-xl shadow-lg whitespace-nowrap pointer-events-none">
                {{ Str::limit($latestPost->title, 40) }}
            </span>
            <a href="{{ route('blog.show', $latestPost->slug) }}"
               aria-label="{{ __('Ver último artículo') }}"
               class="relative w-14 h-14 rounded-full shadow-xl flex items-center justify-center transition-transform hover:scale-110 duration-300 bg-primary">
                <span class="absolute inset-0 rounded-full animate-ping opacity-20 bg-primary"></span>
                <svg class="relative w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-8H7v8M7 4v4h8"/>
                </svg>
            </a>
        </div>
        @endif

        {{-- WhatsApp --}}
        <div class="relative flex items-center gap-3 group">
            <span class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-0 transition duration-300 bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-xl shadow-lg whitespace-nowrap pointer-events-none">
                {{ __('Escríbanos por WhatsApp') }}
            </span>
            <a href="https://wa.me/{{ $wa }}?text={{ $waText }}"
               target="_blank" rel="noopener" aria-label="{{ __('Contactar por WhatsApp') }}"
               class="relative w-14 h-14 rounded-full shadow-xl flex items-center justify-center transition-transform hover:scale-110 duration-300"
               style="background:#25D366;">
                <span class="absolute inset-0 rounded-full animate-ping opacity-30" style="background:#25D366;"></span>
                <svg xmlns="http://www.w3.org/2000/svg" class="relative w-7 h-7 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.558 4.112 1.528 5.837L.057 23.215a.75.75 0 00.928.928l5.378-1.471A11.944 11.944 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.713 9.713 0 01-4.953-1.356l-.355-.211-3.676 1.005 1.005-3.676-.211-.355A9.713 9.713 0 012.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75z"/>
                </svg>
            </a>
        </div>

    </div>

</body>

</html>
