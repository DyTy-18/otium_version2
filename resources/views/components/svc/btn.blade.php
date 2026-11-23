{{-- Botón del sistema (mismo estilo que el inicio). variant: primary (rojo) | secondary (borde negro) | inverse (claro sobre fondo oscuro) --}}
@props(['href', 'variant' => 'primary', 'external' => false])

@php
    $variants = [
        'primary'   => 'bg-primary text-white hover:bg-[#962219]',
        'secondary' => 'bg-white text-[#151515] shadow-[inset_0_0_0_1px_#151515] hover:bg-[#F6F6F6]',
        'inverse'   => 'bg-brand-light text-[#151515] hover:bg-white',
    ];
@endphp
<a href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-[4px] text-[15px] font-semibold transition-colors duration-200 ' . $variants[$variant]]) }}>
    {{ $slot }}
</a>
