<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/writing-studio-ayo-menulis.css">
<link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="writing-studio-ayo-menulis" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="writing-studio-ayo-menulis"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-lg lg:py-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-space-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="px-space-md py-space-xs bg-primary-fixed text-on-primary-fixed font-label-md text-label-md rounded-full">
            01 / Studio Menulis
          </span>
<span class="font-label-md text-label-md text-secondary">
            Ramah Disgrafia
          </span>
</div>
<div class="flex flex-col gap-space-xs">
<p class="font-headline-md text-headline-md text-primary">
            Ayo Menulis!
          </p>
<h1 class="font-display-lg text-display-lg text-on-surface">
            Writing Studio
          </h1>
</div>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-xl">
          Latih kemampuan menulis dengan cara yang santai, bertahap, dan menyenangkan tanpa rasa lelah.
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<div class="flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-lowest rounded-full shadow-sm">
<span class="material-symbols-outlined text-primary text-xl">schedule</span>
<span class="font-label-md text-label-md text-on-surface">~10 Menit</span>
</div>
<div class="flex items-center gap-space-xs px-space-md py-space-sm bg-tertiary-fixed text-on-tertiary-fixed rounded-full shadow-sm">
<span class="material-symbols-outlined text-tertiary text-xl">spa</span>
<span class="font-label-md text-label-md">Santai &amp; Bertahap</span>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-md pt-space-sm">
<a class="inline-flex items-center justify-center gap-space-sm px-space-xl py-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-md hover:bg-primary active:translate-y-0.5 transition-all min-h-[56px]" href="writing-studio-latihan-menulis-huruf.php" id="start-writing-cta">
<span>Mulai Menulis</span>
<span class="material-symbols-outlined text-xl">edit_note</span>
</a>
<button aria-label="Dengarkan pengenalan Writing Studio" class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-md bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg rounded-full shadow-sm hover:bg-secondary-container active:translate-y-0.5 transition-all min-h-[56px]" id="listen-intro-btn" type="button">
<span class="material-symbols-outlined text-xl">volume_up</span>
<span>Dengarkan</span>
</button>
</div>
</div>
<div class="lg:col-span-6 relative">
<div class="relative bg-surface-container-lowest rounded-xl p-space-md shadow-md overflow-hidden">
<div class="relative rounded-lg overflow-hidden aspect-[4/3] bg-surface-container">
<img alt="Ilustrasi pensil dan papan tulis yang ramah di Writing Studio" class="w-full h-full object-cover" data-alt="A warm, inviting 3D clay-style illustration of a friendly smiling wooden pencil and a soft lavender-tinted chalkboard on a cozy study desk. Soft natural morning light, pastel lilac, warm cream, and soft gold accents, calming studio workshop atmosphere, high clarity, zero visual clutter, designed for children aged 7 to 12." src="assets/images/generated/AA.png"/>
</div>
<div class="mt-space-md flex items-center justify-between gap-space-sm bg-surface-container-low rounded-lg p-space-md">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">target</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-secondary">Tujuan Belajar</span>
<span class="font-body-md text-body-md text-on-surface truncate">Melatih kelenturan tangan &amp; merangkai kata</span>
</div>
</div>
<svg aria-hidden="true" class="w-12 h-12 text-primary shrink-0" fill="none" viewbox="0 0 48 48">
<circle cx="24" cy="24" r="20" stroke="currentColor" stroke-opacity="0.2" stroke-width="4"></circle>
<circle cx="24" cy="24" r="20" stroke="currentColor" stroke-dasharray="125.6" stroke-dashoffset="38" stroke-linecap="round" stroke-width="4" transform="rotate(-90 24 24)"></circle>
</svg>
</div>
</div>
</div>
</div>
</section>
<section class="w-full bg-surface-container-low py-space-xl">
<div class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-primary uppercase">Pilih Cara Belajarmu</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            3 Mode Belajar Menyenangkan
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          Kamu bisa memilih salah satu mode di bawah ini sesuai kenyamananmu hari ini.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<button class="mode-card text-left w-full bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-space-md group focus:outline-none" data-mode="Letter Tracing" data-href="writing-studio-latihan-menulis-huruf.php" type="button">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-14 h-14 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-3xl">gesture</span>
</div>
<span class="px-space-sm py-space-xs bg-surface-container text-on-surface-variant font-label-sm text-label-sm rounded-full">
                Mode 01
              </span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">
                Letter Tracing
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Ikuti pola huruf dengan panduan titik-titik lembut
              </p>
</div>
</div>
<div class="flex items-center justify-between pt-space-sm bg-surface-container-low rounded-lg px-space-md py-space-sm">
<span class="font-label-md text-label-md text-primary">Fokus: Bentuk Huruf</span>
<span class="material-symbols-outlined text-primary text-xl">arrow_forward</span>
</div>
</button>
<button class="mode-card text-left w-full bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-space-md group focus:outline-none" data-mode="Word Building" data-href="writing-studio-susun-kata-bola.php" type="button">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-14 h-14 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-3xl">extension</span>
</div>
<span class="px-space-sm py-space-xs bg-surface-container text-on-surface-variant font-label-sm text-label-sm rounded-full">
                Mode 02
              </span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">
                Word Building
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Susun kepingan huruf menjadi kata utuh
              </p>
</div>
</div>
<div class="flex items-center justify-between pt-space-sm bg-surface-container-low rounded-lg px-space-md py-space-sm">
<span class="font-label-md text-label-md text-secondary">Fokus: Rangkai Kata</span>
<span class="material-symbols-outlined text-secondary text-xl">arrow_forward</span>
</div>
</button>
<button class="mode-card text-left w-full bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-space-md group focus:outline-none" data-mode="Guided Writing" data-href="writing-studio-menulis-terpandu.php" type="button">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-14 h-14 rounded-lg bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-3xl">mic_none</span>
</div>
<span class="px-space-sm py-space-xs bg-surface-container text-on-surface-variant font-label-sm text-label-sm rounded-full">
                Mode 03
              </span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">
                Guided Writing
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Lengkapi kalimat dengan bantuan teks atau suara
              </p>
</div>
</div>
<div class="flex items-center justify-between pt-space-sm bg-surface-container-low rounded-lg px-space-md py-space-sm">
<span class="font-label-md text-label-md text-tertiary">Fokus: Kalimat Utuh</span>
<span class="material-symbols-outlined text-tertiary text-xl">arrow_forward</span>
</div>
</button>
</div>
<div class="bg-surface-container rounded-lg p-space-md flex items-center justify-between gap-space-md" id="mode-feedback">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-2xl">auto_awesome</span>
<span class="font-body-md text-body-md text-on-surface">
            Mode aktif: <strong class="text-primary" id="selected-mode-label">Letter Tracing</strong> — siap dimulai kapan saja!
          </span>
</div>
<a class="px-space-lg py-space-sm bg-primary-container text-on-primary font-label-md text-label-md rounded-full shadow-sm hover:bg-primary transition-colors shrink-0" href="writing-studio-latihan-menulis-huruf.php" id="mode-start-cta">
          Mulai Menulis
        </a>
</div>
</div>
</section>
</div>
<script>
  (function () {
    const modeCards = document.querySelectorAll('.mode-card');
    const selectedLabel = document.getElementById('selected-mode-label');
    const listenBtn = document.getElementById('listen-intro-btn');

    const modeRoutes = {
      'Letter Tracing': 'writing-studio-latihan-menulis-huruf.php',
      'Word Building': 'writing-studio-susun-kata-bola.php',
      'Guided Writing': 'writing-studio-menulis-terpandu.php'
    };

    modeCards.forEach((card) => {
      card.addEventListener('click', () => {
        const modeName = card.getAttribute('data-mode');
        const destination = card.getAttribute('data-href') || modeRoutes[modeName];
        if (destination) {
          window.location.href = destination;
        }
      });
    });

    if (listenBtn && 'speechSynthesis' in window) {
      listenBtn.addEventListener('click', () => {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(
          'Ayo Menulis di Writing Studio! Latih kemampuan menulis dengan cara yang santai, bertahap, dan menyenangkan tanpa rasa lelah.'
        );
        utterance.lang = 'id-ID';
        utterance.rate = (localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : 0.92);
        window.speechSynthesis.speak(utterance);
      });
    }
  })();
</script><section class="db-practice-entry" aria-label="Latihan soal Writing Studio"><div><h2>Latihan Soal Tambahan</h2><p>Kerjakan soal yang disiapkan oleh pengajar untuk aktivitas Writing Studio.</p></div><a class="activity-start-btn" href="latihan.php?activity=writing-studio">Mulai Latihan Soal →</a></section>
</main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>