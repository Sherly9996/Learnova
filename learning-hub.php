<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/learning-hub.css">
</head><body data-page="learning-hub" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="learning-hub"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs transition-colors bg-primary-container text-on-primary font-bold rounded-full shadow-sm" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<div class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-md flex flex-col gap-space-lg">
<section class="relative overflow-hidden bg-surface-container-low rounded-xl p-space-md lg:p-space-lg shadow-sm">
<div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-secondary-fixed/40 blur-3xl pointer-events-none"></div>
<div class="absolute right-48 -bottom-10 w-48 h-48 rounded-full bg-tertiary-fixed/50 blur-2xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="relative shrink-0">
<img alt="Avatar Teman Belajar dengan kacamata lavender" class="w-20 h-20 md:w-24 md:h-24 rounded-full object-cover shadow-sm ring-4 ring-surface-container-lowest" src="assets/images/generated/A.png"/>
<span class="absolute bottom-0 right-0 w-6 h-6 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center font-label-sm text-label-sm shadow-sm" title="Status Aktif">
              <span class="material-symbols-outlined lnv-ico" aria-hidden="true">eco</span>
            </span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs mb-1">
<span class="px-space-xs py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-bold">
                Pagi Penuh Cerita <span class="material-symbols-outlined lnv-ico" aria-hidden="true">auto_awesome</span>
              </span>
<span class="hidden sm:inline font-label-sm text-label-sm text-outline">• Belajar Tanpa Tekanan</span>
</div>
<h2 class="font-display-lg text-display-lg-mobile lg:text-display-lg text-on-surface font-bold tracking-tight">
              Halo, Teman Belajar!
            </h2>
<p class="font-body-lg text-body-md lg:text-body-lg text-on-surface-variant max-w-xl">
              Siap mencoba sesuatu yang baru hari ini? Pilih aktivitas favoritmu di bawah ini dengan santai dan gembira.
            </p>
</div>
</div>
<div class="w-full md:w-auto bg-surface-container-lowest/90 backdrop-blur-md p-space-sm rounded-lg shadow-sm flex flex-col gap-space-xs shrink-0">
<div class="flex items-center gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-primary text-base">sentiment_satisfied</span>
<span class="font-label-sm text-label-sm font-semibold">Bagaimana perasaanmu hari ini?</span>
</div>
<div class="flex items-center gap-space-xs flex-wrap" id="mood-pill-group">
<button aria-label="Pilih suasana ceria" class="mood-btn px-space-sm py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md transition-all active:scale-95 shadow-sm" onclick="setMood(this, 'ceria')" type="button">
              Ceria <span class="material-symbols-outlined lnv-ico" aria-hidden="true">sentiment_satisfied</span>
            </button>
<button aria-label="Pilih suasana tenang" class="mood-btn px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all active:scale-95" onclick="setMood(this, 'tenang')" type="button">
              Tenang <span class="material-symbols-outlined lnv-ico" aria-hidden="true">spa</span>
            </button>
<button aria-label="Pilih suasana penuh semangat" class="mood-btn px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md transition-all active:scale-95" onclick="setMood(this, 'semangat')" type="button">
              Penuh Semangat <span class="material-symbols-outlined lnv-ico" aria-hidden="true">rocket_launch</span>
            </button>
</div>
</div>
</div>
</section>
<section aria-label="Ringkasan Belajar Santai" class="grid grid-cols-2 lg:grid-cols-4 gap-space-sm lg:gap-space-md">
<div class="bg-surface-container-lowest p-space-md rounded-lg shadow-sm flex items-center gap-space-sm hover:shadow-md transition-shadow">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed flex items-center justify-center text-xl shrink-0 shadow-sm">
          <span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span>
        </div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">Total Bintang</span>
<span class="font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold truncate">128 Bintang</span>
<span class="font-label-sm text-label-sm text-outline truncate">Terkumpul rapi untukmu</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg shadow-sm flex items-center gap-space-sm hover:shadow-md transition-shadow">
<div class="w-12 h-12 rounded-full bg-secondary-fixed flex items-center justify-center text-xl shrink-0 shadow-sm">
          <span class="material-symbols-outlined lnv-ico" aria-hidden="true">flag</span>
        </div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">Aktivitas Selesai</span>
<span class="font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold truncate">14 Petualangan</span>
<span class="font-label-sm text-label-sm text-outline truncate">Hebat, terus bereksplorasi!</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg shadow-sm flex items-center gap-space-sm hover:shadow-md transition-shadow">
<div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-xl shrink-0 shadow-sm">
          <span class="material-symbols-outlined lnv-ico" aria-hidden="true">calendar_month</span>
        </div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">Ritme Nyaman</span>
<span class="font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold truncate">5 Hari Berturut</span>
<span class="font-label-sm text-label-sm text-outline truncate">Langkah mantap hari ini</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg shadow-sm flex items-center gap-space-sm hover:shadow-md transition-shadow">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center text-xl shrink-0 shadow-sm">
          <span class="material-symbols-outlined lnv-ico" aria-hidden="true">military_tech</span>
        </div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">Koleksi Spesial</span>
<span class="font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold truncate">6 Lencana</span>
<span class="font-label-sm text-label-sm text-outline truncate">Dunia imajinasi terbuka</span>
</div>
</div>
</section>
<section class="flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-space-xs">
<div>
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></span>
<span class="font-label-md text-label-md text-primary font-bold uppercase tracking-wider">Aktivitas Terpilih</span>
</div>
<h3 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface font-bold">
            Rekomendasi untukmu Hari Ini
          </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Aktivitas yang dipilih berdasarkan gaya belajarmu yang nyaman dan bebas buru-buru.
          </p>
</div>
<div class="shrink-0 flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-space-sm py-1 rounded-full">
            Dapat dijeda kapan saja <span class="material-symbols-outlined lnv-ico" aria-hidden="true">hourglass_empty</span>
          </span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md items-stretch">
<article class="group bg-surface-container-lowest rounded-xl p-space-md lg:p-space-md flex flex-col justify-between shadow-sm hover:shadow-lg transition-all">
<div class="flex flex-col gap-space-sm">
<div class="relative w-full h-48 rounded-lg overflow-hidden bg-surface-container-low shadow-inner">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Delightful warm children illustration of a gentle young character named Kiki sitting happily on grass beside a glowing bright yellow golden butterfly in a serene calm forest garden, soft lavender and cream tones, dyspraxia-friendly clean shapes, storybook aesthetic." src="assets/images/generated/X.png"/>
<div class="absolute top-space-xs left-space-xs bg-surface-container-lowest/90 backdrop-blur-md px-space-sm py-0.5 rounded-full shadow-sm flex items-center gap-1 text-primary">
<span class="material-symbols-outlined text-sm leading-none">menu_book</span>
<span class="font-label-sm text-label-sm font-bold">Reading Buddy</span>
</div>
<div class="absolute bottom-space-xs right-space-xs bg-on-surface/80 text-surface-bright px-space-xs py-0.5 rounded font-label-sm text-label-sm">
                ~7 menit
              </div>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-secondary font-bold">Petualangan Membaca</span>
<h4 class="font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold mt-0.5">
                Kiki &amp; Kupu-Kupu Emas
              </h4>
</div>
<div class="flex flex-wrap gap-1.5">
<span class="px-space-xs py-0.5 bg-secondary-fixed text-on-secondary-fixed rounded-full font-label-sm text-label-sm font-semibold">
                Disleksia Friendly
              </span>
<span class="px-space-xs py-0.5 bg-surface-container text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Audio Aktif <span class="material-symbols-outlined lnv-ico" aria-hidden="true">headphones</span>
              </span>
<span class="px-space-xs py-0.5 bg-surface-container text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Tingkat: Santai
              </span>
</div>
<div class="flex flex-col gap-1 mt-space-xs">
<div class="flex justify-between items-center font-label-sm text-label-sm">
<span class="text-on-surface-variant">Kemajuan Cerita</span>
<span class="text-primary font-bold">65%</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full rounded-full bg-primary" style="width: 65%;"></div>
</div>
</div>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between">
<button aria-label="Lanjutkan Membaca Cerita Kiki &amp; Kupu-Kupu Emas" class="w-full h-12 bg-primary text-on-primary font-label-lg text-label-lg rounded-full flex items-center justify-center gap-space-xs shadow-sm hover:bg-primary-container active:translate-y-0.5 transition-all cursor-pointer" type="button">
<span>Lanjutkan Membaca</span>
<span class="material-symbols-outlined text-lg">play_arrow</span>
</button>
</div>
</article>
<article class="group bg-surface-container-lowest rounded-xl p-space-md lg:p-space-md flex flex-col justify-between shadow-sm hover:shadow-lg transition-all">
<div class="flex flex-col gap-space-sm">
<div class="relative w-full h-48 rounded-lg overflow-hidden bg-surface-container-low shadow-inner">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Playful tactile 3D illustration of rounded wooden counting blocks in soft gentle sky blue and warm pastel orange, arranged in a friendly math puzzle representing 3 plus 2, smooth shapes, tactile learning toys on clean warm cream surface, low sensory overload." src="assets/images/generated/Y.png"/>
<div class="absolute top-space-xs left-space-xs bg-surface-container-lowest/90 backdrop-blur-md px-space-sm py-0.5 rounded-full shadow-sm flex items-center gap-1 text-tertiary">
<span class="material-symbols-outlined text-sm leading-none">extension</span>
<span class="font-label-sm text-label-sm font-bold">Number Explorer</span>
</div>
<div class="absolute bottom-space-xs right-space-xs bg-on-surface/80 text-surface-bright px-space-xs py-0.5 rounded font-label-sm text-label-sm">
                ~5 menit
              </div>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-tertiary font-bold">Dunia Angka</span>
<h4 class="font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold mt-0.5">
                Misi Balok Penjumlahan 3 + 2
              </h4>
</div>
<div class="flex flex-wrap gap-1.5">
<span class="px-space-xs py-0.5 bg-tertiary-fixed text-on-tertiary-fixed rounded-full font-label-sm text-label-sm font-semibold">
                Diskalkulia Friendly
              </span>
<span class="px-space-xs py-0.5 bg-surface-container text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Visual Interaktif <span class="material-symbols-outlined lnv-ico" aria-hidden="true">extension</span>
              </span>
<span class="px-space-xs py-0.5 bg-surface-container text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Tingkat: Menyenangkan
              </span>
</div>
<div class="flex flex-col gap-1 mt-space-xs">
<div class="flex justify-between items-center font-label-sm text-label-sm">
<span class="text-on-surface-variant">Kemajuan Tantangan</span>
<span class="text-tertiary font-bold">40%</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full rounded-full bg-tertiary-container" style="width: 40%;"></div>
</div>
</div>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between">
<button aria-label="Mulai Berhitung Misi Balok Penjumlahan 3 + 2" class="w-full h-12 bg-secondary text-on-secondary font-label-lg text-label-lg rounded-full flex items-center justify-center gap-space-xs shadow-sm hover:bg-on-secondary-container active:translate-y-0.5 transition-all cursor-pointer" type="button">
<span>Mulai Berhitung</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</button>
</div>
</article>
<article class="group bg-surface-container-lowest rounded-xl p-space-md lg:p-space-md flex flex-col justify-between shadow-sm hover:shadow-lg transition-all">
<div class="flex flex-col gap-space-sm">
<div class="relative w-full h-48 rounded-lg overflow-hidden bg-surface-container-low shadow-inner">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Cozy artistic illustration of tactile wooden letter tiles spelling friendly words with a smooth stylus pen resting on an open textured digital tablet canvas, soft lilac lighting, gentle visual guide baselines, peaceful educational workspace." src="assets/images/generated/Z.png"/>
<div class="absolute top-space-xs left-space-xs bg-surface-container-lowest/90 backdrop-blur-md px-space-sm py-0.5 rounded-full shadow-sm flex items-center gap-1 text-secondary">
<span class="material-symbols-outlined text-sm leading-none">edit_note</span>
<span class="font-label-sm text-label-sm font-bold">Writing Studio</span>
</div>
<div class="absolute bottom-space-xs right-space-xs bg-primary text-on-primary px-space-xs py-0.5 rounded font-label-sm text-label-sm font-bold">
                Baru <span class="material-symbols-outlined lnv-ico" aria-hidden="true">auto_awesome</span>
              </div>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-secondary font-bold">Ayo Menulis!</span>
<h4 class="font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold mt-0.5">
                Menyusun Kata Ceria 'BOLA'
              </h4>
</div>
<div class="flex flex-wrap gap-1.5">
<span class="px-space-xs py-0.5 bg-secondary-fixed text-on-secondary-fixed rounded-full font-label-sm text-label-sm font-semibold">
                Disgrafia Friendly
              </span>
<span class="px-space-xs py-0.5 bg-surface-container text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Bimbingan Kuas &amp; Suara <span class="material-symbols-outlined lnv-ico" aria-hidden="true">mic</span>
              </span>
<span class="px-space-xs py-0.5 bg-surface-container text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Tingkat: Bertahap
              </span>
</div>
<div class="flex flex-col gap-1 mt-space-xs">
<div class="flex justify-between items-center font-label-sm text-label-sm">
<span class="text-on-surface-variant">Status</span>
<span class="text-secondary font-bold">Siap Mulai</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full rounded-full bg-secondary" style="width: 15%;"></div>
</div>
</div>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between">
<a aria-label="Mulai Menulis Kata Ceria BOLA" class="w-full h-12 bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full flex items-center justify-center gap-space-xs shadow-sm hover:bg-primary active:translate-y-0.5 transition-all" href="writing-studio-susun-kata-bola.php">
<span>Mulai Menulis</span>
<span class="material-symbols-outlined text-lg">draw</span>
</a>
</div>
</article>
</div>
</section>
<section class="bg-surface-container-lowest rounded-xl p-space-md lg:p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-xs">
<div>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold flex items-center gap-space-xs">
<span><span class="material-symbols-outlined lnv-ico" aria-hidden="true">celebration</span></span>
<span>Jejak Prestasi Terakhirmu</span>
</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
            Setiap usaha kecilmu adalah pencapaian luar biasa.
          </p>
</div>
<a class="font-label-md text-label-md text-primary font-bold hover:underline flex items-center gap-1" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">
<span>Lihat Semua Jejak</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-sm">
<div class="bg-surface-container-low p-space-sm rounded-lg flex items-center gap-space-sm hover:bg-surface-container transition-colors">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest flex items-center justify-center text-lg shrink-0 shadow-sm text-primary">
            <span class="material-symbols-outlined lnv-ico" aria-hidden="true">menu_book</span>
          </div>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-label-md text-label-md text-on-surface font-bold truncate">Burung Pipit Sahabat Alam</span>
<div class="flex items-center gap-space-xs mt-0.5 font-label-sm text-label-sm text-on-surface-variant">
<span class="text-tertiary font-bold"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span> +10 Bintang</span>
<span>• Kemarin</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-lg">check_circle</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex items-center gap-space-sm hover:bg-surface-container transition-colors">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest flex items-center justify-center text-lg shrink-0 shadow-sm text-tertiary">
            <span class="material-symbols-outlined lnv-ico" aria-hidden="true">nutrition</span>
          </div>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-label-md text-label-md text-on-surface font-bold truncate">Pasangan Buah 4 + 1</span>
<div class="flex items-center gap-space-xs mt-0.5 font-label-sm text-label-sm text-on-surface-variant">
<span class="text-tertiary font-bold"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span> +10 Bintang</span>
<span>• 2 hari lalu</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-lg">check_circle</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg flex items-center gap-space-sm hover:bg-surface-container transition-colors">
<div class="w-10 h-10 rounded-full bg-surface-container-lowest flex items-center justify-center text-lg shrink-0 shadow-sm text-secondary">
            <span class="material-symbols-outlined lnv-ico" aria-hidden="true">edit_note</span>
          </div>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-label-md text-label-md text-on-surface font-bold truncate">Huruf Vokal Ceria A, I, U</span>
<div class="flex items-center gap-space-xs mt-0.5 font-label-sm text-label-sm text-on-surface-variant">
<span class="text-tertiary font-bold"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span> +10 Bintang</span>
<span>• 3 hari lalu</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-lg">check_circle</span>
</div>
</div>
</section>
<section aria-label="Akses Cepat Pembelajaran" class="bg-surface-variant/40 rounded-xl p-space-md flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0 shadow-sm">
<span class="material-symbols-outlined text-2xl">support_agent</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">Butuh Bantuan atau Ingin Istirahat?</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Pemandu belajarmu selalu siap menemani dengan sabar.</p>
</div>
</div>
<div class="flex items-center gap-space-xs flex-wrap w-full md:w-auto justify-end">
<a class="h-11 px-space-md rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md flex items-center gap-space-xs shadow-sm hover:bg-surface-container transition-all" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">
<span class="material-symbols-outlined text-base">timeline</span>
<span>Perjalanan Lengkap</span>
</a>
<button class="h-11 px-space-md rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md flex items-center gap-space-xs shadow-sm hover:bg-surface-container transition-all cursor-pointer" onclick="alert('Panel Aksesibilitas Terbuka. Kamu bisa menyesuaikan warna layar, ukuran huruf, dan suara panduan kapan saja!')" type="button">
<span class="material-symbols-outlined text-base">tune</span>
<span>Pengaturan Belajar</span>
</button>
<button class="h-11 px-space-md rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center gap-space-xs shadow-sm hover:bg-primary-container active:scale-95 transition-all cursor-pointer" onclick="alert('Pemandu Belajar Siap: Halo! Jangan terburu-buru ya. Kita bisa belajar pelan-pelan sambil bersenang-senang!')" type="button">
<span class="material-symbols-outlined text-base">chat_bubble</span>
<span>Tanya Pemandu</span>
</button>
</div>
</section>
</div>
</div>
<script>
  function setMood(button, mood) {
    const buttons = document.querySelectorAll('#mood-pill-group .mood-btn');
    buttons.forEach(btn => {
      btn.classList.remove('bg-tertiary-fixed', 'text-on-tertiary-fixed', 'shadow-sm');
      btn.classList.add('bg-surface-container', 'text-on-surface-variant');
    });
    button.classList.remove('bg-surface-container', 'text-on-surface-variant');
    button.classList.add('bg-tertiary-fixed', 'text-on-tertiary-fixed', 'shadow-sm');
  }
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>