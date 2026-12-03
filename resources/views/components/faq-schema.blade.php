{{-- FAQPage con las mismas preguntas y respuestas visibles de la página. items: [[pregunta, respuesta], ...].
     Va al <head> por el stack "meta" del layout. --}}
@props(['items'])
@php
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($items)->map(fn ($item) => [
            '@type' => 'Question',
            'name' => $item[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]],
        ])->values()->all(),
    ];
@endphp
@push('meta')
<x-json-ld :data="$faqSchema" />
@endpush
