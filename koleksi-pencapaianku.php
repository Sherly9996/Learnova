<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/koleksi-pencapaianku.css">
</head><body data-page="koleksi-pencapaianku" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="koleksi-pencapaianku"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-widest">RUANG APRESIASI</span>
<span class="font-label-sm text-label-sm text-outline">•</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">PENCAPAIAN BELAJAR</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">Koleksi Pencapaianku</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
          Setiap langkah kecilmu sangat berarti. Lihat lencana yang sudah kamu kumpulkan dan temukan tantangan seru berikutnya!
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs" id="badge-filters">
<button class="filter-btn min-h-[48px] px-space-lg py-space-xs rounded-full bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md transition-transform active:translate-y-0.5 cursor-pointer" data-filter="all" type="button">
            Semua Lencana (5)
          </button>
<button class="filter-btn min-h-[48px] px-space-lg py-space-xs rounded-full bg-surface-container text-on-surface font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-transform active:translate-y-0.5 cursor-pointer" data-filter="earned" type="button">
            Sudah Diraih (3)
          </button>
<button class="filter-btn min-h-[48px] px-space-lg py-space-xs rounded-full bg-surface-container text-on-surface font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-transform active:translate-y-0.5 cursor-pointer" data-filter="locked" type="button">
            Belum Terbuka (2)
          </button>
</div>
</div>
<div class="lg:col-span-5">
<div class="bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-lg shadow-md flex items-center justify-between gap-space-md relative overflow-hidden">
<div class="flex flex-col gap-space-xs min-w-0 z-10">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-tertiary-fixed-variant">Progres Koleksi</span>
<div class="font-headline-lg text-headline-lg text-on-tertiary-fixed">3 dari 5 Lencana</div>
<p class="font-body-md text-body-md text-on-tertiary-fixed-variant">
              Kamu sudah mengumpulkan <strong class="font-bold">128 Bintang</strong> minggu ini!
            </p>
</div>
<div class="relative w-24 h-24 shrink-0 flex items-center justify-center z-10">
<svg class="w-24 h-24 -rotate-90 text-tertiary" viewbox="0 0 100 100">
<circle cx="50" cy="50" fill="none" r="40" stroke="currentColor" stroke-opacity="0.2" stroke-width="10"></circle>
<circle cx="50" cy="50" fill="none" r="40" stroke="currentColor" stroke-dasharray="251.2" stroke-dashoffset="100.48" stroke-linecap="round" stroke-width="10"></circle>
</svg>
<span class="absolute font-headline-sm text-headline-sm text-on-tertiary-fixed font-bold">60%</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-lg bg-gradient-to-br from-tertiary-fixed/35 via-surface-container-lowest to-primary-fixed/30" id="badge-preview-card">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-4 flex flex-col items-center text-center gap-space-md bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-lg shadow-sm">
<div class="w-28 h-28 rounded-full bg-tertiary-fixed-dim text-on-tertiary-fixed flex items-center justify-center shadow-md" id="preview-icon-wrap">
<span class="material-symbols-outlined text-6xl" id="preview-icon" style="font-variation-settings: 'FILL' 1;">auto_stories</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="inline-flex items-center justify-center gap-1 px-space-md py-1 rounded-full bg-surface-container-lowest text-on-tertiary-fixed font-label-md text-label-md shadow-sm" id="preview-status-pill">
<span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">verified</span>
              Lencana Sudah Diraih
            </span>
<h2 class="font-headline-lg text-headline-lg text-on-tertiary-fixed pt-space-xs" id="preview-title">Pembaca Hebat</h2>
</div>
<img class="w-full h-36 object-cover rounded-lg shadow-sm" data-alt="Warm, gentle storybook illustration of a cheerful young child reading a glowing purple and warm yellow book in a cozy sunlit studio workshop, soft editorial minimalism style, pastel lilac and cream tones, calming atmosphere" src="assets/images/generated/AN.png"/>
</div>
<div class="lg:col-span-8 flex flex-col gap-space-md min-w-0">
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">PRATINJAU DETAIL LENCANA</span>
<button class="min-h-[48px] px-space-md py-space-xs rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md flex items-center gap-space-xs shadow-sm hover:bg-secondary-container transition-colors cursor-pointer" id="speak-encouragement-btn" type="button">
<span class="material-symbols-outlined text-xl">volume_up</span>
<span>Dengarkan Pesan</span>
</button>
</div>
<p class="font-body-xl text-body-xl text-on-surface" id="preview-desc">
            Kamu telah menyelesaikan 5 cerita interaktif di Reading Buddy dengan tenang dan penuh rasa ingin tahu.
          </p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Syarat Penyelesaian</span>
<p class="font-body-md text-body-md text-on-surface font-semibold" id="preview-req">
                Selesaikan 5 cerita di Reading Buddy menggunakan garis bantu baca.
              </p>
</div>
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Progres Lencana Berikutnya</span>
<span class="font-label-md text-label-md text-primary font-bold" id="preview-progress-text">5 / 5 Selesai</span>
</div>
<div class="w-full h-4 bg-surface-container-highest rounded-full overflow-hidden mt-1">
<div class="h-full bg-primary-container rounded-full transition-all duration-500" id="preview-progress-bar" style="width: 100%;"></div>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant" id="preview-next-hint">
                Target berikutnya: Pembaca Bintang (10 cerita)
              </span>
</div>
</div>
<div class="bg-primary-fixed text-on-primary-fixed rounded-lg p-space-md flex items-start gap-space-md shadow-sm">
<span class="material-symbols-outlined text-3xl text-primary shrink-0" style="font-variation-settings: 'FILL' 1;">favorite</span>
<div class="flex flex-col gap-1 min-w-0">
<span class="font-label-md text-label-md text-on-primary-fixed-variant font-bold">Pesan Penyemangat Untukmu</span>
<p class="font-body-lg text-body-lg text-on-primary-fixed" id="preview-encouragement">
                "Hebat sekali! Kamu membaca dengan sabar kata demi kata. Teruslah menjelajah dunia cerita yang seru!"
              </p>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="flex items-center justify-between mb-space-md">
<h2 class="font-headline-md text-headline-md text-on-surface">Semua Lencana Pencapaian</h2>
<span class="font-label-md text-label-md text-on-surface-variant hidden sm:inline">Ketuk lencana untuk melihat detail</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg" id="badges-grid">
<article class="badge-card cursor-pointer bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-lg shadow-md hover:shadow-xl transition-all flex flex-col justify-between gap-space-md" data-badge-id="pembaca-hebat" data-status="earned">
<div class="flex flex-col gap-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div class="w-16 h-16 rounded-lg bg-tertiary-fixed-dim text-on-tertiary-fixed flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">auto_stories</span>
</div>
<span class="px-space-sm py-1 rounded-full bg-surface-container-lowest text-on-tertiary-fixed font-label-sm text-label-sm shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
              Sudah Diraih
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-tertiary-fixed">Pembaca Hebat</h3>
<p class="font-body-md text-body-md text-on-tertiary-fixed-variant">
            Menyelesaikan 5 cerita interaktif di Reading Buddy dengan tenang dan penuh rasa ingin tahu.
          </p>
</div>
<div class="flex flex-col gap-space-sm">
<div class="bg-surface-container-lowest/70 rounded-DEFAULT p-space-sm">
<span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant block">Syarat Penyelesaian:</span>
<span class="font-label-md text-label-md text-on-tertiary-fixed">5 cerita di Reading Buddy</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-label-sm text-on-tertiary-fixed">
<span>Progres</span>
<span>5 / 5 (100%)</span>
</div>
<div class="w-full h-3 bg-surface-container-lowest/60 rounded-full overflow-hidden">
<div class="h-full bg-tertiary rounded-full" style="width: 100%;"></div>
</div>
</div>
</div>
</article>
<article class="badge-card cursor-pointer bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-lg shadow-md hover:shadow-xl transition-all flex flex-col justify-between gap-space-md" data-badge-id="penjelajah-angka" data-status="earned">
<div class="flex flex-col gap-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div class="w-16 h-16 rounded-lg bg-tertiary-fixed-dim text-on-tertiary-fixed flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">calculate</span>
</div>
<span class="px-space-sm py-1 rounded-full bg-surface-container-lowest text-on-tertiary-fixed font-label-sm text-label-sm shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
              Sudah Diraih
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-tertiary-fixed">Penjelajah Angka</h3>
<p class="font-body-md text-body-md text-on-tertiary-fixed-variant">
            Berhasil menyusun balok angka dan menyelesaikan 10 teka-teki berhitung di Number Explorer.
          </p>
</div>
<div class="flex flex-col gap-space-sm">
<div class="bg-surface-container-lowest/70 rounded-DEFAULT p-space-sm">
<span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant block">Syarat Penyelesaian:</span>
<span class="font-label-md text-label-md text-on-tertiary-fixed">10 latihan balok angka</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-label-sm text-on-tertiary-fixed">
<span>Progres</span>
<span>10 / 10 (100%)</span>
</div>
<div class="w-full h-3 bg-surface-container-lowest/60 rounded-full overflow-hidden">
<div class="h-full bg-tertiary rounded-full" style="width: 100%;"></div>
</div>
</div>
</div>
</article>
<article class="badge-card cursor-pointer bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-lg shadow-md hover:shadow-xl transition-all flex flex-col justify-between gap-space-md" data-badge-id="penulis-kreatif" data-status="earned">
<div class="flex flex-col gap-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div class="w-16 h-16 rounded-lg bg-tertiary-fixed-dim text-on-tertiary-fixed flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">draw</span>
</div>
<span class="px-space-sm py-1 rounded-full bg-surface-container-lowest text-on-tertiary-fixed font-label-sm text-label-sm shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
              Sudah Diraih
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-tertiary-fixed">Penulis Kreatif</h3>
<p class="font-body-md text-body-md text-on-tertiary-fixed-variant">
            Menulis 3 cerita pendek di Writing Studio dengan bantuan garis panduan dan suara ke teks.
          </p>
</div>
<div class="flex flex-col gap-space-sm">
<div class="bg-surface-container-lowest/70 rounded-DEFAULT p-space-sm">
<span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant block">Syarat Penyelesaian:</span>
<span class="font-label-md text-label-md text-on-tertiary-fixed">3 tulisan di Writing Studio</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-label-sm text-on-tertiary-fixed">
<span>Progres</span>
<span>3 / 3 (100%)</span>
</div>
<div class="w-full h-3 bg-surface-container-lowest/60 rounded-full overflow-hidden">
<div class="h-full bg-tertiary rounded-full" style="width: 100%;"></div>
</div>
</div>
</div>
</article>
<article class="badge-card cursor-pointer bg-surface-container-low text-on-surface rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-space-md" data-badge-id="semangat-belajar" data-status="locked">
<div class="flex flex-col gap-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div class="w-16 h-16 rounded-lg bg-surface-container-high text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined text-4xl">local_fire_department</span>
</div>
<span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">lock</span>
              Belum Terbuka
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Semangat Belajar</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Belajar dengan santai selama 7 hari berturut-turut tanpa terburu-buru.
          </p>
</div>
<div class="flex flex-col gap-space-sm">
<div class="bg-surface-container rounded-DEFAULT p-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant block">Syarat Penyelesaian:</span>
<span class="font-label-md text-label-md text-on-surface">Belajar 7 hari berturut-turut</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant">
<span>Progres</span>
<span>5 / 7 Hari (71%)</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-secondary rounded-full" style="width: 71%;"></div>
</div>
</div>
</div>
</article>
<article class="badge-card cursor-pointer bg-surface-container-low text-on-surface rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-space-md" data-badge-id="sahabat-belajar" data-status="locked">
<div class="flex flex-col gap-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div class="w-16 h-16 rounded-lg bg-surface-container-high text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined text-4xl">diversity_3</span>
</div>
<span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">lock</span>
              Belum Terbuka
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Sahabat Belajar</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Membagikan hasil karya atau membaca bersama orang tua dan guru pendamping.
          </p>
</div>
<div class="flex flex-col gap-space-sm">
<div class="bg-surface-container rounded-DEFAULT p-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant block">Syarat Penyelesaian:</span>
<span class="font-label-md text-label-md text-on-surface">3 sesi belajar bersama pendamping</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant">
<span>Progres</span>
<span>1 / 3 Sesi (33%)</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-secondary rounded-full" style="width: 33%;"></div>
</div>
</div>
</div>
</article>
</div>
</section>
</div>
<script>
  (function () {
    const badgeData = {
      "pembaca-hebat": {
        title: "Pembaca Hebat",
        status: "earned",
        icon: "auto_stories",
        desc: "Kamu telah menyelesaikan 5 cerita interaktif di Reading Buddy dengan tenang dan penuh rasa ingin tahu.",
        req: "Selesaikan 5 cerita di Reading Buddy menggunakan garis bantu baca.",
        progressText: "5 / 5 Selesai",
        progressPct: "100%",
        nextHint: "Target berikutnya: Pembaca Bintang (10 cerita)",
        encouragement: "\"Hebat sekali! Kamu membaca dengan sabar kata demi kata. Teruslah menjelajah dunia cerita yang seru!\""
      },
      "penjelajah-angka": {
        title: "Penjelajah Angka",
        status: "earned",
        icon: "calculate",
        desc: "Kamu berhasil menyusun balok angka dan menyelesaikan 10 teka-teki berhitung di Number Explorer.",
        req: "Selesaikan 10 latihan balok angka di Number Explorer.",
        progressText: "10 / 10 Selesai",
        progressPct: "100%",
        nextHint: "Target berikutnya: Ahli Pola Angka (20 latihan)",
        encouragement: "\"Luar biasa! Kamu membuktikan bahwa angka bisa menjadi teman bermain yang menyenangkan.\""
      },
      "penulis-kreatif": {
        title: "Penulis Kreatif",
        status: "earned",
        icon: "draw",
        desc: "Kamu telah menulis 3 cerita pendek di Writing Studio dengan bantuan garis panduan dan suara ke teks.",
        req: "Buat 3 tulisan kreatif di Writing Studio.",
        progressText: "3 / 3 Selesai",
        progressPct: "100%",
        nextHint: "Target berikutnya: Pengarang Cilik (6 tulisan)",
        encouragement: "\"Imajinasimu sangat indah! Setiap kata yang kamu tulis adalah karya yang patut dibanggakan.\""
      },
      "semangat-belajar": {
        title: "Semangat Belajar",
        status: "locked",
        icon: "local_fire_department",
        desc: "Belajar dengan santai selama 7 hari berturut-turut tanpa terburu-buru.",
        req: "Kunjungi ruang belajar dan selesaikan 1 aktivitas selama 7 hari berturut-turut.",
        progressText: "5 / 7 Hari",
        progressPct: "71%",
        nextHint: "Tinggal 2 hari lagi untuk membuka lencana ini!",
        encouragement: "\"Kamu sudah berjalan sejauh 5 hari! Sedikit lagi lencana Semangat Belajar akan menjadi milikmu.\""
      },
      "sahabat-belajar": {
        title: "Sahabat Belajar",
        status: "locked",
        icon: "diversity_3",
        desc: "Membagikan hasil karya atau membaca bersama orang tua dan guru pendamping.",
        req: "Lakukan 3 sesi belajar bersama orang tua atau guru pendamping.",
        progressText: "1 / 3 Sesi",
        progressPct: "33%",
        nextHint: "Ajak orang tua atau gurumu untuk 2 sesi lagi!",
        encouragement: "\"Belajar bersama orang tersayang selalu terasa lebih hangat. Teruslah berbagi ceritamu!\""
      }
    };

    const filterButtons = document.querySelectorAll(".filter-btn");
    const badgeCards = document.querySelectorAll(".badge-card");

    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const filter = btn.getAttribute("data-filter");
        filterButtons.forEach((b) => {
          b.classList.remove("bg-primary-container", "text-on-primary", "shadow-md");
          b.classList.add("bg-surface-container", "text-on-surface", "shadow-sm");
        });
        btn.classList.remove("bg-surface-container", "text-on-surface", "shadow-sm");
        btn.classList.add("bg-primary-container", "text-on-primary", "shadow-md");

        badgeCards.forEach((card) => {
          const status = card.getAttribute("data-status");
          if (filter === "all" || filter === status) {
            card.style.display = "flex";
          } else {
            card.style.display = "none";
          }
        });
      });
    });

    const previewTitle = document.getElementById("preview-title");
    const previewIcon = document.getElementById("preview-icon");
    const previewStatusPill = document.getElementById("preview-status-pill");
    const previewDesc = document.getElementById("preview-desc");
    const previewReq = document.getElementById("preview-req");
    const previewProgressText = document.getElementById("preview-progress-text");
    const previewProgressBar = document.getElementById("preview-progress-bar");
    const previewNextHint = document.getElementById("preview-next-hint");
    const previewEncouragement = document.getElementById("preview-encouragement");
    const previewCard = document.getElementById("badge-preview-card");

    badgeCards.forEach((card) => {
      card.addEventListener("click", () => {
        const id = card.getAttribute("data-badge-id");
        const data = badgeData[id];
        if (!data) return;

        previewTitle.textContent = data.title;
        previewIcon.textContent = data.icon;
        previewDesc.textContent = data.desc;
        previewReq.textContent = data.req;
        previewProgressText.textContent = data.progressText;
        previewProgressBar.style.width = data.progressPct;
        previewNextHint.textContent = data.nextHint;
        previewEncouragement.textContent = data.encouragement;

        if (data.status === "earned") {
          previewStatusPill.innerHTML = '<span class="material-symbols-outlined text-base" style="font-variation-settings: \'FILL\' 1;">verified</span> Lencana Sudah Diraih';
        } else {
          previewStatusPill.innerHTML = '<span class="material-symbols-outlined text-base">lock</span> Masih Dalam Proses';
        }

        previewCard.scrollIntoView({ behavior: "smooth", block: "nearest" });
      });
    });

    const speakBtn = document.getElementById("speak-encouragement-btn");
    if (speakBtn) {
      speakBtn.addEventListener("click", () => {
        if ("speechSynthesis" in window) {
          window.speechSynthesis.cancel();
          const utterance = new SpeechSynthesisUtterance(
            previewTitle.textContent + ". " + previewEncouragement.textContent
          );
          utterance.lang = "id-ID";
          utterance.rate = (localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : 0.9);
          window.speechSynthesis.speak(utterance);
        }
      });
    }
  })();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>