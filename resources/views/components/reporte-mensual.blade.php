{{-- Reporte mensual a gerencia, interactivo (5_propuestas/Reporte_Interactivo_Servicios.html del reporte, punto 7.6).
     Empresa ficticia; los datos están en el arreglo DATA del script. Estilos con prefijo .ot- y script aislado, sin librerías.
     Adaptado a la estética del inicio: líneas finas, etiquetas monoespaciadas, rojo de Otium. --}}
<style>
    .ot-demo{--ot-red:#B3271A;--ot-teal:#1590A6;--ot-ink:#151515;--ot-gray:#424242;--ot-muted:#6b6767;--ot-line:#DCDCDC;--ot-soft:#FAFAFA;
        background:#fff;border:1px solid var(--ot-line);border-radius:8px;overflow:hidden;box-shadow:0 20px 40px -24px rgb(0 0 0/.25);color:var(--ot-ink)}
    .ot-demo .ot-mono{font-family:'IBM Plex Mono',ui-monospace,monospace;font-weight:500}
    .ot-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding:20px 24px;border-bottom:1px solid var(--ot-line);background:var(--ot-soft)}
    .ot-head h3{margin:0;font-size:17px;font-weight:600}.ot-head small{display:block;color:var(--ot-muted);font-size:13px;margin-top:3px}
    .ot-badge{font-size:11px;color:#8C4F43;background:#FFE5DA;border-radius:4px;padding:4px 8px;white-space:nowrap}
    .ot-months{display:flex;gap:6px;padding:16px 24px 0;flex-wrap:wrap}
    .ot-months button{font:inherit;font-size:13px;border:1px solid var(--ot-line);background:#fff;color:var(--ot-gray);border-radius:4px;padding:6px 11px;cursor:pointer;transition:border-color .2s ease-out,color .2s ease-out}
    .ot-months button:hover{border-color:var(--ot-ink)}
    .ot-months button[aria-pressed="true"]{border-color:var(--ot-ink);background:var(--ot-ink);color:#fff;font-weight:600}
    .ot-kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;margin:16px 24px;background:var(--ot-line);border:1px solid var(--ot-line);border-radius:8px;overflow:hidden}
    .ot-kpi{background:#fff;padding:12px 14px}
    .ot-kpi label{display:block;font-size:11px;color:var(--ot-muted)}
    .ot-kpi b{display:block;font-size:20px;font-weight:500;margin-top:4px;font-variant-numeric:tabular-nums;letter-spacing:-.01em}
    .ot-kpi span{font-size:12px;color:var(--ot-gray);font-variant-numeric:tabular-nums}
    .ot-kpi span.up::before{content:"▲ ";color:#1A7F4B}.ot-kpi span.down::before{content:"▼ ";color:var(--ot-red)}
    .ot-chart{padding:4px 24px 0;position:relative}
    .ot-legend{display:flex;gap:16px;font-size:12.5px;color:var(--ot-gray);margin-bottom:6px;align-items:center}
    .ot-legend i{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:6px;vertical-align:-1px}
    .ot-legend .ot-tbl{margin-left:auto;font:inherit;font-size:12.5px;background:none;border:0;color:var(--ot-ink);cursor:pointer;text-decoration:underline;text-underline-offset:3px;padding:0}
    .ot-chart svg{width:100%;height:auto;display:block;overflow:visible}
    .ot-chart .bar{cursor:pointer;transition:opacity .15s ease-out}
    .ot-chart .bar:focus-visible{outline:2px solid var(--ot-red);outline-offset:2px}
    .ot-tip{position:absolute;pointer-events:none;background:#fff;border:1px solid var(--ot-line);border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.12);padding:10px 12px;font-size:12.5px;min-width:150px;opacity:0;transition:opacity .1s ease-out;z-index:3}
    .ot-tip .t{color:var(--ot-muted);margin-bottom:6px}.ot-tip .r{display:flex;align-items:center;gap:8px;margin-top:3px}
    .ot-tip .r i{width:12px;height:2px;display:inline-block}.ot-tip .r b{font-variant-numeric:tabular-nums;margin-left:auto}
    .ot-table{display:none;padding:0 24px;font-size:13px}.ot-table.on{display:block}
    .ot-table table{width:100%;border-collapse:collapse;font-variant-numeric:tabular-nums}
    .ot-table th,.ot-table td{padding:6px 4px;border-bottom:1px solid var(--ot-line);text-align:right}.ot-table th:first-child,.ot-table td:first-child{text-align:left}
    .ot-sim{margin:16px 24px 0;padding:14px 16px;background:var(--ot-soft);border:1px solid var(--ot-line);border-radius:8px;display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .ot-sim .full{grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;font-size:13px}
    .ot-sim .full b{font-size:13.5px;font-weight:600}.ot-sim .full button{font:inherit;font-size:12.5px;border:0;background:none;color:var(--ot-ink);text-decoration:underline;text-underline-offset:3px;cursor:pointer;padding:0}
    .ot-sim label{font-size:12.5px;color:var(--ot-gray);display:flex;justify-content:space-between}
    .ot-sim label output{color:var(--ot-ink);font-weight:600;font-variant-numeric:tabular-nums}
    .ot-sim input[type=range]{width:100%;accent-color:var(--ot-red);margin-top:6px}
    .ot-alerts{padding:14px 24px 0;display:grid;gap:8px}
    .ot-alert{display:flex;gap:10px;align-items:flex-start;font-size:13.5px;color:var(--ot-gray);line-height:1.45}
    .ot-alert svg{flex:none;width:16px;height:16px;margin-top:1px}
    .ot-alert b{color:var(--ot-ink);font-weight:600}
    .ot-foot{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px 24px 20px;margin-top:14px;border-top:1px solid var(--ot-line);font-size:12px;color:var(--ot-muted)}
    .ot-foot a{color:var(--ot-red);font-weight:600;text-decoration:none;font-size:14px;white-space:nowrap}
    .ot-foot a:hover{text-decoration:underline;text-underline-offset:3px}
    @media(max-width:560px){
        .ot-head,.ot-months,.ot-chart,.ot-table,.ot-alerts,.ot-foot{padding-left:16px;padding-right:16px}
        .ot-kpis{margin:16px;grid-template-columns:1fr 1fr}
        .ot-sim{margin:14px 16px 0;grid-template-columns:1fr}
        .ot-foot{flex-direction:column;align-items:flex-start}
    }
</style>

<div class="ot-demo" id="otDemo">
    <div class="ot-head">
        <div><h3>Reporte mensual a gerencia</h3><small>Distribuidora Andina S.R.L. · empresa de ejemplo · cifras en Bs</small></div>
        <span class="ot-badge ot-mono">Pruébelo</span>
    </div>
    <div class="ot-months" role="group" aria-label="Mes del reporte"></div>
    <div class="ot-kpis" aria-live="polite">
        <div class="ot-kpi"><label class="ot-mono">Ingresos</label><b data-k="ing">—</b><span data-d="ing"></span></div>
        <div class="ot-kpi"><label class="ot-mono">Utilidad neta</label><b data-k="net">—</b><span data-d="net"></span></div>
        <div class="ot-kpi"><label class="ot-mono">Margen neto</label><b data-k="mar">—</b><span data-d="mar"></span></div>
        <div class="ot-kpi"><label class="ot-mono">IVA + IT a pagar</label><b data-k="imp">—</b><span data-d="imp"></span></div>
    </div>
    <div class="ot-chart">
        <div class="ot-legend"><span><i style="background:#1590A6"></i>Ingresos</span><span><i style="background:#B3271A"></i>Gastos</span><button class="ot-tbl" type="button" aria-expanded="false">Ver tabla</button></div>
        <svg viewBox="0 0 560 190" role="img" aria-label="Ingresos y gastos por mes, en miles de bolivianos"></svg>
        <div class="ot-tip" role="status"></div>
    </div>
    <div class="ot-table"><table><thead><tr><th>Mes</th><th>Ingresos</th><th>Gastos</th><th>Utilidad neta</th><th>Margen</th></tr></thead><tbody></tbody></table></div>
    <div class="ot-sim">
        <div class="full"><b>Simule el mes seleccionado</b><button type="button" data-reset>Restablecer</button></div>
        <div><label for="otV">Ventas <output id="otVo">0 %</output></label><input id="otV" type="range" min="-20" max="20" step="1" value="0"></div>
        <div><label for="otG">Gastos <output id="otGo">0 %</output></label><input id="otG" type="range" min="-20" max="20" step="1" value="0"></div>
    </div>
    <div class="ot-alerts" aria-live="polite"></div>
    <div class="ot-foot">
        <span>Datos ficticios. Cálculo simplificado: IVA 13 % sobre la diferencia entre ventas y compras con factura, IT 3 % e IUE 25 % provisionado. No reemplaza la revisión de un contador.</span>
        <a href="{{ route('contact') }}">Quiero este reporte →</a>
    </div>
</div>

<script>
(() => {
    const root = document.getElementById('otDemo'); if (!root) return;
    // Empresa ficticia, miles de Bs
    const DATA = [
        { m: 'Jun', mes: 'junio',      ing: 812,  gas: 731, comp: 0.58 },
        { m: 'Jul', mes: 'julio',      ing: 846,  gas: 748, comp: 0.57 },
        { m: 'Ago', mes: 'agosto',     ing: 790,  gas: 716, comp: 0.59 },
        { m: 'Sep', mes: 'septiembre', ing: 905,  gas: 792, comp: 0.58 },
        { m: 'Oct', mes: 'octubre',    ing: 938,  gas: 815, comp: 0.57 },
        { m: 'Nov', mes: 'noviembre',  ing: 1012, gas: 871, comp: 0.58 }
    ];
    const NEXT = { junio: 'julio', julio: 'agosto', agosto: 'septiembre', septiembre: 'octubre', octubre: 'noviembre', noviembre: 'diciembre' };
    const ING = '#1590A6', GAS = '#B3271A';
    let sel = DATA.length - 1, sv = 0, sg = 0;
    const $ = s => root.querySelector(s);
    const fmtBs = k => 'Bs ' + (k >= 1000 ? (k / 1000).toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MM' : Math.round(k).toLocaleString('es-BO') + ' mil');
    const pct = x => x.toLocaleString('es-BO', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + ' %';

    function calc(d, v = 0, g = 0) {
        const ing = d.ing * (1 + v / 100), gas = d.gas * (1 + g / 100);
        const it = ing * 0.03;
        const iva = Math.max(0, (ing - gas * d.comp) * 0.13);
        const uai = ing - gas - it;              // utilidad antes de IUE
        const iue = Math.max(0, uai * 0.25);
        const net = uai - iue;
        return { ing, gas, net, mar: ing ? net / ing * 100 : 0, imp: iva + it };
    }

    // Meses
    const mBox = $('.ot-months');
    DATA.forEach((d, i) => {
        const b = document.createElement('button'); b.type = 'button'; b.textContent = d.m + ' 2026';
        b.addEventListener('click', () => { sel = i; reset(false); render(); });
        mBox.appendChild(b);
    });

    // Gráfico
    const svg = $('.ot-chart svg'), tip = $('.ot-tip'), NS = 'http://www.w3.org/2000/svg';
    const W = 560, H = 190, padL = 34, padB = 22, padT = 8, max = 1200;
    const el = (n, a) => { const e = document.createElementNS(NS, n); for (const k in a) e.setAttribute(k, a[k]); return e; };
    function drawChart() {
        svg.textContent = '';
        const y = v => padT + (H - padB - padT) * (1 - v / max);
        [0, 400, 800, 1200].forEach(t => {
            svg.appendChild(el('line', { x1: padL, x2: W, y1: y(t), y2: y(t), stroke: '#EEE', 'stroke-width': 1 }));
            const tx = el('text', { x: padL - 6, y: y(t) + 4, 'text-anchor': 'end', 'font-size': 10.5, fill: '#6b6767' }); tx.textContent = t ? t : '0'; svg.appendChild(tx);
        });
        const slot = (W - padL) / DATA.length, bw = Math.min(26, slot * 0.3);
        DATA.forEach((d, i) => {
            const c = i === sel ? calc(d, sv, sg) : calc(d);
            const cx = padL + slot * i + slot / 2;
            const g = el('g', { class: 'bar', tabindex: 0, role: 'button', 'aria-label': `${d.mes}: ingresos ${Math.round(c.ing)} mil, gastos ${Math.round(c.gas)} mil` });
            g.style.opacity = i === sel ? 1 : .38;
            g.appendChild(el('rect', { x: cx - slot / 2, y: padT, width: slot, height: H - padB - padT, fill: 'transparent' }));
            [[c.ing, ING, -bw - 1], [c.gas, GAS, 1]].forEach(([v, col, off]) => {
                const top = y(Math.min(v, max)), h = (H - padB) - top;
                g.appendChild(el('path', { d: `M${cx + off},${H - padB} v${-(h - 4)} q0,-4 4,-4 h${bw - 8} q4,0 4,4 v${h - 4} z`, fill: col }));
            });
            const lb = el('text', { x: cx, y: H - 6, 'text-anchor': 'middle', 'font-size': 11, fill: i === sel ? '#151515' : '#6b6767', 'font-weight': i === sel ? 700 : 400 });
            lb.textContent = d.m; g.appendChild(lb);
            const show = () => {
                tip.textContent = '';
                const t = document.createElement('div'); t.className = 't'; t.textContent = d.mes.charAt(0).toUpperCase() + d.mes.slice(1) + ' 2026 · miles de Bs'; tip.appendChild(t);
                [['Ingresos', c.ing, ING], ['Gastos', c.gas, GAS], ['Utilidad neta', c.net, '#151515']].forEach(([n, v, col]) => {
                    const r = document.createElement('div'); r.className = 'r';
                    const k = document.createElement('i'); k.style.background = col; r.appendChild(k);
                    r.appendChild(document.createTextNode(n));
                    const b = document.createElement('b'); b.textContent = Math.round(v).toLocaleString('es-BO'); r.appendChild(b); tip.appendChild(r);
                });
                const box = svg.getBoundingClientRect(), wrap = root.querySelector('.ot-chart').getBoundingClientRect();
                const px = (cx / W) * box.width + (box.left - wrap.left);
                tip.style.left = Math.min(Math.max(8, px - 80), wrap.width - 175) + 'px';
                tip.style.top = '26px'; tip.style.opacity = 1;
                g.style.opacity = 1;
            };
            const hide = () => { tip.style.opacity = 0; g.style.opacity = i === sel ? 1 : .38; };
            g.addEventListener('pointerenter', show); g.addEventListener('focus', show);
            g.addEventListener('pointerleave', hide); g.addEventListener('blur', hide);
            g.addEventListener('click', () => { sel = i; reset(false); render(); });
            g.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); sel = i; reset(false); render(); } });
            svg.appendChild(g);
        });
    }

    function setDelta(key, cur, prev, isPct) {
        const s = root.querySelector(`[data-d="${key}"]`);
        if (prev == null) { s.textContent = ''; s.className = ''; return; }
        const abs = isPct === 'bs';
        const diff = (isPct === true || abs) ? cur - prev : (prev ? (cur - prev) / Math.abs(prev) * 100 : 0);
        s.className = diff >= 0.05 ? 'up' : diff <= -0.05 ? 'down' : '';
        const txt = abs ? fmtBs(Math.abs(diff)) : isPct === true ? Math.abs(diff).toLocaleString('es-BO', { maximumFractionDigits: 1 }) + ' pp' : pct(Math.abs(diff));
        s.textContent = txt + ' vs. mes ant.';
    }

    function render() {
        [...mBox.children].forEach((b, i) => b.setAttribute('aria-pressed', i === sel));
        const d = DATA[sel], c = calc(d, sv, sg), p = sel ? calc(DATA[sel - 1]) : null;
        root.querySelector('[data-k="ing"]').textContent = fmtBs(c.ing);
        root.querySelector('[data-k="net"]').textContent = fmtBs(c.net);
        root.querySelector('[data-k="mar"]').textContent = pct(c.mar);
        root.querySelector('[data-k="imp"]').textContent = fmtBs(c.imp);
        setDelta('ing', c.ing, p && p.ing); setDelta('net', c.net, p && p.net, 'bs');
        setDelta('mar', c.mar, p && p.mar, true); setDelta('imp', c.imp, p && p.imp);
        drawChart(); drawTable(); drawAlerts(d, c, p);
    }

    function drawTable() {
        const tb = root.querySelector('.ot-table tbody'); tb.textContent = '';
        DATA.forEach((d, i) => {
            const c = i === sel ? calc(d, sv, sg) : calc(d), tr = document.createElement('tr');
            [d.m + ' 2026', Math.round(c.ing).toLocaleString('es-BO'), Math.round(c.gas).toLocaleString('es-BO'), Math.round(c.net).toLocaleString('es-BO'), pct(c.mar)]
                .forEach(v => { const td = document.createElement('td'); td.textContent = v; tr.appendChild(td); });
            tb.appendChild(tr);
        });
    }

    const ICON = {
        info: '<svg viewBox="0 0 24 24" fill="none" stroke="#1590A6" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
        warn: '<svg viewBox="0 0 24 24" fill="none" stroke="#B26A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4 2.5 20h19L12 4Z"/><path d="M12 10v4M12 17h.01"/></svg>',
        ok:   '<svg viewBox="0 0 24 24" fill="none" stroke="#1A7F4B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>'
    };
    function alertRow(kind, strong, rest) {
        const row = document.createElement('div'); row.className = 'ot-alert';
        row.insertAdjacentHTML('afterbegin', ICON[kind]);
        const t = document.createElement('div'); const b = document.createElement('b'); b.textContent = strong;
        t.appendChild(b); t.appendChild(document.createTextNode(' ' + rest)); row.appendChild(t); return row;
    }
    function drawAlerts(d, c, p) {
        const box = root.querySelector('.ot-alerts'); box.textContent = '';
        box.appendChild(alertRow('info', 'Vencimiento:', `IVA e IT de ${d.mes} se declaran entre el 13 y el 22 de ${NEXT[d.mes]}, según la terminación de su NIT.`));
        if (c.mar < 8) box.appendChild(alertRow('warn', 'Margen bajo:', `el margen neto de ${pct(c.mar)} está por debajo del 8 %. Conviene revisar precios y gastos fijos.`));
        else if (p && c.gas / c.ing > p.gas / p.ing + 0.01) box.appendChild(alertRow('warn', 'Gastos al alza:', 'los gastos crecieron más rápido que las ventas respecto al mes anterior.'));
        else box.appendChild(alertRow('ok', 'Mes en orden:', `margen neto de ${pct(c.mar)} y gastos controlados frente a las ventas.`));
    }

    // Simulador
    const v = $('#otV'), g = $('#otG'), vo = $('#otVo'), go = $('#otGo');
    const sign = n => (n > 0 ? '+' : '') + n + ' %';
    function reset(rerender = true) { sv = sg = 0; v.value = g.value = 0; vo.textContent = go.textContent = '0 %'; if (rerender) render(); }
    v.addEventListener('input', () => { sv = +v.value; vo.textContent = sign(sv); render(); });
    g.addEventListener('input', () => { sg = +g.value; go.textContent = sign(sg); render(); });
    $('[data-reset]').addEventListener('click', () => reset());

    // Tabla
    const tbtn = $('.ot-tbl'), tbl = $('.ot-table');
    tbtn.addEventListener('click', () => { const on = tbl.classList.toggle('on'); tbtn.setAttribute('aria-expanded', on); tbtn.textContent = on ? 'Ocultar tabla' : 'Ver tabla'; });

    render();
})();
</script>
