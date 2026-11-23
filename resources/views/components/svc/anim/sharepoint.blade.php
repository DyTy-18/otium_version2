{{-- SharePoint: archivos sueltos (correo, WhatsApp, escritorio) viajan y se ordenan en las carpetas de la empresa. --}}
@php
    $folders = [
        [__('Contabilidad'), [['factura_1045.pdf', '-120px', '-90px', '-14deg'], ['extracto_nov.pdf', '140px', '-60px', '10deg']]],
        [__('Tributario'), [['F-200_nov.pdf', '-150px', '40px', '8deg']]],
        [__('Personal'), [['contrato_AM.docx', '130px', '30px', '-12deg'], ['planilla_nov.xlsx', '-100px', '90px', '6deg']]],
        [__('Contratos'), [['poder_notarial.pdf', '150px', '100px', '-8deg']]],
    ];
    $k = 0;
@endphp
<x-svc.anim-frame :label="__('Archivos dispersos ordenados en las carpetas de SharePoint')" :title="__('SharePoint · Su empresa')" :tag="__('Microsoft 365')">
    <div class="grid grid-cols-2 gap-3">
        @foreach ($folders as [$folder, $files])
            <div class="rounded-lg border border-[#EEEEEE] bg-[#FAFAFA] p-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    <span class="text-[12.5px] font-semibold text-[#151515]">{{ $folder }}</span>
                </div>
                <ul class="mt-2.5 grid gap-1.5 min-h-[62px]">
                    @foreach ($files as [$name, $fx, $fy, $fr])
                        <li class="sa-fly flex items-center gap-1.5 rounded border border-[#EEEEEE] bg-white px-2 py-1.5 shadow-[0_4px_10px_-6px_rgb(0_0_0/.2)]" style="--fx: {{ $fx }}; --fy: {{ $fy }}; --fr: {{ $fr }}; --d: {{ .3 + $k++ * .55 }}s">
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#6b6767]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l5 5v13H7zM14 3v5h5"/></svg>
                            <span class="truncate font-['IBM_Plex_Mono',ui-monospace,monospace] text-[10.5px] text-[#424242]">{{ $name }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
    <div class="sa-pop mt-4 flex items-center justify-between rounded-lg bg-[#151515] px-4 py-3 text-white" style="--d: 4.2s">
        <span class="text-[13px] font-medium">{{ __('Todo en un solo lugar, con permisos') }}</span>
        <svg class="w-4 h-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
    </div>
</x-svc.anim-frame>
