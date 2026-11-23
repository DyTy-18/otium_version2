{{-- Logos de las herramientas con las que trabaja Otium (hero del inicio y Servicios). --}}
@props(['name'])
@php
    $logos = [
        'QuickBooks' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="12" fill="#2CA01C"/><path fill="#fff" d="M12.642 4.1335c.9554 0 1.7296.776 1.7296 1.7332v9.0667h1.6c1.614 0 2.9275-1.3156 2.9275-2.933 0-1.6173-1.3136-2.9333-2.9276-2.9333h-.6654V7.3334h.6654c2.5722 0 4.6577 2.0897 4.6577 4.667 0 2.5774-2.0855 4.6666-4.6577 4.6666H12.642zM7.9837 7.333h3.3291v12.533c-.9555 0-1.73-.7759-1.73-1.7332V9.0662H7.9837c-1.6146 0-2.9277 1.316-2.9277 2.9334 0 1.6175 1.3131 2.9333 2.9277 2.9333h.6654v1.7332h-.6654c-2.5725 0-4.6577-2.0892-4.6577-4.6665 0-2.5771 2.0852-4.6666 4.6577-4.6666Z"/></svg>',
        'Odoo' => '<svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="22" fill="#714B67"/><circle cx="24" cy="24" r="10" fill="white"/><circle cx="24" cy="24" r="5" fill="#714B67"/></svg>',
        'Microsoft 365' => '<svg viewBox="0 0 23 23" fill="none"><rect x="1" y="1" width="10" height="10" fill="#F25022"/><rect x="12" y="1" width="10" height="10" fill="#7FBA00"/><rect x="1" y="12" width="10" height="10" fill="#00A4EF"/><rect x="12" y="12" width="10" height="10" fill="#FFB900"/></svg>',
        'Excel' => '<svg viewBox="0 0 48 48" fill="none"><rect x="14" y="6" width="28" height="36" rx="3" fill="#21A366"/><rect x="28" y="6" width="14" height="12" fill="#33C481"/><rect x="28" y="18" width="14" height="12" fill="#107C41"/><rect x="28" y="30" width="14" height="12" fill="#185C37"/><rect x="6" y="13" width="22" height="22" rx="3" fill="#107C41"/><path d="M11.5 18.5h3.6l2.4 4.3 2.5-4.3h3.4l-4.1 6.6 4.2 6.4h-3.6l-2.5-4.3-2.5 4.3h-3.5l4.2-6.4z" fill="#fff" transform="translate(0 -1.5)"/></svg>',
        'SharePoint' => '<svg viewBox="0 0 48 48" fill="none"><circle cx="30" cy="18" r="12" fill="#0364B8"/><circle cx="18" cy="28" r="10" fill="#0078D4"/><circle cx="10" cy="36" r="8" fill="#1490DF"/><rect x="10" y="28" width="28" height="14" rx="2" fill="#1490DF"/></svg>',
        'Power BI' => '<svg viewBox="0 0 48 48" fill="none"><rect x="6" y="28" width="8" height="14" rx="2" fill="#F2C811"/><rect x="18" y="20" width="8" height="22" rx="2" fill="#F2C811"/><rect x="30" y="10" width="8" height="32" rx="2" fill="#F2C811"/></svg>',
    ];
@endphp
{!! $logos[$name] ?? '' !!}
