{{-- overlay: el header va sobre un hero oscuro (foto); arriba de todo usa texto y logo blancos. --}}
@props(['overlay' => false])
@php
    $currentLocale = app()->getLocale();
    // Selector de idioma: cada idioma lleva a su versión de esta página (rutas "en.*") o, si no tiene, a su portada.
    $urls = localized_urls();
    $languages = [
        'es' => ['flag' => '🇧🇴', 'short' => 'ES', 'label' => 'Español', 'href' => $urls['es'] ?? route('home')],
        'en' => ['flag' => '🇬🇧', 'short' => 'EN', 'label' => 'English', 'href' => $urls['en'] ?? route('en.home')],
    ];
    // Menú "International": tres páginas para empresas extranjeras, en inglés cuando existe la versión.
    $international = [
        [__('Doing Business in Bolivia'), lroute('doing-business')],
        [__('Otium Advisory'), lroute('services.advisory')],
        [__('International Support'), lroute('international-support')],
    ];
    $internationalActive = request()->routeIs('international', 'international-support', 'doing-business', 'services.advisory', 'en.international-support', 'en.doing-business', 'en.services.advisory');
@endphp
<header x-data="{ scrolled: false, mobileMenuOpen: false, overlay: @js((bool) $overlay), get light() { return this.overlay && !this.scrolled && !this.mobileMenuOpen } }"
    x-init="scrolled = (window.pageYOffset > 20)" @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{
        'bg-white/90 shadow-md py-4 backdrop-blur-md': scrolled && !mobileMenuOpen,
        'bg-transparent py-6': !scrolled && !mobileMenuOpen,
        'bg-transparent': mobileMenuOpen
    }"
    class="fixed top-0 w-full z-50 transition-[background-color,box-shadow,padding] duration-300 ease-out">
    <div class="container mx-auto px-6 flex justify-between items-center relative z-50">
        <!-- Logo -->
        <a href="{{ lroute('home') }}" class="flex items-center gap-2 relative z-50">
            <img src="{{ $overlay ? '/images/logo-otium-blanco.svg' : '/images/logo-otium.svg' }}" :src="light ? '/images/logo-otium-blanco.svg' : '/images/logo-otium.svg'" alt="Otium" width="140" height="40" class="h-10 w-auto">
        </a>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex gap-8 items-center font-medium transition-colors duration-300"
            :class="light ? 'text-white' : { 'text-gray-900': scrolled, 'text-gray-800 hover:text-primary': !scrolled }">
            <a href="{{ lroute('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
            <a href="{{ route('services.index') }}" class="hover:text-primary transition-colors">{{ __('Servicios') }}</a>
            <a href="{{ route('about') }}" class="hover:text-primary transition-colors">{{ __('Nosotros') }}</a>
            <a href="{{ route('blog.index') }}" class="hover:text-primary transition-colors">{{ __('Blog') }}</a>

            {{-- International: desplegable con las tres páginas para empresas extranjeras --}}
            <div x-data="{ open: false }" class="relative" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-expanded="false" aria-controls="menu-international"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-semibold border border-accent text-accent hover:bg-accent hover:text-white hover:border-accent transition-colors duration-200 {{ $internationalActive ? 'bg-accent text-white border-accent' : '' }}">
                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ __('International') }}
                    <svg class="w-3 h-3 transition-[rotate] duration-200 ease-out" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="menu-international" x-show="open" x-cloak
                    x-transition:enter="transition-[opacity,translate] ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition-[opacity,translate] ease-out duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="absolute left-0 mt-2 w-60 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50 py-1">
                    @foreach ($international as [$label, $href])
                        <a href="{{ $href }}" @click="open = false"
                            class="block px-4 py-2.5 text-sm font-medium transition-colors duration-150 {{ url()->current() === $href ? 'bg-primary/5 text-primary' : 'text-gray-700 hover:bg-gray-50 hover:text-primary' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </nav>

        <!-- Desktop Right: Language Switcher + CTA -->
        <div class="hidden md:flex items-center gap-4">

            <!-- Language Switcher -->
            <div x-data="{ open: false }" class="relative" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-expanded="false" aria-label="{{ __('Idioma') }}"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-semibold border transition-colors duration-200"
                    :class="light
                        ? 'border-white/45 text-white hover:bg-white/10'
                        : (scrolled
                            ? 'border-gray-200 text-gray-700 hover:border-primary hover:text-primary bg-white/80'
                            : 'border-white/40 text-gray-800 hover:border-primary hover:text-primary bg-white/20 backdrop-blur-sm')">
                    <span aria-hidden="true">{{ $languages[$currentLocale]['flag'] }}</span>
                    <span>{{ $languages[$currentLocale]['short'] }}</span>
                    <svg class="w-3.5 h-3.5 transition-[rotate] duration-200 ease-out" :class="open ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Dropdown -->
                <div x-show="open" x-cloak
                    x-transition:enter="transition-[opacity,translate] ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition-[opacity,translate] ease-out duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="absolute right-0 mt-2 w-36 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50">
                    @foreach ($languages as $locale => $data)
                    <a href="{{ $data['href'] }}" hreflang="{{ $locale }}" lang="{{ $locale }}"
                        class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium transition-colors duration-150 {{ $currentLocale === $locale ? 'bg-primary/5 text-primary' : 'text-gray-700 hover:bg-gray-50 hover:text-primary' }}">
                        <span class="text-base" aria-hidden="true">{{ $data['flag'] }}</span>
                        <span>{{ $data['label'] }}</span>
                        @if($currentLocale === $locale)
                        <svg class="w-3.5 h-3.5 ml-auto text-primary" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>

            @unless(request()->routeIs('contact'))
            <a href="{{ route('contact') }}"
                class="bg-primary text-white px-6 py-2.5 rounded-lg font-semibold shadow-lg hover:bg-white hover:text-primary transition transform hover:-translate-y-0.5">
                {{ __('Agendar reunión') }}
            </a>
            @endunless
        </div>

        <!-- Mobile Menu Button -->
        <button @click="mobileMenuOpen = !mobileMenuOpen"
            class="md:hidden text-gray-900 focus:outline-none relative z-50 p-2 rounded-lg bg-white/50 backdrop-blur-sm"
            aria-label="{{ __('Abrir o cerrar el menú') }}">
            <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="mobileMenuOpen" style="display: none;" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Mobile Menu Overlay -->
    <div x-show="mobileMenuOpen" style="display: none;"
        class="fixed inset-0 w-full h-screen overflow-y-auto bg-white/95 backdrop-blur-xl flex flex-col items-center justify-center space-y-7 py-24 md:hidden z-40"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-full"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-out duration-200"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-full">

        <a href="{{ lroute('home') }}" @click="mobileMenuOpen = false"
            class="text-2xl font-bold text-gray-900 hover:text-primary transition-colors">{{ __('Inicio') }}</a>
        <a href="{{ route('services.index') }}" @click="mobileMenuOpen = false"
            class="text-2xl font-bold text-gray-900 hover:text-primary transition-colors">{{ __('Servicios') }}</a>
        <a href="{{ route('about') }}" @click="mobileMenuOpen = false"
            class="text-2xl font-bold text-gray-900 hover:text-primary transition-colors">{{ __('Nosotros') }}</a>
        <a href="{{ route('blog.index') }}" @click="mobileMenuOpen = false"
            class="text-2xl font-bold text-gray-900 hover:text-primary transition-colors">{{ __('Blog') }}</a>

        <div class="flex flex-col items-center gap-2.5 px-6 py-4 rounded-xl border-2 border-accent">
            <span class="flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-[#2B6971]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ __('International') }}
            </span>
            @foreach ($international as [$label, $href])
                <a href="{{ $href }}" @click="mobileMenuOpen = false"
                    class="text-lg font-semibold text-gray-900 hover:text-primary transition-colors">{{ $label }}</a>
            @endforeach
        </div>

        @unless(request()->routeIs('contact'))
        <a href="{{ route('contact') }}" @click="mobileMenuOpen = false"
            class="bg-primary text-white px-8 py-3 rounded-xl font-bold text-xl shadow-lg hover:bg-white hover:text-primary transition">
            {{ __('Agendar reunión') }}
        </a>
        @endunless

        <!-- Mobile Language Switcher -->
        <div class="flex items-center gap-3 pt-2">
            @foreach($languages as $locale => $data)
            <a href="{{ $data['href'] }}" hreflang="{{ $locale }}" lang="{{ $locale }}"
                class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-semibold border transition-colors {{ $currentLocale === $locale ? 'border-primary text-primary bg-primary/5' : 'border-gray-200 text-gray-600 hover:border-primary hover:text-primary' }}">
                <span aria-hidden="true">{{ $data['flag'] }}</span>
                <span>{{ $data['short'] }}</span>
            </a>
            @endforeach
        </div>
    </div>
</header>
