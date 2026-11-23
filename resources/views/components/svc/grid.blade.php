{{-- Grilla con líneas finas (como el inicio) para <x-svc.card>. cols: columnas en escritorio (2, 3 o 4). --}}
@props(['cols' => 4])

@php
    $colClass = [2 => 'md:grid-cols-2', 3 => 'md:grid-cols-2 lg:grid-cols-3', 4 => 'md:grid-cols-2 lg:grid-cols-4'][$cols] ?? 'md:grid-cols-2 lg:grid-cols-4';
@endphp
<div {{ $attributes->merge(['class' => "grid grid-cols-1 {$colClass} gap-px bg-[#DCDCDC] border border-[#DCDCDC] rounded-lg overflow-hidden"]) }}>
    {{ $slot }}
</div>
