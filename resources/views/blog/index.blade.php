<x-layout
    title="Blog — Finanzas, Impuestos y Tecnología"
    description="Artículos y guías de Otium sobre contabilidad, tributación, auditoría y transformación digital para empresas en Bolivia."
>
    {{-- Encabezado con la estética del inicio (paginas_muestra/Blog_portada.html): título, bajada y categorías a la
         izquierda; a la derecha, el último artículo. Reemplaza la foto con velo rosado. --}}
    @php
        $mono = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-[#8C4F43]";
        $featured = ($posts->onFirstPage() && ! $activeCategory) ? $posts->first() : null;
        $chip = 'shrink-0 px-3.5 py-2 rounded-full text-[14px] font-semibold transition-colors duration-200';
    @endphp
    <section class="relative pt-32 md:pt-40 pb-16 md:pb-20 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="relative container-2026 grid grid-cols-1 {{ $featured ? 'lg:grid-cols-[minmax(0,1.1fr)_minmax(0,.9fr)]' : '' }} gap-10 lg:gap-14 items-center">
            <div>
                <nav aria-label="{{ __('Ruta') }}" class="{{ $mono }} text-[12px] text-[#6b6767]">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
                    <span aria-hidden="true" class="mx-1.5">/</span>
                    <span aria-current="page" class="text-[#151515]">{{ __('Blog') }}</span>
                </nav>
                <h1 class="mt-6 text-[clamp(40px,5.2vw,64px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515] text-balance">{{ __('Artículos sobre impuestos y contabilidad en Bolivia') }}</h1>
                <p class="mt-6 max-w-[56ch] text-[18px] leading-[1.6] text-[#424242]">{{ __('Guías y novedades sobre impuestos, contabilidad, normativa laboral y gestión digital, escritas por el equipo de Otium.') }}</p>
                @if ($categories->where('posts_count', '>', 0)->isNotEmpty())
                    <div class="mt-8 flex flex-wrap gap-2">
                        <a href="{{ route('blog.index') }}" @if (! $activeCategory) aria-current="page" @endif
                           class="{{ $chip }} {{ ! $activeCategory ? 'bg-primary text-white' : 'bg-white text-[#151515] border border-[#DCDCDC] hover:border-primary' }}">{{ __('Todos') }}</a>
                        @foreach ($categories->where('posts_count', '>', 0) as $cat)
                            <a href="{{ route('blog.index', ['categoria' => $cat->slug]) }}" @if ($activeCategory === $cat->slug) aria-current="page" @endif
                               class="{{ $chip }} {{ $activeCategory === $cat->slug ? 'bg-primary text-white' : 'bg-white text-[#151515] border border-[#DCDCDC] hover:border-primary' }}">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($featured)
                <a href="{{ route('blog.show', $featured->slug) }}" class="group block bg-white rounded-lg border border-[#DCDCDC] overflow-hidden hover:border-primary transition-colors duration-200">
                    @if ($featured->image)
                        <img src="{{ $featured->image_url }}" alt="" width="1600" height="900" fetchpriority="high" class="w-full aspect-video object-cover block">
                    @endif
                    <div class="p-6">
                        <p class="{{ $mono }}">{{ __('Último artículo') }}@if ($featured->category) · {{ $featured->category->name }}@endif · <time datetime="{{ $featured->published_at->toDateString() }}">{{ $featured->published_at->locale('es')->isoFormat('D MMM YYYY') }}</time></p>
                        <p class="mt-2 text-[20px] leading-snug font-semibold text-[#151515] group-hover:text-primary transition-colors duration-200">{{ $featured->title }}</p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#151515] underline decoration-[#DCDCDC] underline-offset-4 group-hover:decoration-primary transition-[text-decoration-color] duration-200">{{ __('Leer artículo') }} <span aria-hidden="true">→</span></span>
                    </div>
                </a>
            @endif
        </div>
    </section>

    {{-- Grid de posts --}}
    {{-- Grid de posts --}}
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">

            @if($posts->isEmpty())
                <div class="text-center py-20">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('No hay publicaciones todavía') }}</h3>
                    <p class="text-gray-500">{{ __('Pronto compartiremos nuevos artículos.') }}</p>
                </div>
            @else
                <h2 class="sr-only">{{ __('Artículos') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                        <article class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition hover:-translate-y-1 duration-300 cursor-pointer" data-aos="fade-up">
                            {{-- Imagen --}}
                            <a href="{{ route('blog.show', $post->slug) }}" class="block">
                                @if($post->image)
                                    <div class="h-52 overflow-hidden">
                                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" width="1600" height="900" loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                @else
                                    <div class="h-52 bg-linear-to-br from-primary/10 to-accent/10 flex items-center justify-center group-hover:from-primary/20 group-hover:to-accent/20 transition duration-300">
                                        <svg class="w-12 h-12 text-primary/30 group-hover:text-primary/50 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </a>

                            <a href="{{ route('blog.show', $post->slug) }}" class="block p-6">
                                {{-- Meta --}}
                                <div class="flex items-center gap-2 text-xs mb-3 text-gray-500 group-hover:text-primary/70 transition-colors duration-300">
                                    @if($post->category)
                                        <span class="font-bold text-primary group-hover:text-primary transition-colors">{{ $post->category->name }}</span>
                                        <span>•</span>
                                    @endif
                                    <span>{{ $post->published_at->locale('es')->isoFormat('D MMM YYYY') }}</span>
                                    <span>•</span>
                                    <span>{{ $post->reading_time }} {{ __('min lectura') }}</span>
                                </div>

                                {{-- Título --}}
                                <h3 class="text-lg font-bold text-gray-900 mb-2 leading-snug group-hover:text-primary transition-colors duration-300">
                                    {{ $post->title }}
                                </h3>

                                {{-- Excerpt --}}
                                @if($post->excerpt)
                                    <p class="text-gray-500 text-sm mb-4 line-clamp-2 group-hover:text-primary/60 transition-colors duration-300">{{ $post->excerpt }}</p>
                                @endif

                                {{-- Tags --}}
                                @if($post->tags->isNotEmpty())
                                    <div class="flex flex-wrap gap-1 mb-4">
                                        @foreach($post->tags->take(3) as $tag)
                                            <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded-full group-hover:bg-primary/10 group-hover:text-primary transition-colors duration-300">{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <span class="text-primary text-sm font-semibold inline-flex items-center gap-1 group-hover:gap-2 transition-[gap] duration-300">
                                    {{ __('Leer más') }}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </a>
                        </article>
                    @endforeach
                </div>

                {{-- Paginación --}}
                @if($posts->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $posts->appends(request()->query())->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layout>
