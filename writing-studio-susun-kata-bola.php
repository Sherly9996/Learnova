<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/writing-studio-susun-kata-bola.css">
<style>.letter-tile,.answer-slot{color:#30264b!important;-webkit-text-fill-color:#30264b!important;font-weight:800!important}.learnova-comfort-contrast .letter-tile,.learnova-comfort-contrast .answer-slot{color:#30264b!important;-webkit-text-fill-color:#30264b!important}</style><link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="writing-studio-susun-kata-bola" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="writing-studio-susun-kata-bola"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-6xl mx-auto px-gutter-mobile lg:px-margin pt-12 pb-space-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-sm">
<span class="px-space-sm py-space-xs rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
            Writing Studio • Level 1
          </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">
            Latihan 3 dari 5
          </span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface">
          Susun Huruf Menjadi Kata
        </h1>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-sm rounded-lg shadow-sm">
<span class="font-label-md text-label-md text-on-surface-variant">Kemajuan</span>
<div class="w-32 h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="w-3/5 h-full bg-primary-container rounded-full transition-all duration-500"></div>
</div>
<span class="font-label-md text-label-md text-primary">60%</span>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-5 flex flex-col gap-space-md bg-surface-container-lowest p-space-lg rounded-lg shadow-sm">
<div class="flex items-center justify-between gap-space-sm">
<span class="font-label-md text-label-md text-secondary">Petunjuk Visual</span>
<button aria-label="Dengarkan instruksi" class="w-12 h-12 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shadow-sm hover:bg-secondary-container transition-transform active:scale-95 cursor-pointer" id="audio-hint-btn" type="button">
<span class="material-symbols-outlined">volume_up</span>
</button>
</div>
<div class="w-full aspect-square max-h-64 rounded-lg bg-surface-container-low overflow-hidden flex items-center justify-center p-space-md">
<img alt="Ilustrasi Bola" class="w-full h-full object-contain rounded-DEFAULT" data-alt="A friendly, warm-toned illustration of a classic colorful soccer ball with soft rounded panels, resting on a gentle cream and pastel lilac studio surface, soft natural lighting, calming editorial children's book style, clean minimal background without clutter." src="assets/images/generated/V.png"/>
</div>
<div class="bg-surface-container p-space-md rounded-DEFAULT flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary">Instruksi</span>
<p class="font-body-xl text-body-xl text-on-surface">
            Susun huruf berikut menjadi kata <strong class="font-headline-sm text-headline-sm text-primary">BOLA</strong>.
          </p>
</div>
</div>
<div class="lg:col-span-7 flex flex-col gap-space-lg bg-surface-container-lowest p-space-lg rounded-lg shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Kotak Jawaban</span>
<span class="font-label-sm text-label-sm text-primary" id="slot-counter">2 dari 4 huruf terisi</span>
</div>
<div class="grid grid-cols-4 gap-space-sm sm:gap-space-md py-space-sm" id="answer-slots">
<button class="answer-slot h-20 sm:h-24 rounded-lg bg-primary-fixed text-on-primary-fixed font-display-lg text-display-lg flex items-center justify-center shadow-sm transition-all hover:scale-105 active:scale-95 cursor-pointer" data-slot-index="0" type="button">
              B
            </button>
<button class="answer-slot h-20 sm:h-24 rounded-lg bg-primary-fixed text-on-primary-fixed font-display-lg text-display-lg flex items-center justify-center shadow-sm transition-all hover:scale-105 active:scale-95 cursor-pointer" data-slot-index="1" type="button">
              O
            </button>
<button class="answer-slot h-20 sm:h-24 rounded-lg bg-surface-container text-on-surface-variant font-display-lg text-display-lg flex items-center justify-center shadow-inner transition-all cursor-pointer" data-slot-index="2" type="button">
               
            </button>
<button class="answer-slot h-20 sm:h-24 rounded-lg bg-surface-container text-on-surface-variant font-display-lg text-display-lg flex items-center justify-center shadow-inner transition-all cursor-pointer" data-slot-index="3" type="button">
               
            </button>
</div>
</div>
<div class="flex flex-col gap-space-sm bg-surface-container-low p-space-md rounded-lg">
<div class="mt-space-md rounded-xl border border-outline-variant bg-surface-container-lowest p-space-md" id="type-word-panel"><label for="type-word-input" class="font-label-md text-label-md text-on-surface">Atau ketik kata langsung</label><p class="font-body-md text-body-md text-on-surface-variant">Kamu juga bisa menulis dengan keyboard. Huruf yang diketik akan mengisi kotak jawaban.</p><input id="type-word-input" type="text" inputmode="text" autocomplete="off" maxlength="4" placeholder="Ketik BOLA" aria-describedby="type-word-help" class="mt-space-xs w-full rounded-xl border border-outline-variant bg-surface-container-low px-space-md py-space-sm text-on-surface font-body-lg text-body-lg" style="min-height:54px;letter-spacing:.16em;text-transform:uppercase"><p id="type-word-help" class="font-label-sm text-label-sm text-on-surface-variant">Contoh: ketik B O L A, atau pilih ubin huruf di bawah.</p></div>
<span class="font-label-md text-label-md text-on-surface-variant">Pilih Ubin Huruf</span>
<div class="grid grid-cols-4 gap-space-sm sm:gap-space-md" id="letter-tiles">
<button class="letter-tile h-16 sm:h-20 rounded-DEFAULT bg-surface-container-lowest text-on-surface font-headline-lg text-headline-lg flex items-center justify-center shadow-md hover:bg-primary-fixed hover:text-on-primary-fixed transition-all active:translate-y-0.5 cursor-pointer" data-letter="A" data-tile-id="tile-A" type="button">
              A
            </button>
<button class="letter-tile h-16 sm:h-20 rounded-DEFAULT bg-surface-container-high text-on-surface-variant/40 font-headline-lg text-headline-lg flex items-center justify-center opacity-50 cursor-not-allowed" data-letter="B" data-tile-id="tile-B" disabled="" type="button">
              B
            </button>
<button class="letter-tile h-16 sm:h-20 rounded-DEFAULT bg-surface-container-high text-on-surface-variant/40 font-headline-lg text-headline-lg flex items-center justify-center opacity-50 cursor-not-allowed" data-letter="O" data-tile-id="tile-O" disabled="" type="button">
              O
            </button>
<button class="letter-tile h-16 sm:h-20 rounded-DEFAULT bg-surface-container-lowest text-on-surface font-headline-lg text-headline-lg flex items-center justify-center shadow-md hover:bg-primary-fixed hover:text-on-primary-fixed transition-all active:translate-y-0.5 cursor-pointer" data-letter="L" data-tile-id="tile-L" type="button">
              L
            </button>
</div>
<div class="flex flex-wrap items-center justify-end gap-space-sm pt-space-sm">
<button class="h-12 px-space-md rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md flex items-center gap-space-xs shadow-sm hover:bg-surface-container-high transition-all active:scale-95 cursor-pointer" id="delete-btn" type="button">
<span class="material-symbols-outlined text-lg">backspace</span>
<span>Hapus Huruf</span>
</button>
<button class="h-12 px-space-md rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md flex items-center gap-space-xs shadow-sm hover:bg-secondary-container transition-all active:scale-95 cursor-pointer" id="reset-btn" type="button">
<span class="material-symbols-outlined text-lg">refresh</span>
<span>Reset</span>
</button>
</div>
</div>
<div class="flex flex-col gap-space-md pt-space-xs">
<button class="w-full h-14 rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-sm shadow-md hover:bg-primary transition-all active:translate-y-0.5 cursor-pointer" id="check-btn" type="button">
<span class="material-symbols-outlined">check_circle</span>
<span>Periksa Jawaban</span>
</button>
<div class="p-space-md rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center gap-space-sm shadow-sm transition-all" id="feedback-box">
<span class="material-symbols-outlined text-2xl shrink-0" style="font-variation-settings: 'FILL' 1;">
              auto_awesome
            </span>
<p class="font-body-lg text-body-lg" id="feedback-text">
              Hebat! Kamu hampir selesai menyusun kata BOLA.
            </p>
</div>
</div>
</div>
</div>
</section>
</div>
<script>
(function(){
  const bank=[
    {word:'BOLA',hint:'Susun huruf menjadi kata BOLA.'},
    {word:'BAJU',hint:'Susun huruf menjadi kata BAJU.'},
    {word:'SAPI',hint:'Susun huruf menjadi kata SAPI.'},
    {word:'MATA',hint:'Susun huruf menjadi kata MATA.'},
    {word:'KAKI',hint:'Susun huruf menjadi kata KAKI.'}
  ];
  let question=0,letters=[],used=[],completed=0,locked=false;
  const slots=[...document.querySelectorAll('.answer-slot')],tilesWrap=document.getElementById('letter-tiles');
  const deleteBtn=document.getElementById('delete-btn'),resetBtn=document.getElementById('reset-btn'),checkBtn=document.getElementById('check-btn');
  const counter=document.getElementById('slot-counter'),feedback=document.getElementById('feedback-box'),feedbackText=document.getElementById('feedback-text');
  const input=document.getElementById('type-word-input'),nextBtn=document.createElement('button');
  const progressWrap=[...document.querySelectorAll('span')].find(e=>e.textContent.trim()==='Kemajuan')?.parentElement;
  const progressFill=progressWrap?.querySelector('.w-3\\/5')||progressWrap?.querySelector('div div');
  const progressLabel=progressWrap?.querySelector('span:last-child');
  const heading=document.querySelector('h1');
  const instruction=[...document.querySelectorAll('p')].find(e=>e.textContent.includes('Susun huruf berikut menjadi kata'));
  nextBtn.type='button';nextBtn.id='next-btn';nextBtn.textContent='Soal Berikutnya';nextBtn.className='w-full h-14 rounded-full bg-primary text-white font-bold shadow-md';nextBtn.hidden=true;
  checkBtn.insertAdjacentElement('afterend',nextBtn);
  function speak(text){if(!('speechSynthesis'in window))return;speechSynthesis.cancel();const u=new SpeechSynthesisUtterance(text);u.lang='id-ID';u.rate=(localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : .9);speechSynthesis.speak(u);}
  function renderProgress(){
    const pct=Math.round(completed/bank.length*100);
    if(progressFill)progressFill.style.width=pct+'%';
    if(progressLabel)progressLabel.textContent=pct+'%';
    if(progressWrap){const label=progressWrap.querySelector('span');if(label)label.textContent='Kemajuan';}
    const small=document.querySelector('.font-label-sm.text-label-sm.text-on-surface-variant');
    if(small&&/Latihan \d+ dari \d+/.test(small.textContent))small.textContent=`Latihan ${question+1} dari ${bank.length}`;
  }
  function render(){
    slots.forEach((slot,i)=>{slot.textContent=letters[i]||'';slot.style.color='#30264b';slot.style.webkitTextFillColor='#30264b';slot.style.fontWeight='800';slot.style.backgroundColor=letters[i]?'#e7deff':'#f0eafa';});
    [...tilesWrap.querySelectorAll('.letter-tile')].forEach((tile,i)=>{
      const disabled=used.includes(i);tile.disabled=disabled;tile.style.color=disabled?'#746b80':'#30264b';tile.style.webkitTextFillColor=tile.style.color;tile.style.fontWeight='800';tile.style.backgroundColor=disabled?'#e4deea':'#ffffff';tile.style.opacity=disabled?'.45':'1';
    });
    const filled=letters.filter(Boolean).length;counter.textContent=`${filled} dari ${letters.length} huruf terisi`;
    if(input)input.value=letters.join('');
  }
  function loadQuestion(){
    const item=bank[question];letters=Array(item.word.length).fill('');used=[];
    const scrambled=item.word.split('').map((ch,i)=>({ch,i})).sort(()=>Math.random()-.5);
    tilesWrap.innerHTML='';
    scrambled.forEach(({ch},i)=>{const btn=document.createElement('button');btn.type='button';btn.className='letter-tile h-16 sm:h-20 rounded-DEFAULT font-headline-lg flex items-center justify-center shadow-md';btn.dataset.letter=ch;btn.textContent=ch;btn.style.color='#30264b';btn.style.webkitTextFillColor='#30264b';btn.style.background='#fff';btn.style.fontWeight='800';btn.addEventListener('click',()=>{if(locked)return;const empty=letters.indexOf('');if(empty<0)return;letters[empty]=ch;used.push(i);render();});tilesWrap.appendChild(btn);});
    const slotsWrap=document.getElementById('answer-slots');slotsWrap.innerHTML='';
    slots.length=0;
    for(let i=0;i<item.word.length;i++){const slot=document.createElement('button');slot.type='button';slot.className='answer-slot h-20 sm:h-24 rounded-lg flex items-center justify-center font-bold text-3xl';slot.style.color='#30264b';slot.style.background='#f0eafa';slot.addEventListener('click',()=>{if(locked||!letters[i])return;letters[i]='';used=[];const usedLetters=letters.filter(Boolean);const tileButtons=[...tilesWrap.children];tileButtons.forEach((t,ti)=>{t.disabled=false;});letters.forEach((ch)=>{if(ch){const t=tileButtons.find(x=>x.dataset.letter===ch&&!x.disabled);if(t)t.disabled=true;}});render();});slotsWrap.appendChild(slot);slots.push(slot);}
    if(heading)heading.textContent=`Susun Huruf Menjadi Kata (${question+1}/${bank.length})`;
    if(instruction)instruction.innerHTML=`Susun huruf berikut menjadi kata <strong class="font-headline-sm text-headline-sm text-primary">${item.word}</strong>.`;
    const hint=document.querySelector('#audio-hint-btn');if(hint)hint.onclick=()=>speak(item.hint);
    locked=false;checkBtn.disabled=false;checkBtn.hidden=false;nextBtn.hidden=true;
    feedbackText.textContent='Pilih ubin huruf atau ketik jawabanmu, lalu periksa.';
    feedback.className='p-space-md rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center gap-space-sm shadow-sm';
    render();renderProgress();
  }
  function reset(){if(locked)return;letters=Array(bank[question].word.length).fill('');used=[];[...tilesWrap.children].forEach(t=>t.disabled=false);if(input)input.value='';render();}
  if(input)input.addEventListener('input',()=>{if(locked)return;const typed=input.value.toUpperCase().replace(/[^A-Z]/g,'').slice(0,bank[question].word.length);letters=Array.from({length:bank[question].word.length},(_,i)=>typed[i]||'');used=[];[...tilesWrap.children].forEach(t=>t.disabled=false);letters.forEach(ch=>{if(ch){const tile=[...tilesWrap.children].find(t=>t.dataset.letter===ch&&!t.disabled);if(tile){tile.disabled=true;used.push([...tilesWrap.children].indexOf(tile));}}});render();});
  deleteBtn?.addEventListener('click',()=>{if(locked)return;for(let i=letters.length-1;i>=0;i--){if(letters[i]){letters[i]='';break;}}used=[];[...tilesWrap.children].forEach(t=>t.disabled=false);letters.forEach(ch=>{if(ch){const t=[...tilesWrap.children].find(t=>t.dataset.letter===ch&&!t.disabled);if(t)t.disabled=true;}});render();});
  resetBtn?.addEventListener('click',reset);
  checkBtn?.addEventListener('click',()=>{
    if(letters.join('')===bank[question].word){locked=true;completed=Math.max(completed,question+1);renderProgress();feedbackText.textContent='Luar biasa! Jawabanmu benar. Kamu siap mencoba kata berikutnya.';feedback.className='p-space-md rounded-lg bg-tertiary-fixed text-on-tertiary-fixed flex items-center gap-space-sm shadow-sm';checkBtn.hidden=true;nextBtn.hidden=false;nextBtn.textContent=question===bank.length-1?'Selesaikan & Lihat Hasil':'Soal Berikutnya';}
    else{feedbackText.textContent=letters.some(x=>!x)?'Masih ada kotak yang kosong. Yuk, lengkapi dulu!':'Belum tepat. Coba periksa kembali urutan hurufnya.';feedback.className='p-space-md rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center gap-space-sm shadow-sm';}
  });
  nextBtn.addEventListener('click',async()=>{if(question<bank.length-1){question++;loadQuestion();return;}nextBtn.disabled=true;nextBtn.textContent='Menyimpan hasil…';try{const r=await fetch('api/attempt.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({activity_slug:'writing-studio',total_questions:bank.length,correct_count:completed,score:Math.round(completed/bank.length*100),stars_awarded:2})});const data=await r.json();if(!r.ok||!data.saved)throw new Error();try{localStorage.setItem('learnovaWritingResult',JSON.stringify({correct:completed,total:bank.length,stars_awarded:2,date:new Date().toISOString()}));}catch(_){}window.LEARNOVA_AWARD_STARS?.('Writing Studio',2);location.href='hasil-writing-studio.php';}catch{nextBtn.disabled=false;nextBtn.textContent='Coba simpan hasil';feedbackText.textContent='Latihan selesai, tetapi hasil belum tersimpan. Klik tombol untuk mencoba lagi.';feedback.className='p-space-md rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center gap-space-sm shadow-sm';}});
  loadQuestion();
})();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>