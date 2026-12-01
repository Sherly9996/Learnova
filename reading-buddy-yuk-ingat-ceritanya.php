<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/>
<style id="learnova-reading-refresh">
body[data-learnova-page="reading-buddy-yuk-ingat-ceritanya"]{background:#fff9ef!important;color:#343a36!important}
body[data-learnova-page="reading-buddy-yuk-ingat-ceritanya"] main{background:#fff9ef!important}
.story-passage-wrap{display:flex;flex-direction:column;gap:8px}.story-passage-label{display:flex;align-items:center;gap:6px;margin:0;font-size:14px;font-weight:700;color:#315c46}.story-passage-label .material-symbols-outlined{font-size:18px}
.story-passage{margin-top:0;padding:16px 18px;border-radius:18px;background:#eaf2f6;color:#343a36;font-size:18px;line-height:1.8;letter-spacing:.015em;border:1px solid #d6e3e8}
#story-caption{color:#34443b!important}
#question-text{color:#343a36!important;line-height:1.35!important;font-size:clamp(26px,3vw,36px)!important}
.option-card{min-height:82px;border:2px solid #e0e5df!important;background:#fffdf8!important;color:#343a36!important;white-space:normal!important}
.option-card .option-label{white-space:normal!important;overflow:visible!important;text-overflow:clip!important;color:#343a36!important}
.option-card:hover{background:#edf3f1!important;border-color:#9db5a5!important}
.option-card.is-answer-selected{background:#e6f0e8!important;border-color:#6c8b78!important}
.option-card:disabled{cursor:default;opacity:1}
#feedback-banner{border:1px solid #d8e0d9}
#feedback-banner.hidden{display:none!important}
#next-btn{background:#526e62!important;color:#fff!important}
#next-btn:disabled{opacity:.48;cursor:not-allowed}
#submit-btn{background:#e6f0e8!important;color:#34443b!important}
#retry-btn{background:#fffdf8!important;color:#343a36!important;border:1px solid #d8e0d9}
#question-preview .story-preview-question{background:#fffdf8!important;border:1px solid #d8e0d9}
#question-preview .story-preview-question[hidden]{display:none!important}
#progress-bar{background:#526e62!important;transition:width .25s ease}
#progress-label{color:#343a36!important}
#reading-buddy-yuk-ingat-ceritanya img{background:#eaf2f6}
@media(max-width:768px){.story-passage{font-size:17px;padding:14px}#question-text{font-size:27px!important}.option-card{min-height:72px}}
</style>
<link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/reading-buddy-yuk-ingat-ceritanya.css">
</head><body data-page="reading-buddy-yuk-ingat-ceritanya" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="reading-buddy-yuk-ingat-ceritanya"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-6xl mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md bg-surface-container-low rounded-xl p-space-md shadow-sm">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">menu_book</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Reading Buddy • Kuis Cerita</span>
<h1 class="font-headline-lg text-headline-lg text-on-surface truncate">Yuk, Ingat Ceritanya!</h1>
</div>
</div>
<div class="flex flex-col items-start md:items-end gap-space-xs shrink-0">
<div class="flex items-center gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface font-bold" id="progress-label">Pertanyaan 1 dari 4</span>
<span class="px-space-sm py-space-xs rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm">
            +10 Bintang
          </span>
</div>
<div class="w-48 h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full w-1/3 bg-primary rounded-full transition-all duration-500" id="progress-bar"></div>
</div>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-4 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-md">
<div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-surface-container">
<img id="story-cover" alt="Ilustrasi Kiki di taman" class="w-full h-full object-cover" data-alt="A warm, gentle storybook illustration of a cheerful child named Kiki in a sunlit, peaceful garden filled with soft pastel flowers, looking with wonder at a colorful butterfly resting on a green leaf. Soft editorial minimalism style, warm cream and soft lilac tones, calming lighting." src="assets/images/generated/AD.png"/>
<div class="absolute bottom-3 left-3 bg-surface-container-lowest/90 backdrop-blur-md px-space-sm py-space-xs rounded-full shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-base">auto_stories</span>
<span class="font-label-sm text-label-sm text-on-surface" id="story-caption">Cerita: Kiki di Taman</span>
</div>
</div>
<div class="story-passage-wrap"><p class="story-passage-label"><span class="material-symbols-outlined" aria-hidden="true">menu_book</span>Baca ceritanya dulu</p><div class="story-passage" id="story-text">Pagi itu, Kiki berjalan di taman bersama Ibu. Ia melihat kupu-kupu berwarna jingga hinggap di bunga kuning. Kiki mengamati dari jauh agar kupu-kupu tidak terbang.</div></div>
<div class="bg-secondary-fixed rounded-lg p-space-md flex items-center justify-between gap-space-sm">
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-on-secondary-fixed font-bold">Butuh bantuan membaca?</span>
<span class="font-body-md text-body-md text-on-secondary-fixed-variant">Dengarkan soal dengan suara</span>
</div>
<button aria-label="Dengarkan Soal" class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-md hover:bg-primary-container active:scale-95 transition-all cursor-pointer" id="audio-question-btn" type="button">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">volume_up</span>
</button>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-sm" id="question-preview">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pratinjau Pertanyaan</span>
<div class="bg-surface-container-lowest rounded-lg p-space-sm flex items-start gap-space-sm opacity-80">
<span class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md flex items-center justify-center shrink-0">2</span>
<p class="font-body-md text-body-md text-on-surface-variant">Apa warna sayap kupu-kupu?</p>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-sm flex items-start gap-space-sm opacity-80">
<span class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md flex items-center justify-center shrink-0">3</span>
<p class="font-body-md text-body-md text-on-surface-variant">Di mana Kiki menemukan kupu-kupu?</p>
</div>
</div>
</div>
<div class="lg:col-span-8 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between gap-space-sm">
<span id="question-number-badge" class="px-space-md py-space-xs rounded-full bg-primary-fixed text-on-primary-fixed font-label-md text-label-md font-bold">
              Pertanyaan 1
            </span>
<button class="flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container text-primary font-label-md text-label-md hover:bg-surface-container-high transition-colors cursor-pointer" id="audio-inline-btn" type="button">
<span class="material-symbols-outlined text-lg">graphic_eq</span>
<span>Bacakan Soal</span>
</button>
</div>
<h2 class="font-display-lg text-display-lg text-on-surface" id="question-text">
            Apa yang ditemukan Kiki di taman?
          </h2>
<div class="flex flex-col gap-space-md mt-space-xs" id="options-container">
<button aria-pressed="false" class="option-card w-full text-left rounded-xl p-space-md flex items-center justify-between gap-space-md transition-all cursor-pointer bg-surface-container-low" data-option="A" type="button">
<div class="flex items-center gap-space-md min-w-0">
<span class="option-badge w-12 h-12 rounded-full bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center shrink-0">
                  A
                </span>
<span class="font-headline-md text-headline-md text-on-secondary-fixed truncate">
                  Seekor kupu-kupu
                </span>
</div>
<span class="option-check material-symbols-outlined text-3xl text-primary shrink-0" style="font-variation-settings: 'FILL' 1;">
                check_circle
              </span>
</button>
<button aria-pressed="false" class="option-card w-full text-left bg-surface-container-low hover:bg-surface-container rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-md transition-all cursor-pointer" data-option="B" type="button">
<div class="flex items-center gap-space-md min-w-0">
<span class="option-badge w-12 h-12 rounded-full bg-surface-container-lowest text-on-surface font-headline-sm text-headline-sm flex items-center justify-center shrink-0 shadow-sm">
                  B
                </span>
<span class="font-headline-md text-headline-md text-on-surface truncate">
                  Seekor kucing
                </span>
</div>
<span class="option-check material-symbols-outlined text-3xl text-outline-variant shrink-0">
                radio_button_unchecked
              </span>
</button>
<button aria-pressed="false" class="option-card w-full text-left bg-surface-container-low hover:bg-surface-container rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-md transition-all cursor-pointer" data-option="C" type="button">
<div class="flex items-center gap-space-md min-w-0">
<span class="option-badge w-12 h-12 rounded-full bg-surface-container-lowest text-on-surface font-headline-sm text-headline-sm flex items-center justify-center shrink-0 shadow-sm">
                  C
                </span>
<span class="font-headline-md text-headline-md text-on-surface truncate">
                  Sebuah bola
                </span>
</div>
<span class="option-check material-symbols-outlined text-3xl text-outline-variant shrink-0">
                radio_button_unchecked
              </span>
</button>
</div>
<div class="mt-space-sm bg-secondary-fixed rounded-xl p-space-md flex items-start gap-space-md hidden" id="feedback-banner">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 mt-1">
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">sentiment_satisfied</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-secondary-fixed" id="feedback-title">Pilihan yang bagus!</span>
<p class="font-body-lg text-body-lg text-on-secondary-fixed-variant" id="feedback-desc">
                Benar sekali! Di dalam cerita, Kiki menemukan seekor kupu-kupu yang sedang hinggap di daun hijau.
              </p>
</div>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-md bg-surface-container-low rounded-xl p-space-md">
<button class="px-space-lg py-space-sm min-h-[52px] rounded-full bg-surface-container-lowest text-on-surface font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high active:scale-95 transition-all flex items-center gap-space-xs cursor-pointer" id="retry-btn" type="button">
<span class="material-symbols-outlined text-xl">refresh</span>
<span>Coba Lagi</span>
</button>
<div class="flex flex-wrap items-center gap-space-sm">
<button class="px-space-lg py-space-sm min-h-[52px] rounded-full bg-secondary-container text-on-secondary-container font-label-lg text-label-lg shadow-sm hover:bg-secondary-fixed active:scale-95 transition-all flex items-center gap-space-xs cursor-pointer" id="submit-btn" type="button">
<span class="material-symbols-outlined text-xl">check</span>
<span>Kirim Jawaban</span>
</button>
<button class="px-space-xl py-space-sm min-h-[52px] rounded-full bg-primary text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary-container active:scale-95 transition-all flex items-center gap-space-xs cursor-pointer" id="next-btn" type="button">
<span>Pertanyaan Berikutnya</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</button>
</div>
</div>
</div>
</div>
</section>
</div>
<script>(function(){
 let STORIES=[];;
 const $=id=>document.getElementById(id);
 const questionText=$('question-text'), options=$('options-container'), feedback=$('feedback-banner');
 const feedbackTitle=$('feedback-title'), feedbackDesc=$('feedback-desc');
 const progressLabel=$('progress-label'), progressBar=$('progress-bar'), nextBtn=$('next-btn');
 const storyCaption=$('story-caption'), storyText=$('story-text'), preview=$('question-preview');
 const storyImg=document.querySelector('.lg\\:col-span-4 img');
 let story,questions=[],index=0,selected=null,submitted=false,correctCount=0,previousStory=Number(sessionStorage.getItem('learnovaLastStory')||-1);
 function pickStory(){let choices=STORIES.map((_,i)=>i).filter(i=>i!==previousStory);if(!choices.length)choices=STORIES.map((_,i)=>i);return choices[Math.floor(Math.random()*choices.length)];}
 function shuffle(arr){const a=arr.slice();for(let i=a.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[a[i],a[j]]=[a[j],a[i]]}return a}
 function init(){const chosen=sessionStorage.getItem('learnovaSelectedStory');const idx=(chosen!==null&&Number.isInteger(Number(chosen))&&Number(chosen)>=0&&Number(chosen)<STORIES.length)?Number(chosen):pickStory();sessionStorage.removeItem('learnovaSelectedStory');story=STORIES[idx];sessionStorage.setItem('learnovaLastStory',String(idx));if(!Array.isArray(story.questions)||!story.questions.length){if(questionText)questionText.textContent='Kuis untuk cerita ini belum tersedia. Kembali ke cerita dan pilih cerita yang memiliki kuis.';return;}questions=shuffle(story.questions.map((q,i)=>({q:q[0],opts:q[1],answer:q[2],why:q[3],sourceIndex:i})));index=0;correctCount=0;
 if(storyCaption)storyCaption.textContent='Cerita: '+story.title;
 if(storyText)storyText.textContent=story.text;
 const img=document.getElementById('story-cover');if(img){img.alt=story.alt;img.dataset.alt=story.alt;if(story.cover_image)img.src=story.cover_image}
 renderQuestion();renderPreview();
 }
 function renderPreview(){if(!preview)return;let rows=preview.querySelectorAll('.story-preview-question');if(!rows.length){const old=preview.querySelectorAll('.bg-surface-container-lowest');old.forEach(x=>x.remove());for(let i=0;i<3;i++){const box=document.createElement('div');box.className='story-preview-question bg-surface-container-lowest rounded-lg p-space-sm flex items-start gap-space-sm';box.innerHTML='<span class="preview-num w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md flex items-center justify-center shrink-0"></span><p class="preview-text font-body-md text-body-md text-on-surface-variant"></p>';preview.appendChild(box)}rows=preview.querySelectorAll('.story-preview-question')}
 rows.forEach((r,i)=>{const q=questions[index+i+1];r.hidden=!q;if(q){r.querySelector('.preview-num').textContent=String(index+i+2);r.querySelector('.preview-text').textContent=q.q}});
 }
 function renderQuestion(){const q=questions[index];selected=null;submitted=false;$('submit-btn').hidden=false;
 questionText.textContent=q.q;progressLabel.textContent=`Pertanyaan ${index+1} dari ${questions.length}`;const badge=$('question-number-badge');if(badge)badge.textContent=`Pertanyaan ${index+1}`;
 if(progressBar){progressBar.style.width=((index+1)/questions.length*100)+'%';progressBar.classList.remove('w-1/3','w-2/3')}
 feedback.classList.add('hidden');
 options.innerHTML='';
 const letters=['A','B','C'];const order=shuffle(q.opts.map((text,i)=>({text,original:i})));q.displayAnswer=order.findIndex(o=>o.original===q.answer);
 order.forEach((o,i)=>{const btn=document.createElement('button');btn.type='button';btn.className='option-card w-full text-left bg-surface-container-low rounded-xl p-space-md flex items-center justify-between gap-space-md transition-all cursor-pointer';btn.dataset.option=letters[i];btn.dataset.index=String(i);btn.setAttribute('aria-pressed','false');btn.innerHTML=`<div class="flex items-center gap-space-md min-w-0"><span class="option-badge w-12 h-12 rounded-full bg-surface-container-lowest text-on-surface font-headline-sm text-headline-sm flex items-center justify-center shrink-0">${letters[i]}</span><span class="font-headline-md text-headline-md text-on-surface option-label"></span></div><span class="option-check material-symbols-outlined text-3xl text-outline-variant shrink-0">radio_button_unchecked</span>`;btn.querySelector('.option-label').textContent=o.text;btn.addEventListener('click',()=>selectOption(btn));options.appendChild(btn)});
 nextBtn.disabled=true;nextBtn.classList.add('opacity-50');nextBtn.dataset.finished='false';nextBtn.querySelector('span').textContent='Pertanyaan Berikutnya';
 }
 function selectOption(btn){if(submitted)return;selected=Number(btn.dataset.index);options.querySelectorAll('.option-card').forEach(c=>{const active=c===btn;c.setAttribute('aria-pressed',active?'true':'false');c.classList.toggle('is-answer-selected',active);c.querySelector('.option-check').textContent=active?'radio_button_checked':'radio_button_unchecked';c.querySelector('.option-check').style.color=active?'#4f6b5f':'#6d7771';c.querySelector('.option-badge').style.background=active?'#e6f0e8':'#fffdf8';c.querySelector('.option-badge').style.fontWeight=active?'700':'400'});nextBtn.disabled=true;nextBtn.classList.add('opacity-50')}
 function submit(){if(selected===null){toast('Pilih satu jawaban terlebih dahulu.');return}if(submitted)return;submitted=true;$('submit-btn').hidden=true;const q=questions[index],right=selected===q.displayAnswer;if(right)correctCount++;feedback.classList.remove('hidden');feedbackTitle.textContent=right?'Hebat, jawabanmu benar!':'Tidak apa-apa, ayo belajar lagi!';feedbackDesc.textContent=(right?'Benar! ':'Jawaban yang tepat adalah “'+q.opts[q.answer]+'”. ')+q.why;feedback.style.background=right?'#e8f0e7':'#f7edc9';feedbackTitle.style.color='#343a36';feedbackDesc.style.color='#424a44';options.querySelectorAll('.option-card').forEach(c=>{c.disabled=true;const correct=Number(c.dataset.index)===q.displayAnswer;if(correct){c.style.background='#e8f0e7';c.style.border='2px solid #668675'}else if(Number(c.dataset.index)===selected){c.style.background='#f7edc9';c.style.border='2px solid #b7a16b'}});nextBtn.disabled=false;nextBtn.classList.remove('opacity-50');nextBtn.querySelector('span').textContent=index===questions.length-1?'Lihat Hasil':'Pertanyaan Berikutnya';nextBtn.dataset.finished=index===questions.length-1?'true':'false';sessionStorage.setItem('learnovaReadingResult',JSON.stringify({story:story.title,correct:correctCount,total:questions.length,finished:false}));}
 let saving=false;
 function setNextLabel(text){const label=nextBtn.querySelector('span');if(label)label.textContent=text}
 async function next(){if(saving)return;if(!submitted){toast('Periksa jawaban terlebih dahulu sebelum lanjut.');return}if(index<questions.length-1){index++;renderQuestion();renderPreview();questionText.scrollIntoView({behavior:'smooth',block:'center'});return}
  saving=true;nextBtn.disabled=true;nextBtn.classList.add('opacity-50');nextBtn.setAttribute('aria-busy','true');setNextLabel('Menyimpan hasil…');const retryBtn=$('retry-btn');if(retryBtn)retryBtn.disabled=true;
  const result={story:story.title,correct:correctCount,total:questions.length,finished:true};
  try{const r=await fetch('api/attempt.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({activity_slug:'reading-buddy',total_questions:questions.length,correct_count:correctCount,score:Math.round(correctCount/questions.length*100),stars_awarded:2,activity_page:'reading-buddy-yuk-ingat-ceritanya.php'})});
   const data=await r.json().catch(()=>({}));if(!r.ok||!data.saved)throw new Error('save_failed');
   sessionStorage.setItem('learnovaReadingResult',JSON.stringify({...result,saved:true}));window.LEARNOVA_AWARD_STARS?.('Reading Buddy',2);setNextLabel('Membuka hasil…');location.href='hasil-reading-buddy.php';
  }catch(_){saving=false;nextBtn.disabled=false;nextBtn.classList.remove('opacity-50');nextBtn.removeAttribute('aria-busy');setNextLabel('Coba simpan lagi');if(retryBtn)retryBtn.disabled=false;
   feedback.classList.remove('hidden');feedbackTitle.textContent='Hasil belum tersimpan';feedbackDesc.textContent='Periksa koneksi internet, lalu tekan “Coba simpan lagi”. Hasilmu belum dicatat sampai penyimpanan berhasil.';feedback.setAttribute('role','alert');toast('Hasil belum tersimpan. Periksa koneksi dan coba lagi.');}
 }
 function speakQuestion(){const q=questions[index];const text=`Pertanyaan ${index+1}. ${q.q} Pilihan A: ${options.querySelector('[data-index="0"] .option-label').textContent}. Pilihan B: ${options.querySelector('[data-index="1"] .option-label').textContent}. Pilihan C: ${options.querySelector('[data-index="2"] .option-label').textContent}.`;if('speechSynthesis'in window){speechSynthesis.cancel();const u=new SpeechSynthesisUtterance(text);u.lang='id-ID';u.rate=(localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : .88);speechSynthesis.speak(u)}else toast('Baca nyaring tidak didukung browser ini.')}
 function toast(msg){let t=document.querySelector('.learnova-access-toast');if(!t){t=document.createElement('div');t.className='learnova-access-toast';t.setAttribute('role','status');document.body.appendChild(t)}t.textContent=msg;t.hidden=false;setTimeout(()=>t.hidden=true,2600)}
 $('audio-inline-btn')?.addEventListener('click',speakQuestion);$('audio-question-btn')?.addEventListener('click',speakQuestion);
 $('submit-btn')?.addEventListener('click',submit);nextBtn?.addEventListener('click',next);
 $('retry-btn')?.addEventListener('click',()=>{if(saving)return;renderQuestion();renderPreview()});
 fetch('api/stories.php',{credentials:'same-origin',headers:{'Accept':'application/json'}})
 .then(r=>{if(!r.ok)throw new Error('stories unavailable');return r.json();})
 .then(data=>{if(!data.ok||!Array.isArray(data.stories)||!data.stories.length)throw new Error('no stories');STORIES=data.stories;if(!STORIES.length)throw new Error('no quiz stories');init();})
 .catch(()=>{if(questionText)questionText.textContent='Kuis cerita belum dapat dimuat dari database.';});
})();</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>