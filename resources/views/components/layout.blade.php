@props([
    'title'       => 'Contabilidad, impuestos y auditoría en Bolivia | Otium',
    'description' => 'Firma boliviana especializada en outsourcing contable, auditoría integral y transformación digital para medianas y grandes empresas.',
    'ogImage'     => '/images/og/otium-og.jpg',
    'headerOverlay' => false, // header blanco sobre un hero oscuro
    'noindex'     => false,   // páginas de prueba que Google no debe indexar
])
@php
    $pageTitle = str_contains($title, 'Otium') ? $title : $title . ' | Otium';
    $canonical = url()->current();
    // Redes sociales (WhatsApp, LinkedIn, Facebook) solo cargan og:image con URL absoluta.
    $ogImageUrl = str_starts_with($ogImage, 'http') ? $ogImage : url($ogImage);
    // /blog?tag= y /blog?categoria= repiten el contenido de /blog.
    $noindex = $noindex || (request()->routeIs('blog.index') && request()->hasAny(['tag', 'categoria']));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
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
    <meta property="og:locale"      content="es_BO">
    <meta property="og:site_name"   content="Otium">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image"       content="{{ $ogImageUrl }}">

    <!-- Schema.org LocalBusiness -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "AccountingService",
        "name": "Otium",
        "url": "{{ config('app.url') }}",
        "logo": "{{ config('app.url') }}/images/logo-otium.webp",
        "description": "{{ $description }}",
        "telephone": ["+59172505583", "+59122792824"],
        "email": "info@otium.com.bo",
        "address": [
            {
                "@@type": "PostalAddress",
                "streetAddress": "San Miguel, Calle Ferrecio Nro. 1154 A, Bloque C 14, Edif. Munditoys Piso 4",
                "addressLocality": "La Paz",
                "addressCountry": "BO"
            },
            {
                "@@type": "PostalAddress",
                "streetAddress": "Equipetrol, Calle Los Lirios Nro. 100, Av. San Martín",
                "addressLocality": "Santa Cruz",
                "addressCountry": "BO"
            }
        ],
        "areaServed": "BO",
        "sameAs": []
    }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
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
    @endphp
    <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-4">

        {{-- Blog: último artículo --}}
        @if($latestPost)
        <div class="relative flex items-center gap-3 group">
            <span class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-0 transition duration-300 bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-xl shadow-lg whitespace-nowrap pointer-events-none">
                {{ Str::limit($latestPost->title, 40) }}
            </span>
            <a href="{{ route('blog.show', $latestPost->slug) }}"
               aria-label="Ver último artículo"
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
                Escríbanos por WhatsApp
            </span>
            <a href="https://wa.me/{{ $wa }}?text=Hola%2C%20me%20comunico%20desde%20el%20sitio%20web%20de%20Otium.%20Quisiera%20m%C3%A1s%20informaci%C3%B3n."
               target="_blank" rel="noopener" aria-label="Contactar por WhatsApp"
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
