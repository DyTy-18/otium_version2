{{-- Servicios relacionados al final de cada página de servicio (reporte, punto 7.2). routes: nombres de ruta del catálogo. --}}
@props(['routes'])

@php
    $services = collect(config('services_catalog'))->keyBy('route')->only($routes)->sortBy(fn ($s) => array_search($s['route'], $routes));
@endphp
<section class="py-24 md:py-28 bg-white border-t border-[#DCDCDC]">
    <div class="container-2026">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[13px] font-medium text-[#8C4F43]">{{ __('Servicios relacionados') }}</p>
                <h2 class="mt-3 text-[clamp(28px,3vw,38px)] font-medium leading-[1.15] tracking-[-0.025em] text-[#151515]">{{ __('También puede necesitar') }}</h2>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-[15px] font-semibold text-[#151515] underline decoration-[#DCDCDC] underline-offset-4 hover:decoration-primary transition-[text-decoration-color] duration-200">{{ __('Ver catálogo completo') }} <span aria-hidden="true">→</span></a>
        </div>
        <ul class="mt-10 grid grid-cols-1 {{ $services->count() === 2 ? 'md:grid-cols-2' : 'md:grid-cols-3' }} gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden">
            @foreach ($services as $service)
                <li class="bg-white">
                    <a href="{{ lroute($service['route']) }}" class="group h-full flex flex-col p-7 lg:p-8 hover:bg-[#FFF8F5] transition-colors duration-200">
                        <span class="w-11 h-11 grid place-items-center rounded-lg bg-brand-light text-primary [&>svg]:w-5 [&>svg]:h-5" aria-hidden="true"><x-service-icon :name="$service['icon']" /></span>
                        <h3 class="mt-6 text-[20px] font-medium leading-snug tracking-[-0.01em] text-[#151515]">{{ __($service['name']) }}</h3>
                        <p class="mt-2.5 flex-1 text-[15px] leading-relaxed text-[#424242]">{{ __($service['desc']) }}</p>
                        <span class="mt-6 inline-flex items-center gap-1.5 text-[15px] font-semibold text-primary">
                            {{ __('Ver servicio') }} <span aria-hidden="true" class="transition-transform duration-200 ease-out group-hover:translate-x-1">→</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
