<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/writing-studio-latihan-menulis-huruf.css">
<link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="writing-studio-latihan-menulis-huruf" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="writing-studio-latihan-menulis-huruf"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-lg pb-space-xl flex flex-col gap-space-lg">
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary bg-secondary-fixed px-space-sm py-space-xs rounded-full">Writing Studio</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">•</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Huruf Vokal 1 / 5</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface">Latihan Menulis Huruf</h1>
<p class="font-display-lg text-display-lg text-primary mt-space-xs">Ikuti pola huruf A.</p>
</div>
<div class="flex items-center gap-space-sm">
<button class="flex items-center gap-space-xs px-space-md py-space-sm bg-secondary-fixed text-on-secondary-fixed rounded-full font-label-md text-label-md shadow-sm hover:bg-secondary-container transition-all active:translate-y-0.5 cursor-pointer" id="btn-audio-guide" type="button">
<span class="material-symbols-outlined text-xl">volume_up</span>
<span>Dengarkan Instruksi</span>
</button>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<aside class="lg:col-span-3 flex flex-col gap-space-md">
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant px-space-xs">Alat Tulis</span>
<button aria-pressed="true" class="w-full flex items-center gap-space-sm px-space-md py-space-sm bg-primary text-on-primary rounded-full font-label-lg text-label-lg shadow-md transition-all active:translate-y-0.5 cursor-pointer" id="btn-pencil" type="button">
<span class="material-symbols-outlined">edit</span>
<span>Alat Pensil</span>
</button>
<button class="w-full flex items-center gap-space-sm px-space-md py-space-sm bg-surface-container-lowest text-on-surface rounded-full font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-all active:translate-y-0.5 cursor-pointer" id="btn-undo" type="button">
<span class="material-symbols-outlined">undo</span>
<span>Urungkan</span>
</button>
<button class="w-full flex items-center gap-space-sm px-space-md py-space-sm bg-surface-container-lowest text-on-surface rounded-full font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-all active:translate-y-0.5 cursor-pointer" id="btn-clear" type="button">
<span class="material-symbols-outlined">ink_eraser</span>
<span>Hapus Kanvas</span>
</button>
<button class="w-full flex items-center gap-space-sm px-space-md py-space-sm bg-surface-container-lowest text-on-surface-variant rounded-full font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-all active:translate-y-0.5 cursor-pointer" id="btn-reset" type="button">
<span class="material-symbols-outlined">restart_alt</span>
<span>Reset</span>
</button>
</div>
<div class="bg-surface-container rounded-xl p-space-md shadow-sm flex flex-col gap-space-xs transition-all duration-300" id="status-card" role="status" aria-live="polite" aria-atomic="true">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-2xl" id="status-icon">pending</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant" id="status-label">Petunjuk Latihan</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant" id="status-text">
            Tarik garis mengikuti panah 1, 2, dan 3 di kanvas.
          </p>
</div>
</aside>
<div class="lg:col-span-9 bg-surface-container-lowest rounded-xl p-space-md lg:p-space-lg shadow-lg flex flex-col gap-space-md">
<div class="relative w-full h-[440px] sm:h-[500px] bg-tertiary-fixed/20 rounded-lg overflow-hidden select-none">
<div class="absolute inset-x-0 top-[22%] h-0.5 bg-outline-variant/40 pointer-events-none"></div>
<div class="absolute inset-x-0 top-[52%] h-0.5 bg-outline-variant/50 pointer-events-none" style="background-image: repeating-linear-gradient(to right, transparent, transparent 10px, rgba(122,117,133,0.35) 10px, rgba(122,117,133,0.35) 20px); background-color: transparent;"></div>
<div class="absolute inset-x-0 top-[82%] h-0.5 bg-outline-variant/40 pointer-events-none"></div>
<svg aria-hidden="true" class="absolute inset-0 w-full h-full pointer-events-none" viewbox="0 0 600 440">
<defs>
<marker id="arrow-head" markerheight="6" markerwidth="6" orient="auto-start-reverse" refx="7" refy="5" viewbox="0 0 10 10">
<path d="M 0 1 L 10 5 L 0 9 z" fill="#5c3bbe"></path>
</marker>
</defs>
<line opacity="0.55" stroke="#7a7585" stroke-dasharray="14 14" stroke-linecap="round" stroke-width="10" x1="300" x2="185" y1="88" y2="358"></line>
<line marker-end="url(#arrow-head)" stroke="#5c3bbe" stroke-linecap="round" stroke-width="4" x1="275" x2="225" y1="115" y2="232"></line>
<circle cx="272" cy="88" fill="#5c3bbe" r="16"></circle>
<text fill="#ffffff" font-family="Plus Jakarta Sans, sans-serif" font-size="16" font-weight="700" text-anchor="middle" x="272" y="94">1</text>
<line opacity="0.55" stroke="#7a7585" stroke-dasharray="14 14" stroke-linecap="round" stroke-width="10" x1="300" x2="415" y1="88" y2="358"></line>
<line marker-end="url(#arrow-head)" stroke="#5c3bbe" stroke-linecap="round" stroke-width="4" x1="325" x2="375" y1="115" y2="232"></line>
<circle cx="328" cy="88" fill="#655399" r="16"></circle>
<text fill="#ffffff" font-family="Plus Jakarta Sans, sans-serif" font-size="16" font-weight="700" text-anchor="middle" x="328" y="94">2</text>
<line opacity="0.55" stroke="#7a7585" stroke-dasharray="14 14" stroke-linecap="round" stroke-width="10" x1="228" x2="372" y1="252" y2="252"></line>
<line marker-end="url(#arrow-head)" stroke="#5c3bbe" stroke-linecap="round" stroke-width="4" x1="252" x2="342" y1="274" y2="274"></line>
<circle cx="204" cy="252" fill="#8a6811" r="16"></circle>
<text fill="#ffffff" font-family="Plus Jakarta Sans, sans-serif" font-size="16" font-weight="700" text-anchor="middle" x="204" y="258">3</text>
</svg>
<canvas class="relative z-10 w-full h-full touch-none cursor-crosshair" id="tracing-canvas"></canvas>
</div>
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<p class="font-body-md text-body-md text-on-surface-variant text-center sm:text-left">
            Tidak perlu terburu-buru. Ikuti garis putus-putus sesuai urutan angka.
          </p>
<button class="inline-flex items-center justify-center gap-space-sm px-space-xl py-space-sm bg-primary text-on-primary rounded-full font-label-lg text-label-lg shadow-md hover:bg-primary-container transition-all active:translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed" id="btn-continue" type="button">
<span>Lanjutkan</span>
<span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
</button>
</div>
</div>
</div>
</section>
</div>
<script>
(function(){
 const canvas=document.getElementById('tracing-canvas'),ctx=canvas.getContext('2d');
 const btnPencil=document.getElementById('btn-pencil'),btnUndo=document.getElementById('btn-undo'),btnClear=document.getElementById('btn-clear'),btnReset=document.getElementById('btn-reset'),btnAudio=document.getElementById('btn-audio-guide'),btnContinue=document.getElementById('btn-continue');
 const statusCard=document.getElementById('status-card'),statusIcon=document.getElementById('status-icon'),statusText=document.getElementById('status-text');
 const guide=canvas.parentElement.querySelector('svg');
 const tasks=[
  {letter:'A',segments:[[[300,88],[185,358]],[[300,88],[415,358]],[[228,252],[372,252]]]},
  {letter:'I',segments:[[[220,100],[380,100]],[[300,100],[300,350]],[[220,350],[380,350]]]},
  {letter:'T',segments:[[[180,110],[420,110]],[[300,110],[300,350]]]}
 ];
 let index=0,isDrawing=false,pencilActive=true,strokes=[],currentStroke=[],score=0,saving=false,passedCurrent=false;
 function resize(){const r=canvas.getBoundingClientRect(),dpr=window.devicePixelRatio||1;canvas.width=r.width*dpr;canvas.height=r.height*dpr;ctx.setTransform(dpr,0,0,dpr,0,0);redraw();}
 function redraw(){const r=canvas.getBoundingClientRect(),sx=r.width/600,sy=r.height/440;ctx.clearRect(0,0,r.width,r.height);ctx.lineCap='round';ctx.lineJoin='round';ctx.lineWidth=14;ctx.strokeStyle='#5c3bbe';strokes.forEach(st=>{if(st.length<2)return;ctx.beginPath();ctx.moveTo(st[0].x*sx,st[0].y*sy);st.slice(1).forEach(p=>ctx.lineTo(p.x*sx,p.y*sy));ctx.stroke();});}
 function renderGuide(){if(!guide)return;const segs=tasks[index].segments;let html='<defs><marker id="trace-arrow" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto"><path d="M0 0 L8 4 L0 8 z" fill="#5c3bbe"/></marker></defs>';segs.forEach((seg,i)=>{const a=seg[0],b=seg[1];html+=`<line x1="${a[0]}" y1="${a[1]}" x2="${b[0]}" y2="${b[1]}" stroke="#7a7585" stroke-width="12" stroke-dasharray="14 14" stroke-linecap="round" opacity=".55"/><line x1="${a[0]+(b[0]-a[0])*.12}" y1="${a[1]+(b[1]-a[1])*.12}" x2="${a[0]+(b[0]-a[0])*.68}" y2="${a[1]+(b[1]-a[1])*.68}" stroke="#5c3bbe" stroke-width="4" marker-end="url(#trace-arrow)"/><circle cx="${a[0]}" cy="${a[1]}" r="16" fill="#5c3bbe"/><text x="${a[0]}" y="${a[1]+6}" text-anchor="middle" font-family="Plus Jakarta Sans" font-size="16" font-weight="700" fill="#fff">${i+1}</text>`;});guide.innerHTML=html;}
 function show(msg,ok=false,checked=false){
  const label=document.getElementById('status-label');
  statusCard.classList.remove('bg-surface-container','bg-tertiary-fixed','bg-error-container','text-on-tertiary-fixed','shadow-md');
  statusCard.classList.add(ok?'bg-tertiary-fixed':(checked?'bg-error-container':'bg-surface-container'));
  if(ok)statusCard.classList.add('text-on-tertiary-fixed','shadow-md');
  statusIcon.textContent=checked?(ok?'task_alt':'error'):'edit_note';
  statusIcon.classList.remove('text-secondary','text-on-tertiary-fixed','text-error');
  statusIcon.classList.add(checked?(ok?'text-on-tertiary-fixed':'text-error'):'text-secondary');
  statusIcon.setAttribute('aria-hidden','true');
  if(label)label.textContent=checked?(ok?'Jawaban Benar':'Jawaban Belum Tepat'):'Petunjuk Latihan';
  statusText.textContent=msg;
  statusText.classList.toggle('text-on-tertiary-fixed',ok);
  statusText.classList.toggle('text-on-error-container',checked&&!ok);
  statusText.classList.toggle('font-bold',checked);
 }
 function pos(e){const r=canvas.getBoundingClientRect();return{x:(e.clientX-r.left)*600/r.width,y:(e.clientY-r.top)*440/r.height};}
 function start(e){if(!pencilActive||saving)return;e.preventDefault();isDrawing=true;currentStroke=[pos(e)];}
 function move(e){if(!isDrawing||!pencilActive)return;e.preventDefault();const p=pos(e),last=currentStroke[currentStroke.length-1];currentStroke.push(p);const r=canvas.getBoundingClientRect();ctx.lineCap='round';ctx.lineJoin='round';ctx.lineWidth=14*r.width/600;ctx.strokeStyle='#5c3bbe';ctx.beginPath();ctx.moveTo(last.x*r.width/600,last.y*r.height/440);ctx.lineTo(p.x*r.width/600,p.y*r.height/440);ctx.stroke();}
 function end(){if(!isDrawing)return;isDrawing=false;if(currentStroke.length>1)strokes.push(currentStroke);currentStroke=[];}
 function covered(seg){const [a,b]=seg,dx=b[0]-a[0],dy=b[1]-a[1],len=Math.hypot(dx,dy),steps=Math.max(10,Math.ceil(len/12));let hit=0;const all=strokes.flat();for(let i=0;i<=steps;i++){const t=i/steps,x=a[0]+dx*t,y=a[1]+dy*t;let near=false;for(const p of all){if(Math.hypot(p.x-x,p.y-y)<34){near=true;break;}}if(near)hit++;}return hit/(steps+1);}
 function valid(){return tasks[index].segments.every(seg=>covered(seg)>=.42);}
 function clear(){strokes=[];currentStroke=[];isDrawing=false;redraw();show(`Ikuti pola huruf ${tasks[index].letter} sesuai urutan angka.`,false);}
 function load(){passedCurrent=false;renderGuide();clear();btnContinue.querySelector('span').textContent=index===tasks.length-1?'Periksa Jawaban & Selesaikan':'Periksa Jawaban & Lanjutkan';const prompt=document.querySelector('#status-card');if(prompt)prompt.setAttribute('aria-label',`Huruf ${tasks[index].letter}, latihan ${index+1} dari ${tasks.length}`);}
 canvas.addEventListener('pointerdown',start);canvas.addEventListener('pointermove',move);window.addEventListener('pointerup',end);window.addEventListener('pointercancel',end);
 btnPencil.addEventListener('click',()=>{pencilActive=!pencilActive;btnPencil.setAttribute('aria-pressed',String(pencilActive));});
 btnUndo.addEventListener('click',()=>{strokes.pop();redraw();});btnClear.addEventListener('click',clear);btnReset.addEventListener('click',()=>{pencilActive=true;btnPencil.setAttribute('aria-pressed','true');clear();});
 btnAudio.addEventListener('click',()=>{if(!('speechSynthesis'in window))return; speechSynthesis.cancel();const u=new SpeechSynthesisUtterance(`Latihan huruf ${tasks[index].letter}. Ikuti garis putus-putus sesuai urutan angka.`);u.lang='id-ID';u.rate=localStorage.getItem('learnovaSpeechSlow')==='1'?.78:.9;speechSynthesis.speak(u);});
 btnContinue.addEventListener('click',async e=>{e.preventDefault();end();if(!passedCurrent){if(!valid()){show(`Jawaban belum benar. Coba ikuti seluruh garis huruf ${tasks[index].letter} lebih dekat dengan pola, lalu tekan Periksa Jawaban lagi.`,false,true);return;}score++;passedCurrent=true;show(`Jawaban benar! Kamu sudah mengikuti pola huruf ${tasks[index].letter} dengan tepat.`,true,true);}if(index<tasks.length-1){index++;setTimeout(load,550);return;}if(saving)return;saving=true;btnContinue.style.pointerEvents='none';btnContinue.querySelector('span').textContent='Menyimpan hasil…';try{const r=await fetch('api/attempt.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({activity_slug:'writing-studio',total_questions:tasks.length,correct_count:score,score:Math.round(score/tasks.length*100),stars_awarded:2})});const data=await r.json();if(!r.ok||!data.saved)throw new Error();try{localStorage.setItem('learnovaWritingResult',JSON.stringify({correct:score,total:tasks.length,stars_awarded:2,date:new Date().toISOString()}));}catch(_){}window.LEARNOVA_AWARD_STARS?.('Writing Studio',2);location.href='hasil-writing-studio.php';}catch{saving=false;btnContinue.style.pointerEvents='';btnContinue.querySelector('span').textContent='Coba simpan hasil';show('Latihan selesai, tetapi hasil belum tersimpan. Klik tombol lagi untuk mencoba menyimpan.',false);}});
 window.addEventListener('resize',resize);resize();load();
})();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>