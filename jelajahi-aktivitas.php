<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/jelajahi-aktivitas.css">
</head><body data-page="jelajahi-aktivitas" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="jelajahi-aktivitas"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-[1240px] mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs bg-secondary-fixed text-on-secondary-fixed rounded-full w-fit">
<span class="material-symbols-outlined text-base leading-none" style="font-variation-settings: 'FILL' 1;">explore</span>
<span class="font-label-sm text-label-sm">PERPUSTAKAAN BELAJAR</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">Jelajahi Aktivitas</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">Temukan aktivitas belajar yang paling nyaman untukmu hari ini.</p>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-lowest px-space-md py-space-sm rounded-lg shadow-sm">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Semangat Belajar</span>
<span class="font-headline-sm text-headline-sm text-on-surface">0 Hari Berturut-turut</span>
</div>
</div>
</div>
<div class="mt-space-lg bg-surface-container-lowest p-space-md lg:p-space-lg rounded-lg shadow-sm flex flex-col gap-space-md">
<div class="relative flex items-center w-full">
<span class="material-symbols-outlined absolute left-5 text-primary text-2xl pointer-events-none">search</span>
<input aria-label="Cari aktivitas belajar" class="w-full min-h-[56px] pl-14 pr-28 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-lg text-body-lg rounded-full focus:outline-none focus:bg-surface-container transition-colors" id="search-input" placeholder="Cari cerita, angka, atau latihan huruf..." type="text"/>
<button aria-label="Hapus pencarian" class="hidden absolute right-16 p-2 text-on-surface-variant hover:text-on-surface rounded-full transition-colors" id="clear-search" type="button">
<span class="material-symbols-outlined text-xl">close</span>
</button>
<button aria-label="Cari dengan suara" class="absolute right-2 w-12 h-12 rounded-full bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-container flex items-center justify-center transition-transform active:scale-95" title="Cari dengan suara" type="button">
<span class="material-symbols-outlined text-xl">mic</span>
</button>
</div>
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div aria-label="Filter Kategori" class="flex flex-wrap items-center gap-space-xs" role="group">
<span class="font-label-md text-label-md text-on-surface-variant mr-space-xs">Kategori:</span>
<button class="filter-btn active-filter min-h-[48px] px-space-md py-space-xs rounded-full font-label-md text-label-md bg-primary-container text-on-primary shadow-sm transition-all cursor-pointer" data-filter-type="category" data-filter-value="Semua" type="button">Semua</button>
<button class="filter-btn min-h-[48px] px-space-md py-space-xs rounded-full font-label-md text-label-md bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer flex items-center gap-space-xs" data-filter-type="category" data-filter-value="Membaca" type="button">
<span class="material-symbols-outlined text-lg">menu_book</span>
<span>Membaca</span>
</button>
<button class="filter-btn min-h-[48px] px-space-md py-space-xs rounded-full font-label-md text-label-md bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer flex items-center gap-space-xs" data-filter-type="category" data-filter-value="Berhitung" type="button">
<span class="material-symbols-outlined text-lg">calculate</span>
<span>Berhitung</span>
</button>
<button class="filter-btn min-h-[48px] px-space-md py-space-xs rounded-full font-label-md text-label-md bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer flex items-center gap-space-xs" data-filter-type="category" data-filter-value="Menulis" type="button">
<span class="material-symbols-outlined text-lg">edit_note</span>
<span>Menulis</span>
</button>
</div>
<div class="flex flex-wrap items-center gap-space-sm">
<div aria-label="Filter Tingkat Kesulitan" class="flex flex-wrap items-center gap-space-xs" role="group">
<span class="font-label-md text-label-md text-on-surface-variant mr-1">Tingkat:</span>
<button class="filter-btn min-h-[44px] px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer" data-filter-type="difficulty" data-filter-value="Santai" type="button">Santai</button>
<button class="filter-btn min-h-[44px] px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer" data-filter-type="difficulty" data-filter-value="Bertahap" type="button">Bertahap</button>
<button class="filter-btn min-h-[44px] px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer" data-filter-type="difficulty" data-filter-value="Menantang" type="button">Menantang</button>
</div>
<div aria-label="Filter Durasi" class="flex flex-wrap items-center gap-space-xs" role="group">
<span class="font-label-md text-label-md text-on-surface-variant mr-1">Durasi:</span>
<button class="filter-btn min-h-[44px] px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer" data-filter-type="duration" data-filter-value="~5 menit" type="button">~5 menit</button>
<button class="filter-btn min-h-[44px] px-space-sm py-1 rounded-full font-label-sm text-label-sm bg-surface-container-low text-on-surface hover:bg-surface-container transition-all cursor-pointer" data-filter-type="duration" data-filter-value="~10 menit" type="button">~10 menit</button>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-[1240px] mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Rekomendasi untukmu</h2>
</div>
<span class="font-label-md text-label-md text-on-surface-variant hidden sm:inline">Dipilih khusus sesuai kenyamananmu</span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<div data-activity-card="reading-buddy" data-activity-slug="reading-buddy-baca-cerita.php" class="lg:col-span-7 bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col sm:flex-row gap-space-lg items-center group hover:shadow-md transition-shadow">
<div class="w-full sm:w-56 h-56 rounded-DEFAULT overflow-hidden shrink-0 bg-surface-container relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Warm, calming children's storybook illustration of a cheerful little rabbit named Kiki and a gentle lavender butterfly in a sunlit meadow, soft pastel lavender and warm cream palette, soft editorial minimalism style, friendly and uncluttered composition" src="assets/images/generated/AG.png"/>
<div class="absolute top-3 left-3 px-space-sm py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">menu_book</span>
<span>Membaca</span>
</div>
</div>
<div class="flex flex-col gap-space-sm flex-1 min-w-0 w-full">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">Santai</span>
<span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
              ~5 menit
            </span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Reading Buddy: Petualangan Kiki &amp; Kupu-Kupu</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">Baca cerita pendek dengan bantuan pemandu baris dan suara yang tenang.</p>
<div class="flex flex-col gap-1 mt-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres Belajar</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-3 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full transition-all duration-500" style="width: 0%"></div>
</div>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<a class="flex-1 min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" data-path="reading-buddy" href="reading-buddy-baca-cerita.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
<button aria-label="Dengarkan ringkasan aktivitas" class="w-[52px] h-[52px] rounded-full bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-container flex items-center justify-center shrink-0 transition-colors" type="button">
<span class="material-symbols-outlined text-2xl">volume_up</span>
</button>
</div>
</div>
</div>
<div data-activity-card="number-explorer" data-activity-slug="number-explorer-ayo-belajar-penjumlahan.php" class="lg:col-span-5 bg-surface-container rounded-lg p-space-lg shadow-sm flex flex-col justify-between gap-space-md group hover:shadow-md transition-shadow">
<div class="flex items-start justify-between gap-space-sm">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-1 rounded-full bg-surface-container-lowest text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">calculate</span>
              Berhitung
            </span>
<span class="px-space-sm py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm">Santai</span>
<span class="px-space-sm py-1 rounded-full bg-surface-container-lowest text-on-surface-variant font-label-sm text-label-sm">~5 menit</span>
</div>
<div class="w-12 h-12 rounded-full bg-surface-container-lowest text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">extension</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-md text-headline-md text-on-surface">Number Explorer: Penjumlahan Balok 3+2</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Susun balok warna lembut untuk melihat bagaimana angka bergabung dengan mudah.</p>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres Belajar</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-3 bg-surface-container-lowest rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full transition-all duration-500" style="width: 0%"></div>
</div>
</div>
<a class="w-full min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" data-path="number-explorer" href="number-explorer-ayo-belajar-penjumlahan.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
</div>
</div>
</section>
<section class="w-full max-w-[1240px] mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-2xl">grid_view</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Semua Aktivitas</h2>
</div>
<span class="font-label-md text-label-md text-on-surface-variant" id="activity-count">Menampilkan 6 aktivitas</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg" id="activity-grid">
<article class="activity-card bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-all" data-category="Membaca" data-difficulty="Santai" data-duration="~5 menit" data-title="Reading Buddy: Petualangan Kiki &amp; Kupu-Kupu" data-activity-card="reading-buddy" data-activity-slug="reading-buddy-baca-cerita.php">
<div class="flex flex-col gap-space-sm">
<div class="w-full h-44 rounded-DEFAULT overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="Gentle storybook illustration of a small rabbit Kiki watching a pastel butterfly in a calm lavender garden, warm cream background, soft editorial minimalism for children" src="assets/images/generated/AH.png"/>
<span class="absolute top-3 left-3 px-space-sm py-1 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">menu_book</span>
              Membaca
            </span>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">Santai</span>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
              ~5 menit
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Reading Buddy: Petualangan Kiki &amp; Kupu-Kupu</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 0%"></div>
</div>
</div>
<a class="w-full min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" data-path="reading-buddy" href="reading-buddy-baca-cerita.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">play_arrow</span>
</a>
</div>
</article>
<article class="activity-card bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-all" data-category="Berhitung" data-difficulty="Santai" data-duration="~5 menit" data-title="Number Explorer: Penjumlahan Balok 3+2" data-activity-card="number-explorer" data-activity-slug="number-explorer-ayo-belajar-penjumlahan.php">
<div class="flex flex-col gap-space-sm">
<div class="w-full h-44 rounded-DEFAULT overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="Clean tactile wooden counting blocks arranged in groups of 3 and 2 on a warm cream desk, soft lavender and muted blue accents, calming minimalist educational studio aesthetic" src="assets/images/generated/AI.png"/>
<span class="absolute top-3 left-3 px-space-sm py-1 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">calculate</span>
              Berhitung
            </span>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">Santai</span>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
              ~5 menit
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Number Explorer: Penjumlahan Balok 3+2</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 0%"></div>
</div>
</div>
<a class="w-full min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" data-path="number-explorer" href="number-explorer-ayo-belajar-penjumlahan.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">play_arrow</span>
</a>
</div>
</article>
<article class="activity-card bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-all" data-category="Menulis" data-difficulty="Bertahap" data-duration="~10 menit" data-title="Writing Studio: Menyusun Kata BOLA" data-activity-card="writing-studio" data-activity-slug="writing-studio-susun-kata-bola.php">
<div class="flex flex-col gap-space-sm">
<div class="w-full h-44 rounded-DEFAULT overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="Soft tactile letter tiles spelling B-O-L-A next to a friendly round ball illustration on a warm cream studio table, gentle lavender tones, calm dysgraphia-friendly learning environment" src="assets/images/generated/AJ.png"/>
<span class="absolute top-3 left-3 px-space-sm py-1 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">edit_note</span>
              Menulis
            </span>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm">Bertahap</span>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
              ~10 menit
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Writing Studio: Menyusun Kata BOLA</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 0%"></div>
</div>
</div>
<a class="w-full min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" data-path="writing-studio" href="writing-studio-susun-kata-bola.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">play_arrow</span>
</a>
</div>
</article>
<article class="activity-card bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-all" data-category="Membaca" data-difficulty="Bertahap" data-duration="~10 menit" data-title="Membaca: Burung Pipit Sahabat Alam">
<div class="flex flex-col gap-space-sm">
<div class="w-full h-44 rounded-DEFAULT overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="Peaceful children's book illustration of a cute little sparrow perched on a gentle branch with soft green leaves and lavender sky, warm cream lighting, calm and uncluttered" src="assets/images/generated/AK.png"/>
<span class="absolute top-3 left-3 px-space-sm py-1 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">menu_book</span>
              Membaca
            </span>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm">Bertahap</span>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
              ~10 menit
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Membaca: Burung Pipit Sahabat Alam</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 0%"></div>
</div>
</div>
<a class="w-full min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" data-path="reading-buddy" href="reading-buddy-baca-cerita.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">play_arrow</span>
</a>
</div>
</article>
<article class="activity-card bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-all" data-category="Berhitung" data-difficulty="Santai" data-duration="~5 menit" data-title="Berhitung: Pengurangan Apel 5-2">
<div class="flex flex-col gap-space-sm">
<div class="w-full h-44 rounded-DEFAULT overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="Five gentle illustrated red apples on a soft cream plate with two apples set aside, clean minimalist educational illustration with soft lavender shadows" src="assets/images/generated/AL.png"/>
<span class="absolute top-3 left-3 px-space-sm py-1 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">calculate</span>
              Berhitung
            </span>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">Santai</span>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
              ~5 menit
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Berhitung: Pengurangan Apel 5-2</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 0%"></div>
</div>
</div>
<a class="w-full min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" href="number-explorer-belajar-pengurangan.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">play_arrow</span>
</a>
</div>
</article>
<article class="activity-card bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-all" data-category="Menulis" data-difficulty="Santai" data-duration="~5 menit" data-title="Menulis: Latihan Huruf A">
<div class="flex flex-col gap-space-sm">
<div class="w-full h-44 rounded-DEFAULT overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="Warm cream writing pad showing a large friendly letter A with gentle dotted tracing guides and a smooth purple stylus, soft studio lighting, calming aesthetic" src="assets/images/generated/AM.png"/>
<span class="absolute top-3 left-3 px-space-sm py-1 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">edit_note</span>
              Menulis
            </span>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">Santai</span>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
              ~5 menit
            </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Menulis: Latihan Huruf A</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant">Progres</span>
<span class="text-primary font-bold">0% </span>
</div>
<div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full" style="width: 0%"></div>
</div>
</div>
<a class="w-full min-h-[52px] px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary active:translate-y-0.5 transition-all flex items-center justify-center gap-space-xs" href="writing-studio-latihan-menulis-huruf.php">
<span>Mulai Aktivitas</span>
<span class="material-symbols-outlined text-xl">play_arrow</span>
</a>
</div>
</article>
</div>
<div class="hidden bg-surface-container-low rounded-lg p-space-xl text-center flex-col items-center gap-space-sm mt-space-md" id="empty-state">
<span class="material-symbols-outlined text-5xl text-primary">search_off</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Aktivitas tidak ditemukan</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Coba ubah kata kunci pencarian atau pilih filter "Semua".</p>
<button class="mt-space-xs min-h-[48px] px-space-lg bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary transition-colors" id="reset-filters-btn" type="button">Tampilkan Semua Aktivitas</button>
</div>
</section>
<section class="w-full max-w-[1240px] mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="bg-surface-container-low rounded-lg p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-2xl">history</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Terakhir Dipelajari</h2>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Lanjutkan dari tempatmu berhenti</span>
</div>
<div id="last-learned-list" class="grid grid-cols-1 md:grid-cols-2 gap-space-md"><p class="last-learned-empty bg-surface-container-lowest rounded-DEFAULT p-space-md text-on-surface-variant" role="status">Belum ada aktivitas. Aktivitas yang kamu mulai akan muncul di sini.</p></div>
</div>
</section>
<script>
    (function () {
      const searchInput = document.getElementById('search-input');
      const clearSearchBtn = document.getElementById('clear-search');
      const filterButtons = document.querySelectorAll('.filter-btn');
      const cards = document.querySelectorAll('.activity-card');
      const activityCount = document.getElementById('activity-count');
      const emptyState = document.getElementById('empty-state');
      const resetFiltersBtn = document.getElementById('reset-filters-btn');

      let activeFilters = {
        category: 'Semua',
        difficulty: null,
        duration: null,
        search: ''
      };

      function updateFilterUI() {
        filterButtons.forEach((btn) => {
          const type = btn.getAttribute('data-filter-type');
          const value = btn.getAttribute('data-filter-value');
          const isSelected = activeFilters[type] === value;

          if (isSelected) {
            btn.classList.remove('bg-surface-container-low', 'text-on-surface');
            btn.classList.add('bg-primary-container', 'text-on-primary', 'shadow-sm');
          } else {
            btn.classList.remove('bg-primary-container', 'text-on-primary', 'shadow-sm');
            btn.classList.add('bg-surface-container-low', 'text-on-surface');
          }
        });
      }

      function applyFilters() {
        let visibleCount = 0;
        const query = activeFilters.search.trim().toLowerCase();

        cards.forEach((card) => {
          const cat = card.getAttribute('data-category');
          const diff = card.getAttribute('data-difficulty');
          const dur = card.getAttribute('data-duration');
          const title = card.getAttribute('data-title').toLowerCase();

          const matchCategory = activeFilters.category === 'Semua' || cat === activeFilters.category;
          const matchDifficulty = !activeFilters.difficulty || diff === activeFilters.difficulty;
          const matchDuration = !activeFilters.duration || dur === activeFilters.duration;
          const matchSearch = !query || title.includes(query) || cat.toLowerCase().includes(query);

          if (matchCategory && matchDifficulty && matchDuration && matchSearch) {
            card.classList.remove('hidden');
            visibleCount++;
          } else {
            card.classList.add('hidden');
          }
        });

        activityCount.textContent = `Menampilkan ${visibleCount} aktivitas`;
        if (visibleCount === 0) {
          emptyState.classList.remove('hidden');
          emptyState.classList.add('flex');
        } else {
          emptyState.classList.add('hidden');
          emptyState.classList.remove('flex');
        }
      }

      filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
          const type = btn.getAttribute('data-filter-type');
          const value = btn.getAttribute('data-filter-value');

          if (type === 'category') {
            activeFilters.category = value;
          } else {
            activeFilters[type] = activeFilters[type] === value ? null : value;
          }

          updateFilterUI();
          applyFilters();
        });
      });

      searchInput.addEventListener('input', (e) => {
        activeFilters.search = e.target.value;
        if (activeFilters.search.length > 0) {
          clearSearchBtn.classList.remove('hidden');
        } else {
          clearSearchBtn.classList.add('hidden');
        }
        applyFilters();
      });

      clearSearchBtn.addEventListener('click', () => {
        searchInput.value = '';
        activeFilters.search = '';
        clearSearchBtn.classList.add('hidden');
        applyFilters();
        searchInput.focus();
      });

      resetFiltersBtn.addEventListener('click', () => {
        activeFilters = { category: 'Semua', difficulty: null, duration: null, search: '' };
        searchInput.value = '';
        clearSearchBtn.classList.add('hidden');
        updateFilterUI();
        applyFilters();
      });
    })();
  </script>
</div></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>