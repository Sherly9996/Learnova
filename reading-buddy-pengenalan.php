<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/reading-buddy-pengenalan.css">
<link rel="stylesheet" href="assets/css/pages/learnova-targeted-media-footer-fix.css?v=20261201-img"></head><body data-page="reading-buddy-pengenalan" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="reading-buddy-pengenalan"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-lg pb-space-xl flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="hidden sm:flex items-center justify-center w-14 h-14 rounded-lg bg-primary-fixed text-on-primary-fixed shadow-sm shrink-0">
<span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">menu_book</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-primary bg-primary-fixed/60 px-space-sm py-0.5 rounded-full">01 / Ruang Baca Tenang</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">•</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Disleksia-Friendly</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">Reading Buddy</h1>
<p class="font-headline-sm text-headline-sm text-secondary">Petualangan Membaca</p>
</div>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-sm rounded-full shadow-sm self-start md:self-auto">
<span class="material-symbols-outlined text-primary text-xl" style="font-variation-settings: 'FILL' 1;">graphic_eq</span>
<span class="font-label-md text-label-md text-on-surface">Tersedia Baca Nyaring &amp; Sorot Kata</span>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<div class="lg:col-span-7 bg-surface-container-lowest rounded-xl shadow-md overflow-hidden flex flex-col justify-between relative">
<div class="reading-buddy-cover-frame relative w-full h-72 sm:h-80 lg:h-96 overflow-hidden">
<img alt="Ilustrasi Petualangan Kiki dan Kupu-Kupu di taman bunga yang hangat" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105" data-alt="Warm, inviting storybook illustration of a cheerful young Indonesian child named Kiki standing in a sunlit botanical flower garden, gently watching a glowing golden and lavender butterfly land near blooming daisies and soft green leaves. Soft editorial minimalism style with warm cream, gentle violet, and sunlit amber tones, calm lighting, no harsh contrast, cozy studio workshop atmosphere." src="./assets/images/learnova-media/reading-buddy-cover.png?v=20261202-cover" onerror="if(!this.dataset.pathTry){this.dataset.pathTry='1';this.src='../assets/images/learnova-media/reading-buddy-cover.png?v=20261202-cover';}else if(this.dataset.pathTry==='1'){this.dataset.pathTry='2';this.src='/learnova/assets/images/learnova-media/reading-buddy-cover.png?v=20261202-cover';}else if(this.dataset.pathTry==='2'){this.dataset.pathTry='3';this.src='/assets/images/learnova-media/reading-buddy-cover.png?v=20261202-cover';}else{this.onerror=null;}" loading="eager" decoding="async" fetchpriority="high"/>
<div class="reading-buddy-cover-overlay absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent"></div>
<div class="absolute top-space-md left-space-md flex flex-wrap gap-space-xs">
<span class="inline-flex items-center gap-1.5 bg-surface-container-lowest/95 backdrop-blur-md text-on-surface font-label-md text-label-md px-space-md py-space-xs rounded-full shadow-sm">
<span class="material-symbols-outlined text-primary text-lg">schedule</span>
              ~5 menit
            </span>
<span class="inline-flex items-center gap-1.5 bg-tertiary-fixed/95 backdrop-blur-md text-on-tertiary-fixed font-label-md text-label-md px-space-md py-space-xs rounded-full shadow-sm">
<span class="material-symbols-outlined text-tertiary text-lg" style="font-variation-settings: 'FILL' 1;">spa</span>
              Pemula / Santai
            </span>
</div>
</div>
<div class="p-space-lg -mt-10 relative z-10 flex flex-col gap-space-md">
<div class="bg-surface-container-low rounded-lg p-space-md shadow-sm flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary">Cerita Pilihan Hari Ini</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Petualangan Kiki dan Kupu-Kupu</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
              Ikuti perjalanan Kiki menemukan kupu-kupu cantik di taman.
            </p>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md pt-space-xs">
<button aria-label="Mulai membaca cerita acak dan latihan soal baru" class="flex items-center justify-center gap-space-sm min-h-[56px] px-space-xl py-space-sm bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-md hover:bg-primary active:translate-y-0.5 transition-all cursor-pointer" data-start-reading="true" id="start-reading-btn" type="button">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
<span>Mulai Membaca</span>
</button>
<div class="flex items-center gap-space-sm bg-surface-container px-space-md py-space-sm rounded-full">
<span class="material-symbols-outlined text-secondary text-xl">auto_awesome</span>
<span class="font-label-md text-label-md text-on-secondary-container">Siap dengan kecepatanmu sendiri</span>
</div>
</div>
</div>
</div>
<div class="lg:col-span-5 flex flex-col gap-space-lg">
<div class="bg-surface-container-low rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-primary-fixed/40 pointer-events-none"></div>
<div class="flex items-center justify-between gap-space-sm relative z-10">
<div class="flex items-center gap-space-sm">
<div class="w-11 h-11 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">psychology</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Tujuan Belajar</h3>
</div>
<svg aria-hidden="true" class="w-10 h-10 text-primary shrink-0" fill="none" viewbox="0 0 40 40">
<circle cx="20" cy="20" r="16" stroke="currentColor" stroke-opacity="0.2" stroke-width="4"></circle>
<circle cx="20" cy="20" r="16" stroke="currentColor" stroke-dasharray="100" stroke-dashoffset="25" stroke-linecap="round" stroke-width="4"></circle>
</svg>
</div>
<p class="font-body-lg text-body-lg text-on-surface-variant relative z-10">
            Melatih fokus membaca dan pemahaman cerita dengan bantuan audio
          </p>
<div class="grid grid-cols-2 gap-space-sm pt-space-xs relative z-10">
<div class="bg-surface-container-lowest rounded-DEFAULT p-space-sm flex items-center gap-space-xs shadow-sm">
<span class="material-symbols-outlined text-primary text-xl">visibility</span>
<span class="font-label-md text-label-md text-on-surface">Fokus Baris</span>
</div>
<div class="bg-surface-container-lowest rounded-DEFAULT p-space-sm flex items-center gap-space-xs shadow-sm">
<span class="material-symbols-outlined text-primary text-xl">record_voice_over</span>
<span class="font-label-md text-label-md text-on-surface">Sorot Kata</span>
</div>
</div>
</div>
<div class="bg-surface-container rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md flex-1">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-xl" style="font-variation-settings: 'FILL' 1;">format_quote</span>
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">Pratinjau Cerita</span>
</div>
<button aria-label="Dengarkan pratinjau cerita" class="flex items-center gap-space-xs px-space-md py-space-xs bg-surface-container-lowest text-on-surface font-label-md text-label-md rounded-full shadow-sm hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors cursor-pointer" id="preview-audio-btn" type="button">
<span class="material-symbols-outlined text-lg" id="preview-audio-icon">volume_up</span>
<span id="preview-audio-label">Dengar</span>
</button>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm">
<p class="font-body-xl text-body-xl text-on-surface leading-relaxed" id="story-preview-text">
<span class="preview-word transition-colors duration-200 rounded px-0.5">Pada</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">suatu</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">pagi,</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">Kiki</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">menemukan</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">seekor</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">kupu-kupu</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">di</span>
<span class="preview-word transition-colors duration-200 rounded px-0.5">taman...</span>
</p>
</div>
<div class="flex items-center justify-between gap-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Ketuk "Dengar" untuk mencoba sorot kata</span>
<span class="font-label-sm text-label-sm text-secondary font-bold">Halaman 1 dari 6</span>
</div>
</div>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-md lg:p-space-lg flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">tips_and_updates</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Tips Nyaman Membaca</span>
<span class="font-body-md text-body-md text-on-surface-variant">Kamu bisa mengaktifkan garis bantu baca atau mengubah ukuran huruf kapan saja di bagian atas.</span>
</div>
</div>
<span class="font-label-md text-label-md text-primary bg-primary-fixed px-space-md py-space-xs rounded-full shrink-0">
        Mode Tenang Aktif
      </span>
</div>
</section>
</div>
<script>
  (function () {
    const previewBtn = document.getElementById('preview-audio-btn');
    const previewIcon = document.getElementById('preview-audio-icon');
    const previewLabel = document.getElementById('preview-audio-label');
    const words = Array.from(document.querySelectorAll('.preview-word'));
    let isPlaying = false;
    let timer = null;
    let currentIndex = 0;

    function resetWords() {
      words.forEach((w) => {
        w.classList.remove('bg-tertiary-fixed', 'text-on-tertiary-fixed', 'font-bold');
      });
    }

    function stopPreview() {
      isPlaying = false;
      clearInterval(timer);
      resetWords();
      currentIndex = 0;
      previewIcon.textContent = 'volume_up';
      previewLabel.textContent = 'Dengar';
    }

    if (previewBtn) {
      previewBtn.addEventListener('click', () => {
        if (isPlaying) {
          stopPreview();
          return;
        }
        isPlaying = true;
        previewIcon.textContent = 'stop_circle';
        previewLabel.textContent = 'Berhenti';

        const highlightStep = () => {
          resetWords();
          if (currentIndex < words.length) {
            words[currentIndex].classList.add('bg-tertiary-fixed', 'text-on-tertiary-fixed', 'font-bold');
            currentIndex++;
          } else {
            stopPreview();
          }
        };

        highlightStep();
        timer = setInterval(highlightStep, 480);
      });
    }

    const startBtn = document.getElementById('start-reading-btn');
    if (startBtn) {
      startBtn.addEventListener('click', () => {
        startBtn.classList.add('scale-95');
        setTimeout(() => {
          startBtn.classList.remove('scale-95');
        }, 150);
      });
    }
  })();
</script><section class="db-practice-entry" aria-label="Latihan soal Reading Buddy"><div><h2>Latihan Soal Tambahan</h2><p>Kerjakan soal yang disiapkan oleh pengajar untuk aktivitas Reading Buddy.</p></div><a class="activity-start-btn" href="latihan.php?activity=reading-buddy">Mulai Latihan Soal →</a></section>
</main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css">
<script>
document.addEventListener('DOMContentLoaded', function () {
  var preview = document.getElementById('story-preview-text');
  if (preview && !preview.textContent.trim()) {
    preview.textContent = 'Pada suatu pagi, Kiki menemukan seekor kupu-kupu di taman...';
  }
});
</script>
</body></html>