{{-- Auditoría: una lupa recorre el documento, confirma cada partida y señala un hallazgo; al final, la conclusión. --}}
@php
    $rows = [[__('Saldos bancarios'), true], [__('Cuentas por cobrar'), true], [__('Inventarios'), false], [__('Activos fijos'), true], [__('Obligaciones fiscales'), true]];
@endphp
<x-svc.anim-frame :label="__('Revisión de partidas con un hallazgo señalado y una conclusión')" :title="__('Papeles de trabajo')" :tag="__('Gestión 2026')">
    <div class="relative">
        <ul class="grid gap-2">
            @foreach ($rows as $i => [$t, $ok])
                <li class="flex items-center gap-3 rounded-lg border px-3.5 py-2.5 {{ $ok ? 'border-[#EEEEEE]' : 'border-[#EEEEEE]' }}">
                    <span class="flex-1 text-[13px] text-[#424242]">{{ $t }}</span>
                    <span class="h-1.5 w-16 rounded-full bg-[#F3F3F3]"></span>
                    @if ($ok)
                        <span class="sa-pop w-6 h-6 grid place-items-center rounded-full bg-[#EEF7F8] text-[#1A7F4B]" style="--d: {{ round(.3 + $i * 1.575, 2) }}s"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg></span>
                    @else
                        <span class="sa-pop px-2 py-0.5 rounded bg-primary text-[10.5px] font-semibold text-white" style="--d: {{ round(.3 + $i * 1.575, 2) }}s">{{ __('Hallazgo') }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
        {{-- Lupa que recorre las partidas una vez: 4 filas de ~49px en 7 s; cada marca aparece cuando la lupa llega a su fila --}}
        <span class="sa-scan pointer-events-none absolute -left-1 -top-1 w-[calc(100%+8px)] h-11 rounded-lg border-2 border-primary/70 bg-primary/5" style="--scan: 196px; --scan-dur: 7s"></span>
    </div>
    <div class="sa-pop mt-4 rounded-lg bg-[#151515] px-4 py-3 text-white" style="--d: 7s">
        <span class="font-['IBM_Plex_Mono',ui-monospace,monospace] text-[11px] text-white/70">{{ __('Conclusión') }}</span>
        <p class="mt-0.5 text-[13.5px] font-medium">{{ __('Información razonable, con un hallazgo en inventarios.') }}</p>
    </div>
</x-svc.anim-frame>
