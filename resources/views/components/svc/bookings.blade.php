{{-- Calendario de Microsoft Bookings insertado para que se lea como parte de la página: sin marco, sin barra de
     desplazamiento propia y recortado arriba (logo y título de Bookings, que repiten el encabezado de la página) y abajo
     (pie gris de Microsoft). La página de Bookings tiene dos diseños según el ancho del iframe (medido el 10 dic. 2026):
     - desde 1024 px: dos columnas, fondo blanco de 1024 px; contenido de 1811 px; la tarjeta del servicio empieza en
       304 px y el botón "Reservar" termina en 1526 px. Se usa cuando el contenedor llega a 1024 px (pantallas ≥ 1064 px).
     - menos de 1024 px: una columna blanca de 420 px como máximo (más ancho deja franjas grises a los lados); contenido
       de 2240 px; tarjeta en 272 px, botón hasta 1942 px.
     El corte de abajo cae justo antes del pie gris de Microsoft (empieza en 1556 px en el diseño ancho y en 1965 px en
     el angosto), unos 25 px bajo el botón. Si Microsoft cambia su
     diseño, estos números son lo que hay que volver a medir.
     Bookings solo se deja insertar en páginas https (CSP "frame-ancestors https:"): en http://localhost Chrome lo
     bloquea ("rechazó la conexión"); en producción, con https, carga. --}}
@props(['title', 'lead' => null, 'frameTitle' => null, 'white' => true])

@php
    $bookings = 'https://bookings.cloud.microsoft/book/OTIUMReservas@otium.com.bo/';
@endphp
<section {{ $attributes->merge(['id' => 'reservar', 'class' => 'py-24 md:py-32 scroll-mt-24 ' . ($white ? 'bg-white' : 'bg-[#FAFAFA] border-y border-[#DCDCDC]')]) }}>
    <div class="container-2026">
        <x-svc.section-head :eyebrow="__('Horarios en línea')" :title="$title">{{ $lead }}</x-svc.section-head>
        <div class="mx-auto overflow-hidden max-w-[420px] h-[1701px] min-[1064px]:max-w-[1024px] min-[1064px]:h-[1264px]">
            {{-- ?ismsaljsauthenabled: el formato de la página que Microsoft permite insertar --}}
            <iframe src="{{ $bookings }}?ismsaljsauthenabled" title="{{ $frameTitle ?? __('Calendario de reservas de Otium') }}"
                loading="lazy" scrolling="no"
                class="block w-full border-0 h-[2250px] -mt-[260px] min-[1064px]:h-[1815px] min-[1064px]:-mt-[288px]"></iframe>
        </div>
        <p class="mt-6 text-center text-[14px] text-[#424242]">
            {{ __('Reservas con Microsoft Bookings.') }}
            {{ __('¿No ve el calendario?') }}
            <a href="{{ $bookings }}" target="_blank" rel="noopener" class="font-semibold text-primary underline underline-offset-4">{{ __('Ábralo en una pestaña nueva') }}</a>
        </p>
    </div>
</section>
