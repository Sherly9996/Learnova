<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/writing-studio-menulis-terpandu.css">
<link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="writing-studio-menulis-terpandu" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="writing-studio-menulis-terpandu"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-lg lg:py-space-xl flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<div class="inline-flex items-center gap-space-xs self-start px-space-sm py-space-xs rounded-full bg-secondary-fixed text-on-secondary-fixed">
<span class="material-symbols-outlined text-base leading-none">edit_note</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">Writing Studio • Menulis Terpandu</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight">Ayo Lengkapi Ceritamu!</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">Lengkapi kalimat berikut dengan kata pilihanmu sendiri.</p>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-sm rounded-lg shadow-sm self-start md:self-auto">
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-primary"></span>
<span class="w-3 h-3 rounded-full bg-primary-fixed-dim"></span>
<span class="w-3 h-3 rounded-full bg-primary-fixed"></span>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">Latihan 1 dari 3</span>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-md flex flex-col gap-space-lg relative overflow-hidden">
<div class="absolute -top-12 -right-12 w-40 h-40 rounded-full bg-tertiary-fixed/40 blur-2xl pointer-events-none"></div>
<div class="flex items-center justify-between gap-space-sm relative">
<span class="font-label-md text-label-md text-secondary">Kanvas Cerita</span>
<button class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-container transition-colors min-h-[48px] cursor-pointer" id="read-aloud-btn" type="button">
<span class="material-symbols-outlined text-xl leading-none">volume_up</span>
<span class="font-label-md text-label-md">Dengarkan Kalimat</span>
</button>
</div>
<div class="bg-surface-container-low rounded-lg p-space-lg lg:p-space-xl flex flex-col gap-space-md relative">
<div class="flex flex-wrap items-center gap-space-sm font-headline-lg text-headline-lg text-on-surface leading-relaxed">
<span id="sentence-prefix">Aku suka bermain</span>
<div class="inline-flex items-center min-w-[220px] flex-1 max-w-sm">
<input aria-label="Kata pilihanmu untuk melengkapi kalimat" class="w-full px-space-md py-space-sm rounded-DEFAULT bg-surface-container-lowest text-primary font-headline-md text-headline-md placeholder:text-outline/60 focus:outline-none focus:ring-4 focus:ring-primary/30 shadow-sm transition-all" id="story-word-input" placeholder="tulis atau ucapkan..." type="text"/>
</div>
<span>.</span>
</div>
<div class="pt-space-sm flex items-center gap-space-xs text-on-surface-variant" id="live-preview-box">
<span class="material-symbols-outlined text-lg text-primary">auto_awesome</span>
<p class="font-body-md text-body-md">
                Kalimatmu: <strong class="text-on-surface" id="preview-text">Aku suka bermain ______.</strong>
</p>
</div>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-md">
<button class="inline-flex items-center justify-center gap-space-sm px-space-lg py-space-sm rounded-full bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-container active:translate-y-0.5 transition-all min-h-[56px] shadow-sm cursor-pointer" id="mic-btn" type="button">
<span class="material-symbols-outlined text-2xl leading-none text-primary" id="mic-icon">mic</span>
<span class="font-label-lg text-label-lg" id="mic-label">Ucapkan Kata</span>
</button>
<span class="font-body-md text-body-md text-on-surface-variant" id="mic-status">Klik mikrofon untuk mendiktekan kata pilihanmu dengan suara.</span>
</div>
<div class="flex flex-col gap-space-sm pt-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">Atau pilih kata contoh di bawah ini:</span>
<div class="flex flex-wrap gap-space-sm" id="guided-choice-list">
<button class="word-chip inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed hover:text-on-primary-fixed transition-all min-h-[48px] shadow-sm cursor-pointer" data-word="bola" type="button">
<span class="material-symbols-outlined text-lg text-primary">sports_soccer</span>
<span class="font-label-lg text-label-lg">bola</span>
</button>
<button class="word-chip inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed hover:text-on-primary-fixed transition-all min-h-[48px] shadow-sm cursor-pointer" data-word="taman" type="button">
<span class="material-symbols-outlined text-lg text-primary">park</span>
<span class="font-label-lg text-label-lg">taman</span>
</button>
<button class="word-chip inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed hover:text-on-primary-fixed transition-all min-h-[48px] shadow-sm cursor-pointer" data-word="kupu-kupu" type="button">
<span class="material-symbols-outlined text-lg text-primary">flutter_dash</span>
<span class="font-label-lg text-label-lg">kupu-kupu</span>
</button>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md pt-space-xs">
<button class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-full bg-surface-container-high text-on-surface hover:bg-surface-container-highest active:translate-y-0.5 transition-all min-h-[52px] shadow-sm cursor-pointer" id="save-btn" type="button">
<span class="material-symbols-outlined text-xl leading-none">bookmark_added</span>
<span class="font-label-lg text-label-lg">Simpan</span>
</button>
<button class="inline-flex items-center justify-center gap-space-xs px-space-xl py-space-sm rounded-full bg-primary-container text-on-primary hover:bg-primary active:translate-y-0.5 transition-all min-h-[52px] shadow-md cursor-pointer" id="next-btn" type="button">
<span class="font-label-lg text-label-lg">Lanjutkan</span>
<span class="material-symbols-outlined text-xl leading-none">arrow_forward</span>
</button>
</div>
</div>
<aside class="lg:col-span-4 flex flex-col gap-space-md">
<div class="bg-surface-container rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">lightbulb</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Panduan Menulis</h2>
</div>
<p class="font-body-lg text-body-lg text-on-surface">
            Tidak perlu terburu-buru, kamu bisa mengetik atau berbicara langsung.
          </p>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-primary">Tips Nyaman:</span>
<ul class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface-variant">
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-base text-primary mt-1">check_circle</span>
<span>Pilih kata yang paling kamu suka.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-base text-primary mt-1">check_circle</span>
<span>Gunakan tombol suara jika tanganmu lelah mengetik.</span>
</li>
</ul>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<img alt="Maskot pendamping belajar LEARNOVA" class="w-20 h-20 rounded-lg object-cover shrink-0" data-alt="Warm, calming editorial illustration of a friendly purple owl mascot sitting beside an open notebook and colorful pencils in a sunlit studio, soft pastel lavender and warm cream tones, gentle reassuring atmosphere for children" src="assets/images/generated/G.png"/>
<div class="flex flex-col gap-space-xs min-w-0">
<span class="font-label-md text-label-md text-primary">Teman Belajarmu</span>
<p class="font-body-md text-body-md text-on-surface-variant">Setiap kata yang kamu tulis membuat ceritamu semakin seru!</p>
</div>
</div>
<div class="hidden bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-md shadow-sm items-center gap-space-sm" id="feedback-banner">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">star</span>
<p class="font-label-md text-label-md" id="feedback-text"></p>
</div>
</aside>
</div>
</section>
</div>
<script>
(function(){
 const bank=[
  {prefix:'Aku suka bermain',correct:'bola',choices:['bola','batu','buku']},
  {prefix:'Ibu memasak',correct:'nasi',choices:['susu','nasi','roti']},
  {prefix:'Adik membaca',correct:'buku',choices:['bola','buku','sapu']},
  {prefix:'Kucing minum',correct:'susu',choices:['susu','nasi','air mata']},
  {prefix:'Bunga itu berwarna',correct:'merah',choices:['merah','berlari','makan']}
 ];
 let index=0,correctCount=0,locked=false,saving=false;
 const input=document.getElementById('story-word-input'),preview=document.getElementById('preview-text'),prefixEl=document.getElementById('sentence-prefix'),chipsWrap=document.getElementById('guided-choice-list'),micBtn=document.getElementById('mic-btn'),micLabel=document.getElementById('mic-label'),micStatus=document.getElementById('mic-status'),readBtn=document.getElementById('read-aloud-btn'),saveBtn=document.getElementById('save-btn'),nextBtn=document.getElementById('next-btn'),banner=document.getElementById('feedback-banner'),feedbackText=document.getElementById('feedback-text');
 const progress=document.createElement('p');progress.id='guided-progress';progress.className='font-label-md text-label-md text-primary';input.closest('.bg-surface-container-low').insertBefore(progress,input.closest('.flex.flex-wrap'));
 function feedback(msg,ok=false){feedbackText.textContent=msg;banner.classList.remove('hidden','bg-tertiary-fixed','text-on-tertiary-fixed','bg-secondary-fixed','text-on-secondary-fixed');banner.classList.add('flex',ok?'bg-tertiary-fixed':'bg-secondary-fixed',ok?'text-on-tertiary-fixed':'text-on-secondary-fixed');}
 function update(){const val=input.value.trim();preview.textContent=prefixEl.textContent+' '+(val||'______')+'.';}
 function selectWord(word,button){if(locked)return;input.value=word;update();chipsWrap.querySelectorAll('button').forEach(b=>{b.style.background='#eaf3f7';b.style.color='#263b43';b.style.webkitTextFillColor='#263b43';b.setAttribute('aria-pressed','false');});if(button){button.style.background='#dcebe2';button.style.color='#244e3c';button.style.webkitTextFillColor='#244e3c';button.setAttribute('aria-pressed','true');}input.focus();}
 function render(){const q=bank[index];prefixEl.textContent=q.prefix;input.value='';input.placeholder='pilih atau tulis kata…';progress.textContent=`Soal ${index+1} dari ${bank.length}`;chipsWrap.innerHTML='';q.choices.forEach(word=>{const b=document.createElement('button');b.type='button';b.className='word-chip inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full transition-all min-h-[48px] shadow-sm cursor-pointer';b.textContent=word;b.style.background='#eaf3f7';b.style.color='#263b43';b.style.webkitTextFillColor='#263b43';b.style.fontWeight='700';b.style.border='2px solid #cbdfe6';b.setAttribute('aria-pressed','false');b.addEventListener('click',()=>selectWord(word,b));chipsWrap.appendChild(b);});locked=false;saveBtn.disabled=false;nextBtn.disabled=false;nextBtn.querySelector('span').textContent='Periksa Jawaban';banner.classList.add('hidden');update();}
 input.addEventListener('input',()=>{if(!locked){chipsWrap.querySelectorAll('button').forEach(b=>b.setAttribute('aria-pressed',String(b.textContent.trim().toLowerCase()===input.value.trim().toLowerCase())));update();}});
 readBtn.addEventListener('click',()=>{if(!('speechSynthesis'in window))return;speechSynthesis.cancel();const u=new SpeechSynthesisUtterance(preview.textContent);u.lang='id-ID';u.rate=localStorage.getItem('learnovaSpeechSlow')==='1'?.78:.9;speechSynthesis.speak(u);});
 micBtn.addEventListener('click',()=>{const SR=window.SpeechRecognition||window.webkitSpeechRecognition;if(!SR){micStatus.textContent='Browser belum mendukung dikte suara. Silakan pilih kata atau ketik.';return;}const rec=new SR();rec.lang='id-ID';rec.interimResults=false;rec.maxAlternatives=1;micLabel.textContent='Mendengarkan…';micStatus.textContent='Ucapkan kata untuk melengkapi kalimat.';rec.onresult=e=>{input.value=e.results[0][0].transcript.trim();update();micStatus.textContent='Suara berhasil diubah menjadi teks. Tekan Periksa Jawaban.';};rec.onerror=()=>{micStatus.textContent='Suara belum tertangkap jelas. Coba lagi atau pilih kata.';};rec.onend=()=>micLabel.textContent='Ucapkan Kata';rec.start();});
 saveBtn.addEventListener('click',()=>{if(!input.value.trim()){feedback('Pilih atau tulis kata terlebih dahulu.');return;}feedback('Jawabanmu sudah dimasukkan ke kalimat. Tekan Periksa Jawaban untuk mengecek.',false);});
 nextBtn.addEventListener('click',async()=>{if(!locked){const val=input.value.trim().toLowerCase();if(!val){feedback('Pilih salah satu kata yang terlihat atau ketik jawabanmu.');input.focus();return;}if(val!==bank[index].correct){feedback('Belum tepat. Coba pilih kata yang paling sesuai dengan kalimat.',false);return;}locked=true;correctCount++;saveBtn.disabled=true;nextBtn.querySelector('span').textContent=index===bank.length-1?'Selesaikan latihan':'Lanjut ke soal berikutnya';feedback('Benar! Kalimatmu sudah lengkap. Kamu bisa lanjut ke soal berikutnya.',true);return;}
 if(index<bank.length-1){index++;render();return;}if(saving)return;saving=true;nextBtn.disabled=true;nextBtn.querySelector('span').textContent='Menyimpan hasil…';try{const r=await fetch('api/attempt.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({activity_slug:'writing-studio',total_questions:bank.length,correct_count:correctCount,score:Math.round(correctCount/bank.length*100),stars_awarded:2})});const data=await r.json();if(!r.ok||!data.saved)throw new Error();try{localStorage.setItem('learnovaWritingResult',JSON.stringify({correct:correctCount,total:bank.length,stars_awarded:2,date:new Date().toISOString()}));}catch(_){}window.LEARNOVA_AWARD_STARS?.('Writing Studio',2);location.href='hasil-writing-studio.php';}catch{saving=false;nextBtn.disabled=false;nextBtn.querySelector('span').textContent='Coba simpan hasil';feedback('Latihan selesai, tetapi hasil belum tersimpan. Klik tombol untuk mencoba menyimpan.',false);}});
 render();
})();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>