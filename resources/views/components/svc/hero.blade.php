{{-- Encabezado de página de servicio (estética del inicio): ruta, título (slot "title"), bajada, botones y tres
     diferenciales a la izquierda (botón principal: diagnóstico gratuito, salvo que se indique otro); a la derecha la animación del servicio (slot por defecto, normalmente <x-svc.cycle>). --}}
@props(['name', 'lead', 'diffs' => [], 'primaryHref' => null, 'primaryLabel' => null, 'primaryExternal' => false, 'secondaryHref' => null, 'secondaryLabel' => null, 'secondaryExternal' => false])

<section class="relative pt-32 md:pt-40 pb-16 md:pb-24 bg-white overflow-hidden">
    <div class="absolute top-0 right-0 -mr-24 -mt-24 w-[30rem] h-[30rem] bg-brand-light rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-0 left-0 -ml-24 -mt-24 w-[30rem] h-[30rem] bg-teal-100 rounded-full mix-blend-multiply blur-3xl opacity-70 pointer-events-none" aria-hidden="true"></div>

    <div class="relative container-2026 grid grid-cols-1 lg:grid-cols-[1.05fr_.95fr] gap-12 lg:gap-14 items-center">
        <div>
            <nav aria-label="{{ __('Ruta') }}" class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[12px] font-medium text-[#6b6767]">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Inicio') }}</a>
                <span aria-hidden="true" class="mx-1.5">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-primary transition-colors">{{ __('Servicios') }}</a>
                <span aria-hidden="true" class="mx-1.5">/</span>
                <span aria-current="page" class="text-[#151515]">{{ $name }}</span>
            </nav>
            <h1 class="mt-6 text-[clamp(38px,4.8vw,60px)] font-medium leading-[1.08] tracking-[-0.035em] text-[#151515] text-balance">{{ $title }}</h1>
            <p class="mt-6 max-w-[54ch] text-[18px] leading-[1.6] text-[#424242]">{{ $lead }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-svc.btn :href="$primaryHref ?? route('contact')" :external="$primaryExternal">{{ $primaryLabel ?? __('Agende su diagnóstico gratuito') }}</x-svc.btn>
                @if ($secondaryHref)
                    <x-svc.btn :href="$secondaryHref" variant="secondary" :external="$secondaryExternal">{{ $secondaryLabel }}</x-svc.btn>
                @endif
            </div>
            @if ($diffs)
                <ul class="mt-10 grid grid-cols-1 {{ count($diffs) === 2 ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }} gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden" aria-label="{{ __('Diferenciales principales') }}">
                    @foreach ($diffs as [$t, $d])
                        <li class="bg-white px-4 py-4">
                            <strong class="block text-[14px] font-semibold text-[#151515]">{{ $t }}</strong>
                            <span class="block mt-1 text-[13px] leading-snug text-[#4f5455]">{{ $d }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{ $slot }}
    </div>
</section>
