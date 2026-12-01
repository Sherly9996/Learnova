<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/number-explorer-pengenalan.css">
</head><body data-page="number-explorer-pengenalan" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="number-explorer-pengenalan"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs">
<span class="px-space-md py-space-xs rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md shadow-sm">
            Dunia Angka
          </span>
<span class="px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
            Modul Visual
          </span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">
          Number Explorer
        </h1>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-xl">
          Kenali angka melalui permainan visual yang menyenangkan.
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<div class="flex items-center gap-space-xs px-space-md py-space-sm rounded-DEFAULT bg-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-primary text-2xl">schedule</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Estimasi Durasi</span>
<span class="font-label-lg text-label-lg text-on-surface">~5 menit</span>
</div>
</div>
<div class="flex items-center gap-space-xs px-space-md py-space-sm rounded-DEFAULT bg-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-tertiary text-2xl" style="font-variation-settings: 'FILL' 1;">spa</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Tingkat Kesulitan</span>
<span class="font-label-lg text-label-lg text-on-surface">Santai • Bebas Timer</span>
</div>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-md pt-space-md">
<a class="inline-flex items-center justify-center gap-space-sm min-h-14 px-space-xl py-space-sm rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary transition-all active:translate-y-0.5" href="number-explorer-ayo-belajar-penjumlahan.php" id="start-addition-cta">
<span>Mulai Penjumlahan</span>
<span class="material-symbols-outlined text-2xl" aria-hidden="true">add</span>
</a>
<a class="inline-flex items-center justify-center gap-space-sm min-h-14 px-space-xl py-space-sm rounded-full bg-surface-container-lowest text-on-surface border-2 border-primary-container font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-all active:translate-y-0.5" href="number-explorer-belajar-pengurangan.php" id="start-subtraction-cta">
<span>Mulai Pengurangan</span>
<span class="material-symbols-outlined text-2xl" aria-hidden="true">remove</span>
</a>
<button aria-label="Dengarkan pengenalan Number Explorer" class="inline-flex items-center justify-center gap-space-xs min-h-14 px-space-md py-space-sm rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md shadow-sm hover:bg-secondary-container transition-all active:translate-y-0.5" id="btn-audio-intro" type="button">
<span class="material-symbols-outlined text-2xl">volume_up</span>
<span id="audio-btn-text">Dengarkan</span>
</button>
</div>
</div>
<div class="lg:col-span-6 relative">
<div class="relative rounded-xl bg-surface-container-low p-space-lg shadow-md overflow-hidden">
<div class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-tertiary-fixed/40 blur-2xl pointer-events-none"></div>
<div class="absolute -bottom-12 -left-12 w-48 h-48 rounded-full bg-secondary-fixed/50 blur-2xl pointer-events-none"></div>
<img class="w-full h-80 lg:h-96 object-cover rounded-lg shadow-sm relative z-10" data-alt="Soft tactile wooden and matte-finish number blocks arranged playfully on a warm cream studio table. The blocks are colored in calming Muted Blue (#A9C8E8) and Warm Yellow (#F4C96B) with rounded edges, showing gentle raised numerals 1, 2, 3, and 5. Soft natural morning sunlight casts gentle shadows, creating a serene, inviting, and sensory-friendly educational atmosphere." src="assets/images/generated/AX.png"/>
<div class="mt-space-md flex items-center justify-between gap-space-sm relative z-10">
<div class="flex items-center gap-space-xs">
<span class="w-4 h-4 rounded-full bg-secondary-fixed-dim inline-block"></span>
<span class="w-4 h-4 rounded-full bg-tertiary-fixed-dim inline-block"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Balok Angka Konkret</span>
</div>
<span class="font-label-sm text-label-sm text-primary">Visual Tenang</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<div class="lg:col-span-5 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<div class="w-14 h-14 rounded-DEFAULT bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-3xl">lightbulb</span>
</div>
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Tujuan Pembelajaran</span>
<h2 class="font-headline-md text-headline-md text-on-surface">
            Belajar Tanpa Terburu-buru
          </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
            Memahami konsep penjumlahan dan pengurangan secara konkret tanpa hafalan cepat.
          </p>
</div>
<div class="bg-surface-container-low rounded-DEFAULT p-space-md flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary text-xl shrink-0 mt-0.5">verified</span>
<p class="font-body-md text-body-md text-on-surface-variant">
            Setiap angka direpresentasikan dengan balok warna yang bisa disentuh dan digabungkan, membantu otak melihat pola dengan nyaman.
          </p>
</div>
</div>
<div class="lg:col-span-7 bg-surface-container rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<div>
<span class="font-label-sm text-label-sm text-on-secondary-container uppercase tracking-wider">Coba Sentuh Baloknya</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
              Lihat Bagaimana Angka Bekerja
            </h3>
</div>
<button class="px-space-md py-space-xs rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-surface-container-high transition-colors min-h-12" id="btn-reset-blocks" type="button">
            Atur Ulang
          </button>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col gap-space-md">
<div class="flex flex-wrap items-center justify-center gap-space-sm min-h-24" id="block-stage">
<button class="block-chip min-h-14 px-space-lg py-space-sm rounded-DEFAULT bg-secondary-fixed text-on-secondary-fixed font-headline-md text-headline-md shadow-sm hover:scale-105 transition-transform" data-val="2" type="button">
              2
            </button>
<span class="font-headline-lg text-headline-lg text-on-surface-variant">+</span>
<button class="block-chip min-h-14 px-space-lg py-space-sm rounded-DEFAULT bg-tertiary-fixed text-on-tertiary-fixed font-headline-md text-headline-md shadow-sm hover:scale-105 transition-transform" data-val="3" type="button">
              3
            </button>
<span class="font-headline-lg text-headline-lg text-on-surface-variant">=</span>
<div class="min-h-14 px-space-lg py-space-sm rounded-DEFAULT bg-primary-fixed text-on-primary-fixed font-headline-md text-headline-md flex items-center justify-center" id="block-result">
              5
            </div>
</div>
<div class="flex flex-wrap items-center justify-center gap-space-sm pt-space-xs" id="visual-dots">
<div class="flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-secondary-fixed/50">
<span class="w-4 h-4 rounded-full bg-secondary"></span>
<span class="w-4 h-4 rounded-full bg-secondary"></span>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">+</span>
<div class="flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-tertiary-fixed/70">
<span class="w-4 h-4 rounded-full bg-tertiary"></span>
<span class="w-4 h-4 rounded-full bg-tertiary"></span>
<span class="w-4 h-4 rounded-full bg-tertiary"></span>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">=</span>
<div class="flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-primary-fixed">
<span class="w-4 h-4 rounded-full bg-primary"></span>
<span class="w-4 h-4 rounded-full bg-primary"></span>
<span class="w-4 h-4 rounded-full bg-primary"></span>
<span class="w-4 h-4 rounded-full bg-primary"></span>
<span class="w-4 h-4 rounded-full bg-primary"></span>
</div>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant text-center">
          Ketuk balok angka di atas untuk melihat jumlah titiknya berubah secara langsung.
        </p>
</div>
</div>
</section>
</div>
<script>
  (function() {
    const audioBtn = document.getElementById('btn-audio-intro');
    const audioBtnText = document.getElementById('audio-btn-text');
    let isSpeaking = false;

    if (audioBtn) {
      audioBtn.addEventListener('click', function() {
        if ('speechSynthesis' in window) {
          if (isSpeaking) {
            window.speechSynthesis.cancel();
            isSpeaking = false;
            audioBtnText.textContent = 'Dengarkan';
            return;
          }
          const text = 'Number Explorer. Dunia Angka. Kenali angka melalui permainan visual yang menyenangkan. Tujuan pembelajaran: Memahami konsep penjumlahan dan pengurangan secara konkret tanpa hafalan cepat.';
          const utterance = new SpeechSynthesisUtterance(text);
          utterance.lang = 'id-ID';
          utterance.rate = (localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : 0.9);
          utterance.onend = function() {
            isSpeaking = false;
            audioBtnText.textContent = 'Dengarkan';
          };
          isSpeaking = true;
          audioBtnText.textContent = 'Berhenti';
          window.speechSynthesis.speak(utterance);
        } else {
          audioBtnText.textContent = 'Suara Aktif';
          setTimeout(() => { audioBtnText.textContent = 'Dengarkan'; }, 2000);
        }
      });
    }

    const blockChips = document.querySelectorAll('.block-chip');
    const blockResult = document.getElementById('block-result');
    const visualDots = document.getElementById('visual-dots');
    const resetBtn = document.getElementById('btn-reset-blocks');

    function renderDots(a, b) {
      const sum = a + b;
      blockResult.textContent = sum;
      
      let dotsA = '';
      for (let i = 0; i < a; i++) dotsA += '<span class="w-4 h-4 rounded-full bg-secondary"></span>';
      
      let dotsB = '';
      for (let i = 0; i < b; i++) dotsB += '<span class="w-4 h-4 rounded-full bg-tertiary"></span>';
      
      let dotsSum = '';
      for (let i = 0; i < sum; i++) dotsSum += '<span class="w-4 h-4 rounded-full bg-primary"></span>';

      visualDots.innerHTML = `
        <div class="flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-secondary-fixed/50">${dotsA}</div>
        <span class="font-label-md text-label-md text-on-surface-variant">+</span>
        <div class="flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-tertiary-fixed/70">${dotsB}</div>
        <span class="font-label-md text-label-md text-on-surface-variant">=</span>
        <div class="flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-primary-fixed">${dotsSum}</div>
      `;
    }

    blockChips.forEach((chip) => {
      chip.addEventListener('click', function() {
        let current = parseInt(this.dataset.val, 10);
        current = current >= 5 ? 1 : current + 1;
        this.dataset.val = current;
        this.textContent = current;
        
        const valA = parseInt(blockChips[0].dataset.val, 10);
        const valB = parseInt(blockChips[1].dataset.val, 10);
        renderDots(valA, valB);
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', function() {
        blockChips[0].dataset.val = 2;
        blockChips[0].textContent = '2';
        blockChips[1].dataset.val = 3;
        blockChips[1].textContent = '3';
        renderDots(2, 3);
      });
    }
  })();
</script><section class="db-practice-entry" aria-label="Latihan soal Number Explorer"><div><h2>Latihan Soal Tambahan</h2><p>Kerjakan soal yang disiapkan oleh pengajar untuk aktivitas Number Explorer.</p></div><a class="activity-start-btn" href="latihan.php?activity=number-explorer">Mulai Latihan Soal →</a></section>
</main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>