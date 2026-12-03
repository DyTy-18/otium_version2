{{-- Bloque de datos estructurados (schema.org). data: arreglo PHP; se codifica aquí para que comillas, tildes
     y "</script>" en los textos no rompan el JSON. --}}
@props(['data'])
<script type="application/ld+json">{!! json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}</script>
