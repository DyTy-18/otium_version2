<x-layout
    title="Consultorio contable y tributario | Otium"
    description="Consulta con un especialista de Otium sobre un problema contable, tributario o laboral puntual. Diagnóstico en la reunión e informe escrito."
>
    @push('meta')
    <style>
.lp-consultorio{--otium-red: #B42E25;
      --otium-salmon: #C38273;
      --otium-cream: #FEE5DA;
      --otium-teal: #54BAC7;
      --otium-ink: #000000;
      --otium-gray: #575757;
      --otium-line: #B6B6B7;
      --otium-soft: #F6F6F6;
      --otium-white: #FFFFFF;
      --shadow: 0 18px 40px rgba(31,22,23,.08);
      --radius-xl: 24px;
      --radius-lg: 18px;
      --radius-md: 14px;
      --container: 1180px;}
.lp-consultorio *{box-sizing: border-box;}
.lp-consultorio{scroll-behavior: smooth; scroll-padding-top: 84px;}
.lp-consultorio{margin: 0;
      font-family:inherit;
      color: var(--otium-ink);
      background:
        radial-gradient(circle at top right, rgba(88,184,198,.11), transparent 24%),
        radial-gradient(circle at top left, rgba(197,45,33,.055), transparent 25%),
        linear-gradient(180deg, #fbf9f8 0%, #f7f4f2 100%);
      line-height: 1.5;}
.lp-consultorio h1, .lp-consultorio h2, .lp-consultorio h3, .lp-consultorio h4, .lp-consultorio h5{font-family:inherit;
      margin: 0 0 .5rem 0;
      letter-spacing: -0.02em;}
.lp-consultorio p{margin: 0 0 1rem 0;}
.lp-consultorio a{color: inherit; text-decoration: none;}
.lp-consultorio .container{width: min(var(--container), calc(100% - 40px)); margin: 0 auto;}
.lp-consultorio .topbar{position: sticky; top: 0; z-index: 100; backdrop-filter: blur(12px); background: rgba(251,249,248,.9); border-bottom: 1px solid rgba(31,22,23,.08);}
.lp-consultorio .topbar-inner{display:flex; align-items:center; justify-content:space-between; gap:20px; padding:14px 0;}
.lp-consultorio .brand{display:flex; align-items:center; gap:16px; min-width:0;}
.lp-consultorio .brand img{height:34px; width:auto; display:block;}
.lp-consultorio .brand-copy{min-width:0;}
.lp-consultorio .brand-label{font-size:12px; text-transform:uppercase; letter-spacing:.12em; color:var(--otium-red); font-weight:700;}
.lp-consultorio .brand-title{font-size:15px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;}
.lp-consultorio .nav{display:flex; flex-wrap:wrap; gap:8px; justify-content:flex-end;}
.lp-consultorio .nav a{font-size:13px; font-weight:600; color:var(--otium-gray); padding:9px 11px; border-radius:999px; transition:.2s ease;}
.lp-consultorio .nav a:hover{background:rgba(197,45,33,.08); color:var(--otium-red);}
.lp-consultorio .card{background:rgba(255,255,255,.93); border:1px solid rgba(31,22,23,.08); border-radius:var(--radius-xl); box-shadow:var(--shadow);}
.lp-consultorio .hero{padding:46px 0 30px;}
.lp-consultorio .hero-grid{display:grid; grid-template-columns:1.12fr .88fr; gap:28px; align-items:stretch;}
.lp-consultorio .hero-main{padding:38px; position:relative; overflow:hidden;}
.lp-consultorio .hero-main::after{content:''; position:absolute; width:240px; height:240px; border-radius:50%; right:-90px; bottom:-115px; background:radial-gradient(circle,rgba(88,184,198,.18),rgba(88,184,198,0));}
.lp-consultorio .kicker{display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border-radius:999px; background:rgba(197,45,33,.08); color:var(--otium-red); font-size:12px; text-transform:uppercase; letter-spacing:.12em; font-weight:700; margin-bottom:18px;}
.lp-consultorio .hero h1{font-size:clamp(38px,5vw,62px); line-height:1.02; margin-bottom:18px; max-width:830px;}
.lp-consultorio .hero h1 span{color:var(--otium-red);}
.lp-consultorio .hero .lead{font-size:20px; line-height:1.45; color:#443D3E; max-width:790px;}
.lp-consultorio .hero-actions{display:flex; flex-wrap:wrap; gap:14px; margin-top:26px; position:relative; z-index:1;}
.lp-consultorio .btn{display:inline-flex; align-items:center; justify-content:center; gap:10px; padding:14px 18px; border-radius:14px; font-weight:700; font-size:15px; transition:.2s ease; border:0; cursor:pointer;}
.lp-consultorio .btn-primary{background:var(--otium-ink); color:white;}
.lp-consultorio .btn-primary:hover{transform:translateY(-1px); background:#0d090a;}
.lp-consultorio .btn-secondary{background:rgba(88,184,198,.12); color:#175864;}
.lp-consultorio .btn-wa{background:var(--otium-ink); color:white;}
.lp-consultorio .btn-wa:hover{transform:translateY(-1px); background:#0d090a;}
.lp-consultorio .btn-secondary:hover{transform:translateY(-1px); background:rgba(88,184,198,.19);}
.lp-consultorio .btn:focus-visible, .lp-consultorio summary:focus-visible{outline:3px solid var(--otium-teal); outline-offset:2px;}
.lp-consultorio .color-strip{display:grid; grid-template-columns:repeat(4,1fr); border-radius:999px; overflow:hidden; width:min(390px,100%); height:14px; margin-top:26px;}
.lp-consultorio .c1{background:var(--otium-red);}
.lp-consultorio .c2{background:var(--otium-salmon);}
.lp-consultorio .c3{background:var(--otium-cream);}
.lp-consultorio .c4{background:var(--otium-teal);}
.lp-consultorio .topic-pills{display:flex; flex-wrap:wrap; gap:8px; margin-top:22px; position:relative; z-index:1;}
.lp-consultorio .topic-pill{font-size:12px; font-weight:700; padding:8px 11px; border:1px solid var(--otium-line); border-radius:999px; background:var(--otium-soft); color:var(--otium-gray);}
.lp-consultorio .hero-side{padding:26px; display:flex; flex-direction:column; gap:16px;}
.lp-consultorio .panel-kicker{font-size:11px; text-transform:uppercase; letter-spacing:.12em; font-weight:800; color:var(--otium-red);}
.lp-consultorio .price-row{display:flex; align-items:baseline; gap:10px; flex-wrap:wrap;}
.lp-consultorio .price-amount{font-family:inherit; font-size:46px; font-weight:800; letter-spacing:-.03em; line-height:1; font-variant-numeric:tabular-nums;}
.lp-consultorio .price-unit{font-size:15px; font-weight:700; color:var(--otium-gray);}
.lp-consultorio .price-list{display:grid; gap:0;}
.lp-consultorio .price-item{display:grid; grid-template-columns:38px 1fr; gap:12px; align-items:start; padding:11px 0; border-top:1px solid var(--otium-line);}
.lp-consultorio .price-item .n{width:36px; height:36px; display:grid; place-items:center; border-radius:12px; font-weight:800; font-size:13px; background:rgba(197,45,33,.09); color:var(--otium-red);}
.lp-consultorio .price-item:nth-child(even) .n{background:rgba(88,184,198,.14); color:#176675;}
.lp-consultorio .price-item strong{display:block; font-size:14px; margin-bottom:2px;}
.lp-consultorio .price-item span{color:var(--otium-gray); font-size:13px;}
.lp-consultorio .price-note{font-size:12.5px; color:var(--otium-gray); margin:0;}
.lp-consultorio .price-box{margin-top:22px; padding:18px 20px; background:white; border:1px solid var(--otium-line); border-left:4px solid var(--otium-red); border-radius:16px; display:grid; gap:6px;}
.lp-consultorio section.section{padding:38px 0;}
.lp-consultorio .section-head{display:flex; align-items:end; justify-content:space-between; gap:20px; margin-bottom:20px;}
.lp-consultorio .section-tag{font-size:12px; text-transform:uppercase; letter-spacing:.14em; color:var(--otium-red); font-weight:700; margin-bottom:8px;}
.lp-consultorio .section-head h2{font-size:clamp(30px,3.5vw,44px); margin:0 0 4px;}
.lp-consultorio .section-desc{max-width:720px; color:#4E4849; font-size:17px;}
.lp-consultorio .grid-3{display:grid; grid-template-columns:repeat(3,1fr); gap:18px;}
.lp-consultorio .mini-card{padding:22px; background:rgba(255,255,255,.9); border:1px solid rgba(31,22,23,.08); border-radius:20px; box-shadow:var(--shadow); display:flex; flex-direction:column;}
.lp-consultorio .mini-card h3{font-size:19px; margin-bottom:8px;}
.lp-consultorio .mini-card p{color:var(--otium-gray); margin-bottom:12px;}
.lp-consultorio .mini-card .q{margin-top:auto; padding-top:12px; border-top:1px solid var(--otium-line); color:#176675; font-weight:700; font-size:14px;}
.lp-consultorio .icon-chip{width:44px; height:44px; border-radius:14px; display:grid; place-items:center; margin-bottom:14px; font-weight:800; font-size:13px; background:rgba(197,45,33,.1); color:var(--otium-red);}
.lp-consultorio .mini-card:nth-child(3n+2) .icon-chip{background:rgba(198,132,116,.18); color:#8d5547;}
.lp-consultorio .mini-card:nth-child(3n) .icon-chip{background:rgba(88,184,198,.16); color:#176675;}
.lp-consultorio .process-wrap{padding:30px;}
.lp-consultorio .process-band{display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:22px;}
.lp-consultorio .pill{padding:9px 14px; border-radius:999px; font-size:13px; font-weight:700; background:var(--otium-soft); color:#4F4849; border:1px solid var(--otium-line);}
.lp-consultorio .process-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:14px; position:relative;}
.lp-consultorio .process-step{position:relative; padding:22px; border-radius:22px; background:white; border:1px solid var(--otium-line); min-height:220px; display:flex; flex-direction:column;}
.lp-consultorio .process-step::before{content:''; position:absolute; top:36px; right:-14px; width:14px; height:2px; background:linear-gradient(90deg,rgba(197,45,33,.45),rgba(88,184,198,.45));}
.lp-consultorio .process-step:last-child::before{display:none;}
.lp-consultorio .process-step:last-child{border-style:dashed; background:var(--otium-soft);}
.lp-consultorio .process-step .num{width:42px; height:42px; border-radius:14px; display:grid; place-items:center; font-weight:800; margin-bottom:16px;}
.lp-consultorio .process-step:nth-child(1) .num, .lp-consultorio .process-step:nth-child(3) .num{background:rgba(197,45,33,.1); color:var(--otium-red);}
.lp-consultorio .process-step:nth-child(2) .num{background:rgba(88,184,198,.14); color:#186272;}
.lp-consultorio .process-step:nth-child(4) .num{background:rgba(198,132,116,.17); color:#8d5547;}
.lp-consultorio .process-step h3{font-size:18px; margin-bottom:8px;}
.lp-consultorio .process-step p{color:var(--otium-gray); font-size:14px; margin-bottom:12px;}
.lp-consultorio .process-step .when{margin-top:auto; padding-top:10px; border-top:1px solid var(--otium-line); font-size:12.5px; font-weight:700; color:#4F4849;}
.lp-consultorio .process-note{margin-top:18px; padding:16px 18px; border-radius:16px; background:rgba(88,184,198,.10); border-left:4px solid var(--otium-teal); color:#28525A;}
.lp-consultorio .report-grid{display:grid; grid-template-columns:1fr 1fr; gap:18px; align-items:start;}
.lp-consultorio .toc{padding:26px;}
.lp-consultorio .toc-row{display:grid; grid-template-columns:44px 1fr; gap:14px; padding:14px 0; border-top:1px solid var(--otium-line);}
.lp-consultorio .toc-row:first-of-type{border-top:0; padding-top:4px;}
.lp-consultorio .toc-row .k{font-size:13px; font-weight:800; color:var(--otium-red); padding-top:2px;}
.lp-consultorio .toc-row h3{font-size:16px; margin-bottom:2px;}
.lp-consultorio .toc-row p{font-size:14px; color:var(--otium-gray); margin:0;}
.lp-consultorio .levels{display:flex; flex-wrap:wrap; gap:8px; margin-top:16px;}
.lp-consultorio .level{font-size:12px; font-weight:700; padding:7px 10px; border-radius:999px; border:1px solid var(--otium-line); background:white; color:#514A4B;}
.lp-consultorio .sheet-wrap{padding:26px; background:var(--otium-soft); border:1px solid var(--otium-line); border-radius:var(--radius-xl); display:flex; flex-direction:column; align-items:center; gap:12px;}
.lp-consultorio .sheet{width:100%; max-width:440px; aspect-ratio:210/297; background:#fff; color:#000; padding:26px; font-family:inherit; font-size:8px; line-height:1.45; display:flex; flex-direction:column; gap:9px; border:1px solid #E2E2E2; overflow:hidden;}
.lp-consultorio .sheet .top{display:flex; justify-content:space-between; align-items:center;}
.lp-consultorio .sheet .top img{height:16px;}
.lp-consultorio .sheet .top span{font-family:inherit; font-size:6.5px; letter-spacing:.14em; color:#575757;}
.lp-consultorio .sheet .lab{font-family:inherit; font-weight:700; font-size:6.5px; letter-spacing:.14em; color:#B42E25;}
.lp-consultorio .sheet .tt{font-family:inherit; font-weight:700; font-size:15px; line-height:1.15;}
.lp-consultorio .sheet .rule{width:34px; height:2px; background:#54BAC7;}
.lp-consultorio .sheet .meta{display:grid; grid-template-columns:repeat(4,1fr); border-top:1px solid #B6B6B7; border-bottom:1px solid #B6B6B7; padding:5px 0; gap:6px;}
.lp-consultorio .sheet .meta i, .lp-consultorio .sheet .kpi i{display:block; font-style:normal; font-size:5.5px; letter-spacing:.1em; color:#575757;}
.lp-consultorio .sheet .meta b{font-size:7px;}
.lp-consultorio .sheet .kpis{display:grid; grid-template-columns:repeat(3,1fr); gap:6px;}
.lp-consultorio .sheet .kpi{border:1px solid #B6B6B7; padding:5px 6px;}
.lp-consultorio .sheet .kpi b{font-size:12px;}
.lp-consultorio .sheet .kpi em{display:block; font-style:normal; font-size:6px; font-weight:700; color:#B42E25;}
.lp-consultorio .sheet .blk{border:1px solid #B6B6B7; border-top:2px solid #000; padding:6px 8px;}
.lp-consultorio .sheet .blk.rec{border-top-color:#54BAC7;}
.lp-consultorio .sheet .blk .lab{color:#000; margin-bottom:2px;}
.lp-consultorio .sheet .blk.rec .lab{color:#2E8E9B;}
.lp-consultorio .sheet h4{font-family:inherit; font-size:9.5px; margin:2px 0 0; display:flex; gap:5px; align-items:baseline; letter-spacing:0;}
.lp-consultorio .sheet h4 small{color:#B42E25; font-size:6.5px;}
.lp-consultorio .sheet .bar{height:5px; background:#F6F6F6;}
.lp-consultorio .sheet .bar.w8{width:92%;}
.lp-consultorio .sheet .bar.w6{width:70%;}
.lp-consultorio .sheet table{width:100%; border-collapse:collapse; font-size:6.5px;}
.lp-consultorio .sheet th{background:#000; color:#fff; text-align:left; padding:3px 5px; font-family:inherit; letter-spacing:.06em; font-weight:700; text-transform:none; border:0;}
.lp-consultorio .sheet td{padding:3px 5px; border:0;}
.lp-consultorio .sheet tr:nth-child(odd) td{background:#F6F6F6;}
.lp-consultorio .sheet .foot{margin-top:auto; border-top:1px solid #B6B6B7; padding-top:4px; display:flex; justify-content:space-between; font-size:5.5px; color:#575757;}
.lp-consultorio .caption{font-size:12.5px; color:var(--otium-gray); text-align:center; margin:0;}
.lp-consultorio .table-card{padding:8px 24px; overflow-x:auto;}
.lp-consultorio table.cmp{width:100%; min-width:600px; border-collapse:collapse; font-size:15px;}
.lp-consultorio .cmp th, .lp-consultorio .cmp td{text-align:left; padding:16px 12px; vertical-align:top;}
.lp-consultorio .cmp thead th{font-size:11px; text-transform:uppercase; letter-spacing:.12em; color:var(--otium-gray); border-bottom:1px solid var(--otium-line);}
.lp-consultorio .cmp thead th.us{color:var(--otium-red);}
.lp-consultorio .cmp tbody tr + tr th, .lp-consultorio .cmp tbody tr + tr td{border-top:1px solid var(--otium-line);}
.lp-consultorio .cmp tbody th{font-size:14px; color:var(--otium-gray); font-weight:700; width:22%;}
.lp-consultorio .cmp td.us{font-weight:700; background:rgba(254,229,218,.45);}
.lp-consultorio .resp-grid{display:grid; grid-template-columns:1fr 1fr; gap:18px;}
.lp-consultorio .resp-card{padding:24px;}
.lp-consultorio .resp-card.otium{border-top:5px solid var(--otium-red);}
.lp-consultorio .resp-card.client{border-top:5px solid var(--otium-teal);}
.lp-consultorio .check-list{display:grid; gap:10px; margin-top:14px;}
.lp-consultorio .check-item{display:grid; grid-template-columns:24px 1fr; gap:10px; color:#474142; font-size:14px;}
.lp-consultorio .check-item i{width:22px; height:22px; display:grid; place-items:center; border-radius:8px; font-style:normal; font-weight:800; background:rgba(197,45,33,.1); color:var(--otium-red);}
.lp-consultorio .client .check-item i{background:rgba(88,184,198,.14); color:#176675;}
.lp-consultorio .warning-card{padding:26px; background:linear-gradient(180deg,rgba(255,255,255,.95),rgba(247,244,242,.98));}
.lp-consultorio .badge-warning{display:inline-flex; padding:8px 12px; border-radius:999px; background:rgba(197,45,33,.1); color:var(--otium-red); font-size:11px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; margin-bottom:16px;}
.lp-consultorio .warning-card h2{font-size:clamp(24px,2.8vw,34px);}
.lp-consultorio .warning-card ul{padding-left:19px; margin:12px 0 0; color:#4C4647; columns:2; column-gap:34px;}
.lp-consultorio .warning-card li{break-inside:avoid; margin-bottom:8px;}
.lp-consultorio .treat{display:flex; flex-wrap:wrap; gap:9px; margin-top:20px; padding-top:18px; border-top:1px solid var(--otium-line);}
.lp-consultorio .treat-label{width:100%; font-size:11px; text-transform:uppercase; letter-spacing:.12em; font-weight:800; color:var(--otium-gray);}
.lp-consultorio .treat a{padding:9px 12px; border-radius:999px; border:1px solid var(--otium-line); background:white; font-size:13px; font-weight:700; color:#514A4B;}
.lp-consultorio .treat a:hover{border-color:var(--otium-red); color:var(--otium-red);}
.lp-consultorio .cta{padding:42px 0 30px;}
.lp-consultorio .cta-card{padding:36px; position:relative; overflow:hidden;}
.lp-consultorio .cta-card::after{content:''; position:absolute; inset:auto -40px -40px auto; width:230px; height:230px; border-radius:50%; background:radial-gradient(circle,rgba(88,184,198,.17),rgba(88,184,198,0)); pointer-events:none;}
.lp-consultorio .cta-grid{display:grid; grid-template-columns:1.05fr .95fr; gap:24px; align-items:start; position:relative; z-index:1;}
.lp-consultorio .cta h2{font-size:clamp(30px,3.5vw,46px); margin-bottom:10px;}
.lp-consultorio .cta p{color:#494344; font-size:17px; max-width:720px;}
.lp-consultorio .book-steps{list-style:none; margin:18px 0 0; padding:0; display:grid; gap:12px; counter-reset:b;}
.lp-consultorio .book-steps li{display:grid; grid-template-columns:32px 1fr; gap:12px; font-size:15px; color:#474142; counter-increment:b;}
.lp-consultorio .book-steps li::before{content:counter(b,decimal-leading-zero); width:32px; height:32px; border-radius:11px; background:rgba(197,45,33,.09); color:var(--otium-red); display:grid; place-items:center; font-weight:800; font-size:12px;}
.lp-consultorio .cta-panel{background:var(--otium-soft); border:1px solid var(--otium-line); border-radius:20px; padding:22px; display:flex; flex-direction:column; gap:14px;}
.lp-consultorio .cta-panel h3{font-size:18px; margin:0;}
.lp-consultorio .mods{display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px;}
.lp-consultorio .mod{background:white; border:1px solid var(--otium-line); border-radius:14px; padding:12px; font-size:13px; color:var(--otium-gray);}
.lp-consultorio .mod b{display:block; font-size:14px; color:var(--otium-ink);}
.lp-consultorio .variables{display:flex; flex-wrap:wrap; gap:8px;}
.lp-consultorio .variable{font-size:12px; font-weight:700; padding:8px 10px; background:white; border:1px solid var(--otium-line); border-radius:999px; color:var(--otium-gray);}
.lp-consultorio .contact{font-size:14px; color:var(--otium-gray); margin:0;}
.lp-consultorio .contact b{color:var(--otium-ink);}
.lp-consultorio .faq-grid{display:grid; gap:9px; max-width:880px;}
.lp-consultorio .faq-grid details{padding:15px 18px; background:#fff; border:1px solid rgba(31,22,23,.08); border-radius:14px;}
.lp-consultorio .faq-grid summary{font-weight:700; cursor:pointer; font-size:15px;}
.lp-consultorio .faq-grid details p{font-size:14px; color:var(--otium-gray); margin:10px 0 0; max-width:72ch;}
.lp-consultorio footer{padding:16px 0 36px; color:#766F70; font-size:13px;}
.lp-consultorio .footer-line{border-top:1px solid rgba(31,22,23,.08); padding-top:18px; display:flex; justify-content:space-between; gap:18px; flex-wrap:wrap;}
@media (max-width:1080px){.lp-consultorio .hero-grid, .lp-consultorio .report-grid, .lp-consultorio .cta-grid, .lp-consultorio .resp-grid{grid-template-columns:1fr;}
.lp-consultorio .process-grid{grid-template-columns:repeat(2,1fr);}
.lp-consultorio .process-step::before{display:none;}
.lp-consultorio .grid-3{grid-template-columns:repeat(2,1fr);}
.lp-consultorio .nav{display:none;}}
@media (max-width:720px){.lp-consultorio .container{width:min(var(--container),calc(100% - 24px));}
.lp-consultorio .hero-main, .lp-consultorio .hero-side, .lp-consultorio .process-wrap, .lp-consultorio .toc, .lp-consultorio .sheet-wrap, .lp-consultorio .resp-card, .lp-consultorio .warning-card, .lp-consultorio .cta-card{padding:22px;}
.lp-consultorio .process-grid, .lp-consultorio .grid-3, .lp-consultorio .mods{grid-template-columns:1fr;}
.lp-consultorio .process-step{min-height:0;}
.lp-consultorio .hero .lead{font-size:18px;}
.lp-consultorio .section-head{display:block;}
.lp-consultorio .brand-title{white-space:normal;}
.lp-consultorio .warning-card ul{columns:1;}
.lp-consultorio .sheet{padding:16px;}}
@media print{.lp-consultorio .topbar{position:static; backdrop-filter:none; background:white;}
.lp-consultorio .btn{display:none!important;}
.lp-consultorio{background:white;}
.lp-consultorio .card, .lp-consultorio .mini-card{box-shadow:none;}
.lp-consultorio section.section, .lp-consultorio .cta{page-break-inside:avoid;}}
@media (prefers-reduced-motion:reduce){.lp-consultorio{scroll-behavior:auto;}
.lp-consultorio *{transition:none!important;}}
.lp-consultorio [id]{scroll-margin-top:96px}
    </style>
    @endpush

    {{-- Contenido de la entrega 2026-11-20 (consultorio.html). Estático y solo en español; el CSS está aislado bajo .lp-consultorio. --}}
    <div class="lp-consultorio pt-24">
    @verbatim
    <section class="hero">
      <div class="container hero-grid">
        <article class="card hero-main">
          <div class="kicker">Otium | Consultorio</div>
          <h1>Una consulta. Un diagnóstico. <span>Un informe por escrito.</span></h1>
          <p class="lead">¿Tiene un problema contable, tributario, laboral o financiero puntual? Reúnase con un especialista de Otium, reciba el diagnóstico en la misma reunión y, en los días siguientes, un informe breve con la normativa que lo respalda y los pasos a seguir.</p>
          <div class="hero-actions">
            <a class="btn btn-wa" href="https://wa.me/59170654104?text=Hola%2C%20quiero%20agendar%20una%20consulta%20en%20el%20Consultorio%20Otium.%20Mi%20tema%20es%3A%20" target="_blank" rel="noopener"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15l-1.4 5.1 5.2-1.37A9.9 9.9 0 1 0 12.04 2Zm0 18.1a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.09.81.83-3.01-.2-.31a8.22 8.22 0 1 1 6.94 3.84Zm4.5-6.15c-.25-.12-1.47-.72-1.7-.8-.23-.09-.4-.13-.56.12-.17.25-.65.8-.79.97-.15.16-.29.18-.54.06a6.7 6.7 0 0 1-3.32-2.9c-.25-.43.25-.4.72-1.34.08-.16.04-.3-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48a.92.92 0 0 0-.66.31 2.79 2.79 0 0 0-.87 2.07 4.84 4.84 0 0 0 1.01 2.57 11.1 11.1 0 0 0 4.25 3.75c1.58.68 2.2.74 3 .62.48-.07 1.47-.6 1.68-1.18.2-.58.2-1.08.15-1.18-.06-.1-.23-.17-.48-.29Z"/></svg>Escríbanos por WhatsApp</a>
            <a class="btn btn-secondary" href="#informe">Ver qué incluye el informe</a>
          </div>
          <div class="topic-pills">
            <span class="topic-pill">Impuestos nacionales</span>
            <span class="topic-pill">Impuestos municipales</span>
            <span class="topic-pill">Contabilidad</span>
            <span class="topic-pill">Laboral</span>
            <span class="topic-pill">Decisiones financieras</span>
          </div>
          <div class="color-strip" aria-hidden="true"><span class="c1"></span><span class="c2"></span><span class="c3"></span><span class="c4"></span></div>
        </article>

        <aside class="card hero-side" aria-label="Qué incluye la consulta">
          <div>
            <div class="panel-kicker">Qué incluye la consulta</div>
            <h2 style="font-size:24px;margin-bottom:0">Una reunión y un informe, con tarifa fija.</h2>
          </div>
          <div class="price-list">
            <div class="price-item"><div class="n">01</div><div><strong>Reunión con un especialista</strong><span>De 30 a 60 minutos, presencial o por Microsoft Teams.</span></div></div>
            <div class="price-item"><div class="n">02</div><div><strong>Diagnóstico en la reunión</strong><span>Qué está pasando y qué opciones tiene.</span></div></div>
            <div class="price-item"><div class="n">03</div><div><strong>Informe de 2 a 3 páginas</strong><span>En PDF, hasta 3 días hábiles después de la reunión.</span></div></div>
            <div class="price-item"><div class="n">04</div><div><strong>Normativa y próximos pasos</strong><span>Recomendaciones ordenadas por prioridad.</span></div></div>
          </div>
          <p class="price-note">Sin costos sorpresa: si el caso requiere un trabajo mayor, se lo decimos y lo cotizamos aparte. Usted decide. <a href="#tarifa" style="color:var(--otium-red);font-weight:700">Ver tarifa →</a></p>
        </aside>
      </div>
    </section>

    <section class="section" id="casos">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="section-tag">Cuándo conviene</div>
            <h2>Para preguntas concretas que no pueden esperar a un servicio completo.</h2>
          </div>
          <p class="section-desc">Si su duda cabe en una frase, probablemente cabe en una consulta. Estos son los casos que más vemos.</p>
        </div>
        <div class="grid-3">
          <article class="mini-card"><div class="icon-chip">01</div><h3>Un impuesto subió y no sabe por qué</h3><p>La liquidación de la alcaldía o del SIN no se parece a la del año anterior.</p><div class="q">“¿Por qué me cobran tanto más?”</div></article>
          <article class="mini-card"><div class="icon-chip">02</div><h3>Recibió una notificación</h3><p>Una vista de cargo, un requerimiento o una observación con plazo para responder.</p><div class="q">“¿Qué me piden y cuánto tiempo tengo?”</div></article>
          <article class="mini-card"><div class="icon-chip">03</div><h3>Debe decidir algo con efecto tributario</h3><p>Comprar un inmueble a nombre personal o de la empresa, distribuir utilidades, cambiar de régimen.</p><div class="q">“¿Qué opción me conviene?”</div></article>
          <article class="mini-card"><div class="icon-chip">04</div><h3>Necesita una segunda opinión</h3><p>Sobre un cálculo, un ajuste o un criterio de su contador o de un tercero.</p><div class="q">“¿Esto está bien hecho?”</div></article>
          <article class="mini-card"><div class="icon-chip">05</div><h3>Un tema laboral puntual</h3><p>Finiquitos, aguinaldos, aportes o una contingencia con un trabajador.</p><div class="q">“¿Cuánto corresponde pagar?”</div></article>
          <article class="mini-card"><div class="icon-chip">06</div><h3>Una cifra que no cuadra</h3><p>Diferencias entre la contabilidad, los formularios y lo que ve en el banco.</p><div class="q">“¿De dónde sale esta diferencia?”</div></article>
        </div>
      </div>
    </section>

    <section class="section" id="proceso">
      <div class="container">
        <article class="card process-wrap">
          <div class="section-tag">Cómo funciona</div>
          <div class="section-head" style="margin-bottom:22px;">
            <div><h2>Agenda → Consulta → Informe → Tratamiento, solo si hace falta</h2></div>
            <p class="section-desc">Funciona como una consulta médica: escuchamos el caso, damos un diagnóstico y le dejamos la receta por escrito. Si hacen falta estudios más profundos, se lo decimos y los cotizamos aparte.</p>
          </div>
          <div class="process-band">
            <span class="pill">Un tema por consulta</span>
            <span class="pill">Atiende un especialista</span>
            <span class="pill">Respaldo normativo</span>
            <span class="pill">Sin compromiso posterior</span>
          </div>
          <div class="process-grid">
            <article class="process-step"><div class="num">01</div><h3>Agenda</h3><p>Nos escribe por WhatsApp con el tema de su consulta y coordinamos día, hora y modalidad. Le enviamos los datos de pago.</p><div class="when">Desde la web, en 2 minutos</div></article>
            <article class="process-step"><div class="num">02</div><h3>Consulta</h3><p>Revisamos con usted los documentos que traiga y le explicamos qué está pasando y qué opciones tiene.</p><div class="when">30 a 60 minutos</div></article>
            <article class="process-step"><div class="num">03</div><h3>Informe</h3><p>Recibe un informe de 2 a 3 páginas con el diagnóstico, la normativa aplicada y las recomendaciones.</p><div class="when">Hasta 3 días hábiles</div></article>
            <article class="process-step"><div class="num">04</div><h3>Tratamiento</h3><p>Si el caso requiere un estudio, una revisión o una auditoría, le enviamos una propuesta separada.</p><div class="when">Opcional, con precio aparte</div></article>
          </div>
          <div class="process-note"><strong>La consulta no lo compromete a contratar nada más.</strong> El informe dice con claridad qué se puede resolver ya y qué requiere un trabajo adicional.</div>
        </article>
      </div>
    </section>

    <section class="section" id="informe">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="section-tag">Entregable</div>
            <h2>Un informe breve, escrito para que se entienda sin ser contador.</h2>
          </div>
          <p class="section-desc">Un documento de 2 a 3 páginas que puede compartir con su gerencia o sus socios. La respuesta va al inicio; el sustento, después.</p>
        </div>
        <div class="report-grid">
          <article class="card toc">
            <div class="panel-kicker" style="margin-bottom:10px">Contenido del informe de consulta</div>
            <div class="toc-row"><span class="k">—</span><div><h3>Conclusión</h3><p>La respuesta a su pregunta en pocas líneas, al inicio del informe.</p></div></div>
            <div class="toc-row"><span class="k">01</span><div><h3>Antecedentes</h3><p>Los hechos del caso y los documentos revisados.</p></div></div>
            <div class="toc-row"><span class="k">02</span><div><h3>Problemas detectados</h3><p>Qué encontramos, por qué ocurre y qué tan seguro es cada hallazgo.</p></div></div>
            <div class="toc-row"><span class="k">03</span><div><h3>Normativa aplicada</h3><p>Leyes, decretos y resoluciones que respaldan el diagnóstico, con sus artículos.</p></div></div>
            <div class="toc-row"><span class="k">04</span><div><h3>Recomendaciones</h3><p>Alternativas ordenadas por prioridad, con sus riesgos y cuál sugerimos.</p></div></div>
            <div class="toc-row"><span class="k">05</span><div><h3>Próximos pasos</h3><p>Qué puede hacer ya, qué información falta y si conviene un servicio adicional.</p></div></div>
            <div class="levels" aria-label="Niveles de certeza de cada hallazgo"><span class="level">Confirmado</span><span class="level">Probable</span><span class="level">Por validar</span></div>
          </article>
          <div class="sheet-wrap">
            <div class="sheet" role="img" aria-label="Vista ilustrativa de la primera página de un informe de consulta">
              <div class="top"><img alt="" src="/images/logo-otium.svg"><span>INFORME DE CONSULTA · NOV. 2026</span></div>
              <span class="lab">INFORME DE CONSULTA</span>
              <div class="tt">Incremento del impuesto municipal al inmueble de la empresa</div>
              <div class="rule"></div>
              <div class="meta"><div><i>CLIENTE</i><b>Empresa S.R.L.</b></div><div><i>NIT</i><b>0000000000</b></div><div><i>FECHA</i><b>00/00/2026</b></div><div><i>ESTADO</i><b>Preliminar</b></div></div>
              <div class="kpis"><div class="kpi"><i>GESTIÓN 1</i><b>Bs 40.000</b><em>&nbsp;</em></div><div class="kpi"><i>GESTIÓN 2</i><b>Bs 52.000</b><em>▲ 30,0 %</em></div><div class="kpi"><i>GESTIÓN 3</i><b>Bs 60.000</b><em>▲ 15,4 %</em></div></div>
              <div class="blk"><div class="lab">CONCLUSIÓN</div>El incremento no parece un error de cálculo: al pasar a una empresa, el impuesto se calcula sobre el valor contable del inmueble y no sobre las tablas municipales.</div>
              <h4><small>02</small>Problemas detectados</h4>
              <div class="bar w8"></div><div class="bar w6"></div>
              <h4><small>03</small>Normativa aplicada</h4>
              <table><tr><th>NORMA</th><th>ART.</th><th>CÓMO APLICA</th></tr><tr><td>Ley Municipal 012/2011</td><td>7 y 8</td><td>Base imponible</td></tr><tr><td>Ley 2492</td><td>56</td><td>Compensación</td></tr></table>
              <div class="blk rec"><div class="lab">RECOMENDACIÓN</div>Revisar el registro inicial del inmueble antes del cierre de gestión.</div>
              <div class="foot"><span>OTIUM · Confidencial</span><span>Pág. 1/3</span></div>
            </div>
            <p class="caption">Ejemplo ilustrativo. Datos y cifras ficticios.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="diferencia">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="section-tag">Consulta o diagnóstico</div>
            <h2>Dos puertas de entrada, con propósitos distintos.</h2>
          </div>
          <p class="section-desc">El diagnóstico sin costo sigue disponible para conocer su empresa y proponerle un servicio. La consulta es para resolver un problema concreto, con una opinión profesional por escrito.</p>
        </div>
        <article class="card table-card">
          <table class="cmp">
            <thead><tr><th></th><th>Diagnóstico sin costo</th><th class="us">Consultorio Otium</th></tr></thead>
            <tbody>
              <tr><th>Para qué sirve</th><td>Conocer su empresa y recomendarle un servicio recurrente.</td><td class="us">Resolver o aclarar un problema puntual.</td></tr>
              <tr><th>Pregunta típica</th><td>“¿Qué servicio necesita mi empresa?”</td><td class="us">“¿Por qué me cobran esto y qué hago?”</td></tr>
              <tr><th>Qué recibe</th><td>Una propuesta de servicio.</td><td class="us">Diagnóstico en la reunión e informe escrito con normativa.</td></tr>
              <tr><th>Costo</th><td>Sin costo.</td><td class="us">Tarifa fija, con informe escrito incluido.</td></tr>
            </tbody>
          </table>
        </article>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="section-tag">Responsabilidades</div>
            <h2>Una buena consulta empieza con el caso bien planteado.</h2>
          </div>
          <p class="section-desc">Con la información correcta en la mesa, el diagnóstico puede ser más preciso y el informe más útil.</p>
        </div>
        <div class="resp-grid">
          <article class="card resp-card otium">
            <h3>Otium</h3>
            <div class="check-list">
              <div class="check-item"><i>✓</i><span>Asigna a un especialista para atender la consulta y firmar el informe.</span></div>
              <div class="check-item"><i>✓</i><span>Revisa los documentos presentados en la reunión.</span></div>
              <div class="check-item"><i>✓</i><span>Verifica la normativa aplicable antes de citarla.</span></div>
              <div class="check-item"><i>✓</i><span>Indica qué está confirmado y qué queda pendiente de validar.</span></div>
              <div class="check-item"><i>✓</i><span>Mantiene la confidencialidad de su caso y sus documentos.</span></div>
            </div>
          </article>
          <article class="card resp-card client">
            <h3>Su empresa</h3>
            <div class="check-list">
              <div class="check-item"><i>✓</i><span>Plantea un tema o problema concreto por consulta.</span></div>
              <div class="check-item"><i>✓</i><span>Trae liquidaciones, notificaciones, formularios o estados financieros relacionados.</span></div>
              <div class="check-item"><i>✓</i><span>Informa los plazos vigentes, si los hay.</span></div>
              <div class="check-item"><i>✓</i><span>Envía la información faltante que señale el informe.</span></div>
              <div class="check-item"><i>✓</i><span>Decide qué acciones tomar y si contrata un trabajo adicional.</span></div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="alcance">
      <div class="container">
        <article class="card warning-card">
          <div class="badge-warning">Cuando el caso requiere un trabajo adicional</div>
          <h2>Una consulta orienta. El tratamiento se cotiza aparte.</h2>
          <p>La consulta cubre un tema, los documentos presentados en la reunión, el diagnóstico verbal, el informe escrito y una aclaración posterior sobre el informe por correo o WhatsApp. Estos trabajos se evalúan y cotizan separadamente según el caso:</p>
          <ul>
            <li>Revisión integral de la contabilidad.</li>
            <li>Auditoría o dictámenes formales.</li>
            <li>Presentación de formularios o trámites.</li>
            <li>Recursos o descargos ante la Administración Tributaria.</li>
            <li>Reconstrucción de información o cálculos extensos.</li>
            <li>Representación legal.</li>
          </ul>
          <div class="treat">
            <span class="treat-label">Servicios a los que puede derivar la consulta</span>
            <a href="/">Gestión tributaria</a>
            <a href="/">Auditoría</a>
            <a href="/">Consultoría empresarial</a>
            <a href="/">Revalúo de activos fijos</a>
            <a href="/">Outsourcing contable</a>
            <a href="/">Administración laboral</a>
          </div>
        </article>
      </div>
    </section>

    <section class="cta" id="empezamos">
      <div class="container">
        <article class="card cta-card">
          <div class="cta-grid">
            <div>
              <div class="section-tag">Cómo empezamos</div>
              <h2>Traiga su pregunta. Llévese un diagnóstico y un plan por escrito.</h2>
              <ol class="book-steps">
                <li><span>Escríbanos por WhatsApp y cuéntenos el tema de su consulta.</span></li>
                <li><span>Coordinamos con usted la modalidad, el día y la hora.</span></li>
                <li><span>Pague por QR o transferencia con los datos que le llegan al correo. Con el pago, la consulta queda confirmada.</span></li>
                <li><span>Traiga a la reunión los documentos relacionados con el caso.</span></li>
              </ol>
              <div class="price-box" id="tarifa">
                <div class="panel-kicker">Tarifa</div>
                <div class="price-row"><span class="price-amount">Bs 500</span><span class="price-unit">consulta + informe escrito</span></div>
                <p class="price-note">Precio final con factura. Se paga por QR o transferencia al confirmar la reserva.</p>
              </div>
              <div class="hero-actions"><a class="btn btn-wa" href="https://wa.me/59170654104?text=Hola%2C%20quiero%20agendar%20una%20consulta%20en%20el%20Consultorio%20Otium.%20Mi%20tema%20es%3A%20" target="_blank" rel="noopener"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15l-1.4 5.1 5.2-1.37A9.9 9.9 0 1 0 12.04 2Zm0 18.1a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.09.81.83-3.01-.2-.31a8.22 8.22 0 1 1 6.94 3.84Zm4.5-6.15c-.25-.12-1.47-.72-1.7-.8-.23-.09-.4-.13-.56.12-.17.25-.65.8-.79.97-.15.16-.29.18-.54.06a6.7 6.7 0 0 1-3.32-2.9c-.25-.43.25-.4.72-1.34.08-.16.04-.3-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48a.92.92 0 0 0-.66.31 2.79 2.79 0 0 0-.87 2.07 4.84 4.84 0 0 0 1.01 2.57 11.1 11.1 0 0 0 4.25 3.75c1.58.68 2.2.74 3 .62.48-.07 1.47-.6 1.68-1.18.2-.58.2-1.08.15-1.18-.06-.1-.23-.17-.48-.29Z"/></svg>Agendar por WhatsApp</a><a class="btn btn-secondary" href="https://bookings.cloud.microsoft/book/OTIUMReservas@otium.com.bo/" target="_blank" rel="noopener">Ver horarios en línea</a></div>
            </div>
            <aside class="cta-panel">
              <h3>Modalidades</h3>
              <div class="mods">
                <div class="mod"><b>Presencial</b>La Paz · San Miguel</div>
                <div class="mod"><b>Presencial</b>Santa Cruz · Equipetrol</div>
                <div class="mod"><b>Virtual</b>Microsoft Teams</div>
              </div>
              <h3>Qué le pediremos por WhatsApp</h3>
              <div class="variables">
                <span class="variable">Nombre</span>
                <span class="variable">Empresa y NIT</span>
                <span class="variable">Ciudad</span>
                <span class="variable">Tema</span>
                <span class="variable">Plazo vigente, si existe</span>
              </div>
              <p class="contact">WhatsApp <b>+591 70654104</b> · Correo <b>info@otium.com.bo</b></p>
            </aside>
          </div>
        </article>
      </div>
    </section>

    <section class="section" id="faq">
      <div class="container">
        <div class="section-head"><div><div class="section-tag">Preguntas frecuentes</div><h2>Lo esencial antes de agendar.</h2></div></div>
        <div class="faq-grid">
          <details><summary>¿Quién me atiende?</summary><p>Un especialista de Otium con experiencia en el tema de su consulta. Es la misma persona que le da el diagnóstico y firma el informe.</p></details>
          <details><summary>¿Cómo pago?</summary><p>Al reservar le llegan por correo los datos para pagar por QR o transferencia. La consulta queda confirmada con el pago y recibe la factura correspondiente.</p></details>
          <details><summary>¿Puedo cambiar la fecha de mi consulta?</summary><p>Sí. Puede reprogramarla a otra fecha disponible, coordinándola con nosotros por correo o WhatsApp.</p></details>
          <details><summary>¿Qué pasa si mi caso necesita más de una hora?</summary><p>En la reunión le diremos qué parte se resuelve con la consulta y qué parte requiere un trabajo adicional. Si hace falta, le enviamos una propuesta con alcance y precio antes de empezar.</p></details>
          <details><summary>¿El informe sirve para presentarlo ante el SIN o la alcaldía?</summary><p>El informe es una opinión profesional para que usted tome decisiones. No reemplaza un recurso, una declaración ni un dictamen de auditoría. Si necesita presentar algo formalmente, lo vemos como servicio adicional.</p></details>
          <details><summary>¿Y si todavía me faltan documentos?</summary><p>Igual podemos darle un diagnóstico preliminar. El informe indicará qué información falta y qué conclusiones quedan pendientes de validar.</p></details>
          <details><summary>¿La información que comparto es confidencial?</summary><p>Sí. Tratamos sus documentos y su caso con la misma reserva que en cualquiera de nuestros servicios.</p></details>
        </div>
      </div>
    </section>
  
<div class="container"><p class="lp-note">Una consulta por tema. El informe se basa en la información presentada y no constituye auditoría ni dictamen.</p></div>
    @endverbatim
    </div>
</x-layout>
