<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/hasil-writing-studio.css">
<link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="hasil-writing-studio" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="hasil-writing-studio"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-6xl mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-xl">
<div class="relative overflow-hidden bg-surface-container-lowest rounded-xl shadow-md p-space-lg lg:p-space-xl">
<div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-primary-fixed/40 blur-3xl pointer-events-none"></div>
<div class="absolute -bottom-16 -left-16 w-56 h-56 rounded-full bg-tertiary-fixed/50 blur-3xl pointer-events-none"></div>
<div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-4 flex flex-col items-center justify-center text-center gap-space-md bg-surface-container-low rounded-lg p-space-lg">
<div class="relative flex items-center justify-center w-36 h-36 rounded-full bg-tertiary-fixed shadow-sm">
<svg aria-hidden="true" class="w-24 h-24 text-tertiary" fill="none" viewbox="0 0 96 96" xmlns="http://www.w3.org/2000/svg">
<circle cx="48" cy="48" fill="currentColor" fill-opacity="0.12" r="40"></circle>
<path d="M48 16L55.8 31.8L73.2 34.3L60.6 46.6L63.6 64L48 55.8L32.4 64L35.4 46.6L22.8 34.3L40.2 31.8L48 16Z" fill="currentColor"></path>
<circle cx="48" cy="44" fill="#ffffff" fill-opacity="0.85" r="10"></circle>
<path d="M44 44L47 47L53 41" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
</svg>
<span class="absolute -bottom-2 px-space-md py-1 bg-primary text-on-primary font-label-sm text-label-sm rounded-full shadow-sm">
              Lencana Penulis Hebat
            </span>
</div>
<div class="flex flex-col items-center gap-1 mt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pencapaian Mode</span>
<div class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm">
<span class="material-symbols-outlined text-primary text-xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span class="font-headline-sm text-headline-sm text-on-surface">3 dari 3 mode</span>
</div>
</div>
</div>
<div class="lg:col-span-8 flex flex-col gap-space-md">
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<span class="inline-flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full">
<span class="material-symbols-outlined text-lg">auto_awesome</span>
              Writing Studio
            </span>
<div class="inline-flex items-center gap-space-xs px-space-md py-space-xs bg-tertiary-fixed-dim text-on-tertiary-fixed rounded-full shadow-sm">
<span class="material-symbols-outlined text-xl text-on-tertiary-fixed" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-headline-sm text-headline-sm font-bold" id="star-counter">+2 Bintang</span>
</div>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">
            Aktivitas Menulis Selesai!
          </h1>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-2xl" id="encouragement-text">
            Luar biasa! Kamu telah berlatih menulis huruf, menyusun kata, dan melengkapi cerita dengan penuh percaya diri.
          </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm bg-secondary-fixed hover:bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg rounded-full transition-transform active:translate-y-0.5 cursor-pointer" id="read-aloud-btn" type="button">
<span class="material-symbols-outlined text-xl">volume_up</span>
<span>Dengarkan Pesan</span>
</button>
<span class="font-label-sm text-label-sm text-on-surface-variant hidden" id="audio-status">Sedang membacakan...</span>
</div>
</div>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<div class="lg:col-span-7 bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-lg">
<div class="flex items-center justify-between gap-space-md">
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Ringkasan Belajar</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Apa yang Sudah Kamu Kuasai</h2>
</div>
<div class="relative flex items-center justify-center w-16 h-16 shrink-0">
<svg aria-hidden="true" class="w-16 h-16 -rotate-90 text-primary" viewbox="0 0 64 64">
<circle cx="32" cy="32" fill="none" r="26" stroke="currentColor" stroke-opacity="0.18" stroke-width="6"></circle>
<circle cx="32" cy="32" fill="none" r="26" stroke="currentColor" stroke-dasharray="163.36" stroke-dashoffset="0" stroke-linecap="round" stroke-width="6"></circle>
</svg>
<span class="absolute font-label-md text-label-md text-primary font-bold">100%</span>
</div>
</div>
<div class="flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex items-center gap-space-md transition-transform hover:-translate-y-0.5">
<div class="w-12 h-12 rounded-DEFAULT bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">edit</span>
</div>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-headline-sm text-headline-sm text-on-surface">Menulis Huruf</span>
<span class="font-body-md text-body-md text-on-surface-variant">Bentuk huruf rapi dan konsisten di garis bantu.</span>
</div>
<span class="px-space-sm py-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full shrink-0">+5 <span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex items-center gap-space-md transition-transform hover:-translate-y-0.5">
<div class="w-12 h-12 rounded-DEFAULT bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">spellcheck</span>
</div>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-headline-sm text-headline-sm text-on-surface">Menyusun Kata</span>
<span class="font-body-md text-body-md text-on-surface-variant">Merangkai suku kata menjadi kata bermakna.</span>
</div>
<span class="px-space-sm py-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full shrink-0">+5 <span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex items-center gap-space-md transition-transform hover:-translate-y-0.5">
<div class="w-12 h-12 rounded-DEFAULT bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">menu_book</span>
</div>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-headline-sm text-headline-sm text-on-surface">Melengkapi Cerita</span>
<span class="font-body-md text-body-md text-on-surface-variant">Memilih kata yang tepat untuk menyambung kalimat.</span>
</div>
<span class="px-space-sm py-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full shrink-0">+5 <span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span>
</div>
</div>
</div>
<div class="lg:col-span-5 bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col justify-between gap-space-lg">
<div class="flex flex-col gap-space-md">
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Rekomendasi Selanjutnya</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Number Explorer — Dunia Angka</h2>
</div>
<div class="relative w-full h-44 rounded-lg overflow-hidden bg-surface-container">
<img alt="Ilustrasi Number Explorer — Dunia Angka" class="w-full h-full object-cover" data-alt="A calm, warm, inviting editorial illustration of friendly wooden number blocks and gentle geometric shapes floating in a sunlit studio workshop with soft lilac, warm cream, and muted yellow tones, designed for children aged 7 to 12, peaceful atmosphere, no clutter" src="assets/images/generated/C.png"/>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
            Yuk, lanjutkan petualanganmu mengenal pola bilangan dan berhitung dengan balok visual yang menyenangkan!
          </p>
</div>
<div class="flex flex-col gap-space-sm pt-space-xs">
<a class="w-full min-h-[52px] px-space-lg py-space-sm bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-md flex items-center justify-center gap-space-xs transition-all active:translate-y-0.5" data-path="number-explorer" href="number-explorer-pengenalan.php">
<span>Aktivitas Berikutnya</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
<a class="w-full min-h-[48px] px-space-lg py-space-sm bg-secondary-fixed hover:bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg rounded-full flex items-center justify-center gap-space-xs transition-all active:translate-y-0.5" data-path="writing-studio" href="writing-studio-ayo-menulis.php">
<span class="material-symbols-outlined text-xl">replay</span>
<span>Ulangi Aktivitas</span>
</a>
<a class="w-full min-h-[48px] px-space-lg py-space-sm bg-transparent hover:bg-surface-container text-primary font-label-lg text-label-lg rounded-full flex items-center justify-center gap-space-xs transition-colors" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">
<span class="material-symbols-outlined text-xl">home</span>
<span>Kembali ke Learning Hub</span>
</a>
</div>
</div>
</div>
</section>
</div>
<script>
  (function () {
    const starCounter = document.getElementById('star-counter');
    if (starCounter) {
      let current = 0;
      const target = 2;
      const stepTime = 45;
      const timer = setInterval(() => {
        current += 1;
        starCounter.textContent = '+' + current + ' Bintang';
        if (current >= target) {
          clearInterval(timer);
        }
      }, stepTime);
    }

    const readBtn = document.getElementById('read-aloud-btn');
    const encouragementEl = document.getElementById('encouragement-text');
    const audioStatus = document.getElementById('audio-status');

    if (readBtn && encouragementEl && 'speechSynthesis' in window) {
      readBtn.addEventListener('click', () => {
        window.speechSynthesis.cancel();
        const text = 'Aktivitas Menulis Selesai! ' + encouragementEl.textContent.trim();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'id-ID';
        utterance.rate = (localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : 0.9);
        utterance.onstart = () => {
          if (audioStatus) audioStatus.classList.remove('hidden');
        };
        utterance.onend = () => {
          if (audioStatus) audioStatus.classList.add('hidden');
        };
        window.speechSynthesis.speak(utterance);
      });
    }
  })();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"><script src="assets/js/learnova-pdf-result-summary.js"></script></body></html>