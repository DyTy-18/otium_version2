@php
    $seoTitle    = $post->meta_title ?? $post->title;
    $seoDesc     = $post->meta_description ?? $post->excerpt ?? 'Artículo de Otium sobre finanzas, tributación y tecnología empresarial.';
    $seoImage    = $post->image_url ?? '/images/og/otium-og.jpg';

    // Un solo H1 por página: el título del artículo. Los H1 que vengan dentro del contenido (editor) bajan a H2.
    $content = $post->content ? preg_replace('/<(\/?)h1(\b[^>]*)>/i', '<$1h2$2>', $post->content) : null;

    // Autor y fechas, visibles y en el schema BlogPosting. El autor enlaza al equipo en Nosotros.
    $authorUrl = route('about') . '#equipo';
    $initials  = collect(preg_split('/\s+/', trim($post->author_name)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $updated   = $post->updated_at && $post->updated_at->toDateString() > $post->published_at->toDateString() ? $post->updated_at : null;
    $mono      = "font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-[#8C4F43]";

    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $seoDesc,
        'image' => url($seoImage),
        'datePublished' => $post->published_at->toIso8601String(),
        'dateModified' => ($post->updated_at ?? $post->published_at)->toIso8601String(),
        'inLanguage' => 'es',
        'mainEntityOfPage' => route('blog.show', $post->slug),
        'author' => ['@type' => 'Person', 'name' => $post->author_name, 'url' => $authorUrl],
        'publisher' => ['@type' => 'Organization', '@id' => 'https://www.otium.com.bo/#org', 'name' => 'Otium', 'logo' => ['@type' => 'ImageObject', 'url' => url('/images/logo-otium.svg')]],
    ];
    if ($post->category) {
        $articleSchema['articleSection'] = $post->category->name;
    }
@endphp
<x-layout :title="$seoTitle" :description="$seoDesc" :ogImage="$seoImage">
    @push('meta')
        <x-json-ld :data="$articleSchema" />
    @endpush

    {{-- Encabezado del artículo con la estética del inicio (paginas_muestra/Articulo_encabezado.html):
         ruta, título, autor y fechas, y la imagen debajo. Reemplaza la foto de fondo con velo. --}}
    <section class="relative pt-32 md:pt-40 pb-10 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
        <div class="relative container-2026 max-w-[960px]">
            <nav aria-label="{{ __('Ruta') }}" class="{{ $mono }} text-[12px] text-[#6b6767]">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
                <span aria-hidden="true" class="mx-1.5">/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-primary transition-colors">{{ __('Blog') }}</a>
                @if ($post->category)
                    <span aria-hidden="true" class="mx-1.5">/</span>
                    <a href="{{ route('blog.index', ['categoria' => $post->category->slug]) }}" class="hover:text-primary transition-colors">{{ $post->category->name }}</a>
                @endif
            </nav>
            <h1 class="mt-6 text-[clamp(32px,4vw,50px)] font-medium leading-[1.12] text-[#151515] text-balance">{{ $post->title }}</h1>
            <div class="mt-6 flex items-center gap-x-3 gap-y-1 flex-wrap text-[14px] text-[#424242]">
                @if ($post->author_avatar)
                    <img src="{{ $post->author_avatar_url }}" alt="" width="32" height="32" class="w-8 h-8 rounded-full object-cover">
                @else
                    <span class="w-8 h-8 grid place-items-center rounded-full bg-primary text-white text-[13px] font-bold" aria-hidden="true">{{ $initials }}</span>
                @endif
                <a href="{{ $authorUrl }}" rel="author" class="font-bold text-[#151515] hover:text-primary transition-colors">{{ $post->author_name }}</a>
                <span aria-hidden="true">·</span>
                <span>{{ __('Publicado el') }} <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale('es')->isoFormat('D MMM YYYY') }}</time></span>
                @if ($updated)
                    <span aria-hidden="true">·</span>
                    <span>{{ __('Actualizado el') }} <time datetime="{{ $updated->toDateString() }}">{{ $updated->locale('es')->isoFormat('D MMM YYYY') }}</time></span>
                @endif
                <span aria-hidden="true">·</span>
                <span>{{ $post->reading_time }} {{ __('min de lectura') }}</span>
            </div>
            @if ($post->image)
                <figure class="mt-8">
                    <img src="{{ $post->image_url }}" alt="" width="1600" height="900" fetchpriority="high" class="w-full aspect-video object-cover block rounded-lg border border-[#DCDCDC]">
                </figure>
            @endif
        </div>
    </section>

    {{-- Contenido principal --}}
    {{-- Contenido principal --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-3xl mx-auto">

                {{-- Excerpt / intro --}}
                @if($post->excerpt)
                    <p class="text-xl text-gray-600 font-light leading-relaxed mb-10 border-l-4 border-primary pl-6">
                        {{ $post->excerpt }}
                    </p>
                @endif

                {{-- Documento embebido --}}
                @if($post->document_path)
                    <div class="mb-10 rounded-xl overflow-hidden border border-gray-200">
                        <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b border-gray-200">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14,2H6A2,2,0,0,0,4,4V20a2,2,0,0,0,2,2H18a2,2,0,0,0,2-2V8ZM18,20H6V4h7V9h5Z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-700">Documento adjunto</span>
                            </div>
                            <a href="{{ $post->document_url }}" target="_blank" rel="noopener" download
                               class="text-xs text-primary hover:underline font-medium">
                                Descargar ↓
                            </a>
                        </div>
                        <iframe src="{{ $post->document_url }}"
                                class="w-full border-0 block"
                                style="height: 70vh;"
                                title="Documento adjunto">
                        </iframe>
                    </div>
                @endif

                {{-- Contenido del artículo (HTML de Quill) --}}
                @if($post->content)
                <div class="prose prose-lg max-w-none
                            prose-headings:text-gray-900 prose-headings:font-bold
                            prose-p:text-gray-700 prose-p:leading-relaxed
                            prose-a:text-primary prose-a:no-underline hover:prose-a:underline
                            prose-strong:text-gray-900
                            prose-blockquote:border-primary prose-blockquote:text-gray-600
                            prose-code:text-primary prose-code:bg-gray-50 prose-code:rounded prose-code:px-1
                            prose-img:rounded-xl prose-img:shadow-md
                            prose-ul:text-gray-700 prose-ol:text-gray-700">
                    {!! $content !!}
                </div>
                @endif

                {{-- Tags --}}
                @if($post->tags->isNotEmpty())
                    <div class="flex items-center gap-2 flex-wrap mt-12 pt-8 border-t border-gray-100">
                        <span class="text-sm text-gray-500 font-medium">{{ __('Etiquetas:') }}</span>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}"
                               class="px-3 py-1 bg-gray-100 hover:bg-primary hover:text-white text-gray-600 text-sm rounded-full transition-colors">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Autor (solo si hay info real) --}}
                @if($post->user_id || $post->guest_author)
                <div class="mt-10 p-6 bg-gray-50 rounded-2xl">
                    <div class="flex items-start gap-5">
                        {{-- Avatar --}}
                        @if($post->author_avatar)
                            <img src="{{ $post->author_avatar_url }}" alt="{{ $post->author_name }}" width="64" height="64" loading="lazy"
                                 class="w-16 h-16 rounded-full object-cover shrink-0 shadow">
                        @else
                            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-2xl font-bold text-primary shrink-0">
                                {{ strtoupper(substr($post->author_name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 text-base">{{ $post->author_name }}</p>
                            @if($post->author_job_title)
                                <p class="text-sm text-primary font-medium mb-2">{{ $post->author_job_title }}</p>
                            @endif
                            @if($post->author_bio)
                                <p class="text-sm text-gray-600 leading-relaxed mb-3">{{ $post->author_bio }}</p>
                            @endif

                            {{-- Redes sociales (solo si es usuario del sistema) --}}
                            @if($post->author_linkedin || $post->author_twitter)
                                <div class="flex items-center gap-3">
                                    @if($post->author_linkedin)
                                        <a href="{{ $post->author_linkedin }}" target="_blank" rel="noopener"
                                           class="text-gray-400 hover:text-primary transition-colors">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    @if($post->author_twitter)
                                        <a href="{{ $post->author_twitter }}" target="_blank" rel="noopener"
                                           class="text-gray-400 hover:text-primary transition-colors">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                {{-- Volver al blog --}}
                <div class="mt-10">
                    <a href="{{ route('blog.index') }}"
                       class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-primary font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        {{ __('Volver al blog') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Posts relacionados --}}
    @if($related->isNotEmpty())
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">{{ __('Artículos relacionados') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($related as $relPost)
                    <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition hover:-translate-y-1 duration-300">
                        @if($relPost->image)
                            <a href="{{ route('blog.show', $relPost->slug) }}" class="block h-40 overflow-hidden">
                                <img src="{{ $relPost->image_url }}" alt="{{ $relPost->title }}" width="1600" height="900" loading="lazy"
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                            </a>
                        @else
                            <div class="h-40 bg-linear-to-br from-primary/10 to-accent/10"></div>
                        @endif
                        <div class="p-5">
                            <p class="text-xs text-primary font-bold mb-2">{{ $relPost->category?->name }}</p>
                            <h3 class="text-sm font-bold text-gray-900 leading-snug mb-2">
                                <a href="{{ route('blog.show', $relPost->slug) }}" class="hover:text-primary transition-colors">
                                    {{ $relPost->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-gray-400">{{ $relPost->published_at->locale('es')->isoFormat('D MMM YYYY') }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

</x-layout>
