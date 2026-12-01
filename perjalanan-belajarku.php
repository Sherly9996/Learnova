<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/perjalanan-belajarku.css">
<link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="perjalanan-belajarku" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="perjalanan-belajarku"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-lg pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="px-space-sm py-space-xs bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm rounded-full">RUANG BELAJAR <?= htmlspecialchars((string)($_SESSION['learner_name'] ?? 'Sahabat Learnova'), ENT_QUOTES, 'UTF-8') ?></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">•</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Minggu ke-3</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">Perjalanan Belajarku</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
          Setiap langkah kecil adalah kemajuan yang hebat. Kamu belajar dengan caramu sendiri yang unik, tenang, dan penuh rasa ingin tahu.
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<button class="flex items-center gap-space-xs px-space-md py-space-sm bg-primary text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary-container transition-all active:translate-y-0.5 cursor-pointer" onclick="playEncouragement()" type="button">
<span class="material-symbols-outlined text-xl">volume_up</span>
<span>Dengarkan Ringkasan</span>
</button>
<span class="font-label-md text-label-md text-primary opacity-0 transition-opacity duration-300" id="audio-feedback">
            Membacakan ringkasan progresmu...
          </span>
</div>
</div>
<div class="lg:col-span-5 relative">
<div class="relative rounded-xl overflow-hidden bg-surface-container-low shadow-md p-space-sm">
<img alt="Ilustrasi Perjalanan Belajar" class="w-full h-56 object-cover rounded-lg" data-alt="Warm editorial illustration of a cheerful 9-year-old Indonesian child sitting in a cozy, sunlit studio workshop with soft lavender and warm cream tones, holding a glowing golden star and an open storybook, calm and inviting atmosphere, soft rounded shapes, gentle lighting, no clutter" src="assets/images/generated/AE.png"/>
<div class="absolute bottom-space-md left-space-md right-space-md bg-surface-container-lowest/95 backdrop-blur-md p-space-sm rounded-DEFAULT shadow-sm flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs min-w-0">
<span class="material-symbols-outlined text-tertiary text-2xl" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
<span class="font-label-md text-label-md text-on-surface truncate">Fokus Minggu Ini: Membaca Santai</span>
</div>
<span class="px-space-sm py-space-xs bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full shrink-0">Aktif</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter">
<div class="lg:col-span-3 bg-tertiary-fixed text-on-tertiary-fixed rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md">Total Bintang</span>
<span class="material-symbols-outlined text-tertiary text-2xl" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-display-lg text-display-lg">128</span>
<span class="font-body-md text-body-md text-on-tertiary-fixed-variant">Bintang Terkumpul</span>
</div>
</div>
<div class="lg:col-span-3 bg-primary-fixed text-on-primary-fixed rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md">Aktivitas Selesai</span>
<span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings: 'FILL' 1;">task_alt</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-display-lg text-display-lg">14</span>
<span class="font-body-md text-body-md text-on-primary-fixed-variant">Aktivitas Tuntas</span>
</div>
</div>
<div class="lg:col-span-3 bg-secondary-fixed text-on-secondary-fixed rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md">Ritme Belajar</span>
<span class="material-symbols-outlined text-secondary text-2xl" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-display-lg text-display-lg">0 Hari</span>
<span class="font-body-md text-body-md text-on-secondary-fixed-variant">Berturut-turut</span>
</div>
</div>
<div class="lg:col-span-3 bg-surface-container-lowest text-on-surface rounded-lg p-space-md shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Progres Keseluruhan</span>
<span class="font-label-lg text-label-lg text-primary">72%</span>
</div>
<div class="flex flex-col gap-space-sm">
<div class="w-full h-4 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full transition-all duration-700" style="width: 72%;"></div>
</div>
<span class="font-body-md text-body-md text-on-surface-variant">Langkahmu sangat mantap!</span>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="flex flex-col gap-space-xs mb-space-md">
<span class="font-label-sm text-label-sm text-primary uppercase">01 / EKSPLORASI KEMAMPUAN</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Progres Studio Belajarmu</h2>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<div class="bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-DEFAULT bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-2xl">menu_book</span>
</div>
<span class="px-space-sm py-space-xs bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">6 dari 8 Selesai</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Reading Buddy</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Latihan membaca kata, suku kata, dan memahami cerita pendek dengan garis bantu baca.
          </p>
</div>
<div class="flex flex-col gap-space-sm pt-space-sm bg-surface-container-low p-space-md rounded-DEFAULT">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface">Kemajuan</span>
<span class="font-label-md text-label-md text-primary">75%</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full" style="width: 75%;"></div>
</div>
<div class="flex items-center justify-between pt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Terakhir: Cerita Kancil</span>
<a class="font-label-md text-label-md text-primary hover:underline" data-path="reading-buddy" href="reading-buddy-baca-cerita.php">Lanjutkan</a>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-DEFAULT bg-tertiary-fixed text-tertiary flex items-center justify-center">
<span class="material-symbols-outlined text-2xl">calculate</span>
</div>
<span class="px-space-sm py-space-xs bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">5 dari 8 Selesai</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Number Explorer</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Mengenal pola angka, penjumlahan visual, dan berhitung langkah demi langkah tanpa terburu-buru.
          </p>
</div>
<div class="flex flex-col gap-space-sm pt-space-sm bg-surface-container-low p-space-md rounded-DEFAULT">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface">Kemajuan</span>
<span class="font-label-md text-label-md text-tertiary">62%</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-tertiary rounded-full" style="width: 62%;"></div>
</div>
<div class="flex items-center justify-between pt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Terakhir: Balok Angka</span>
<a class="font-label-md text-label-md text-tertiary hover:underline" data-path="number-explorer" href="number-explorer-ayo-belajar-penjumlahan.php">Lanjutkan</a>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-DEFAULT bg-secondary-fixed text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-2xl">edit_note</span>
</div>
<span class="px-space-sm py-space-xs bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">3 dari 5 Selesai</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Writing Studio</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Menyusun kalimat, menebalkan huruf, dan bercerita dengan bantuan suara ke teks.
          </p>
</div>
<div class="flex flex-col gap-space-sm pt-space-sm bg-surface-container-low p-space-md rounded-DEFAULT">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface">Kemajuan</span>
<span class="font-label-md text-label-md text-secondary">60%</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-secondary rounded-full" style="width: 60%;"></div>
</div>
<div class="flex items-center justify-between pt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Terakhir: Menulis Nama</span>
<a class="font-label-md text-label-md text-secondary hover:underline" data-path="writing-studio" href="writing-studio-susun-kata-bola.php">Lanjutkan</a>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="bg-surface-container-low rounded-xl p-space-lg lg:p-space-xl flex flex-col gap-space-md">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase">02 / APRESIASI DIRI</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Lencana Pencapaian</h2>
</div>
<span class="font-body-md text-body-md text-on-surface-variant">0 dari 6 lencana telah terbuka</span>
</div>
<div id="learnova-achievement-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-space-md">
<div class="bg-surface-container rounded-lg p-space-md flex flex-col items-center text-center gap-space-xs opacity-60">
<div class="w-16 h-16 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center mb-space-xs">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">Pembaca Tenang</span>
<span class="font-label-sm text-label-sm text-on-surface-variant"5 cerita lagii</span>
</div>
<div class="bg-surface-container rounded-lg p-space-md flex flex-col items-center text-center gap-space-xs opacity-60">
<div class="w-16 h-16 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center mb-space-xs">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
<span class="font-label-md text-label-md text-on-surface">Ritme Hangat</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">5 hari lagi</span>
</div>
<div class="bg-surface-container rounded-lg p-space-md flex flex-col items-center text-center gap-space-xs opacity-60">
<div class="w-16 h-16 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center mb-space-xs">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
<span class="font-label-md text-label-md text-on-surface">Penjelajah Angka</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">10 latihan lagi</span>
</div>
<div class="bg-surface-container rounded-lg p-space-md flex flex-col items-center text-center gap-space-xs opacity-60">
<div class="w-16 h-16 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center mb-space-xs">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
<span class="font-label-md text-label-md text-on-surface">Penulis Rapi</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">3 latihan lagi</span>
</div>
<div class="bg-surface-container rounded-lg p-space-md flex flex-col items-center text-center gap-space-xs opacity-60">
<div class="w-16 h-16 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center mb-space-xs">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">Bintang 150</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">150 bintang lagi</span>
</div>
<div class="bg-surface-container rounded-lg p-space-md flex flex-col items-center text-center gap-space-xs opacity-60">
<div class="w-16 h-16 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center mb-space-xs">
<span class="material-symbols-outlined text-3xl">lock</span>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">Sahabat Kata</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">10 cerita + 5 latihan menulis</span>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase">03 / BARU SAJA TUNTAS</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Aktivitas Terakhir Selesai</h2>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col gap-space-md">
<img alt="Ilustrasi Cerita Kancil" class="w-full h-44 object-cover rounded-DEFAULT" data-alt="Soft editorial illustration of a friendly mouse deer in a calm pastel forest with warm cream and soft lilac lighting, gentle storybook style, clear shapes, relaxing mood" src="assets/images/generated/AF.png"/ hidden>
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="px-space-sm py-space-xs bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm rounded-full" hidden>Reading Buddy</span>
<span class="font-label-sm text-label-sm text-tertiary" hidden>+0 Bintang <span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Belum ada aktivitas</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Aktivitas yang kamu selesaikan akan muncul di sini.
            </p>
</div>
<div class="flex items-center justify-between bg-surface-container-low p-space-sm rounded-DEFAULT">
<span class="font-label-sm text-label-sm text-on-surface-variant" hidden>Belum ada aktivitas selesai</span>
<a class="font-label-md text-label-md text-primary hover:underline" data-path="reading-buddy" href="reading-buddy-baca-cerita.php" hidden>Ulangi</a>
</div>
</div>
</div>
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase">04 / CATATAN HARIAN</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Riwayat Belajar</h2>
</div>
<div id="learning-history-list" class="flex flex-col gap-space-sm"><p class="bg-surface-container-lowest rounded-lg p-space-md text-on-surface-variant">Belum ada riwayat belajar.</p></div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="bg-primary-fixed rounded-xl p-space-lg lg:p-space-xl grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-8 flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm text-on-primary-fixed-variant uppercase">05 / REKOMENDASI BERIKUTNYA</span>
<h2 class="font-headline-lg text-headline-lg text-on-primary-fixed">Siap untuk petualangan kecil berikutnya?</h2>
<p class="font-body-lg text-body-lg text-on-primary-fixed-variant max-w-2xl">
          Berdasarkan ritme belajarmu yang nyaman, kami merekomendasikan latihan <strong>Pola Angka Ganjil &amp; Genap</strong> di Number Explorer. Durasi santai hanya 10 menit.
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<a class="px-space-lg py-space-sm bg-primary text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary-container transition-all active:translate-y-0.5" data-path="number-explorer" href="number-explorer-ayo-belajar-penjumlahan.php">
            Mulai Aktivitas Ini
          </a>
<a class="px-space-lg py-space-sm bg-surface-container-lowest text-on-surface font-label-lg text-label-lg rounded-full shadow-sm hover:bg-surface-container-low transition-colors" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">
            Pilih Aktivitas Lain
          </a>
</div>
</div>
<div class="lg:col-span-4 flex justify-center">
<div class="bg-surface-container-lowest rounded-lg p-space-md shadow-sm flex flex-col items-center text-center gap-space-xs w-full">
<span class="material-symbols-outlined text-tertiary text-4xl" style="font-variation-settings: 'FILL' 1;">tips_and_updates</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Pola Angka Ganjil &amp; Genap</span>
<span class="font-label-md text-label-md text-on-surface-variant">Estimasi: 10 Menit • +12 Bintang</span>
</div>
</div>
</div>
</section>
</div>
<script>
  function playEncouragement() {
    var feedback = document.getElementById('audio-feedback');
    if (feedback) {
      feedback.classList.remove('opacity-0');
      feedback.classList.add('opacity-100');
      setTimeout(function() {
        feedback.classList.remove('opacity-100');
        feedback.classList.add('opacity-0');
      }, 3500);
    }
  }
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-journey-progress.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>