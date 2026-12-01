<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/pilih-profil-belajar.css">
</head><body data-page="pilih-profil-belajar" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="pilih-profil-belajar"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<div class="relative w-full overflow-hidden pb-space-xl">
<div class="absolute -top-24 -left-20 w-96 h-96 rounded-full bg-secondary-fixed/50 blur-3xl pointer-events-none"></div>
<div class="absolute top-48 -right-24 w-80 h-80 rounded-full bg-tertiary-fixed/40 blur-3xl pointer-events-none"></div>
<div class="absolute bottom-10 left-1/3 w-[500px] h-72 rounded-full bg-surface-container-high/60 blur-3xl pointer-events-none"></div>
<div class="relative max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-md">
<header class="flex flex-col items-start gap-space-xs mb-space-lg">
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<a aria-current="page" class="hover:text-primary transition-colors flex items-center gap-1 learnova-nav-active" data-path="beranda" href="index.php">
<span class="material-symbols-outlined text-base">home</span>
            Beranda
          </a>
<span class="opacity-40">/</span>
<span class="text-primary font-bold">Pilih Profil Belajar</span>
</nav>
<div class="inline-flex items-center gap-2 px-space-md py-1 bg-surface-container-high text-primary rounded-full font-label-sm text-label-sm shadow-sm">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">arrow_back_ios_new</span>
<span>Langkah Pertama yang Menyenangkan</span>
</div>
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md w-full mt-space-xs">
<div class="max-w-3xl">
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight font-bold">
              Bagaimana Kamu Ingin Belajar Hari Ini?
            </h1>
<p class="font-body-xl text-body-xl text-on-surface-variant mt-space-xs">
              Pilih aktivitas yang paling ingin kamu coba. Tidak ada pilihan yang salah — kamu bebas mencoba, bereksplorasi, dan berpindah kapan saja!
            </p>
</div>
<div class="shrink-0 flex items-center gap-space-xs bg-surface-container-lowest p-space-xs rounded-full shadow-sm border-2 border-secondary-fixed">
<button aria-label="Dengarkan penjelasan halaman ini" class="w-12 h-12 rounded-full bg-primary text-on-primary flex items-center justify-center hover:opacity-90 active:scale-95 transition-all shadow-sm" id="narratorBtn" type="button">
<span class="material-symbols-outlined text-2xl" id="narratorIcon">volume_up</span>
</button>
<div class="pr-space-md hidden sm:block">
<span class="block font-label-sm text-label-sm text-on-surface font-bold">Dengarkan Panduan</span>
<span class="block font-label-sm text-label-sm text-on-surface-variant">Klik untuk panduan suara ramah</span>
</div>
</div>
</div>
</header>
<section aria-label="Pilihan Modul Belajar" class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg mb-space-xl">
<article class="group relative flex flex-col justify-between bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all duration-300">
<div class="absolute top-0 left-8 right-8 h-2 rounded-b-full bg-secondary-container"></div>
<div class="flex flex-col">
<div class="flex items-center justify-between gap-space-xs mt-2 mb-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm rounded-full font-bold">
<span class="material-symbols-outlined text-sm">auto_stories</span>
                Bantuan Audio &amp; Teks
              </span>
<span class="w-10 h-10 rounded-full bg-secondary-fixed/60 text-primary flex items-center justify-center font-bold font-label-md text-label-md">01</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold mb-space-xs group-hover:text-primary transition-colors">
              Belajar Membaca dengan Cerita &amp; Suara
            </h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">
              Mendengarkan dongeng seru, membaca kata dengan sorotan warna lembut, dan mengatur ukuran huruf sesukamu tanpa takut salah.
            </p>
<div class="w-full bg-surface-container-low rounded-lg p-space-md mb-space-md select-none overflow-hidden relative">
<div class="flex items-center justify-between mb-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1 font-bold text-secondary">
<span class="material-symbols-outlined text-base">headphones</span> Cuplikan Cerita
                </span>
<span class="text-xs bg-surface-container-lowest px-2 py-0.5 rounded-full font-semibold">Kecepatan 0.8x</span>
</div>
<div class="bg-surface-container-lowest rounded-DEFAULT p-space-sm shadow-sm space-y-2 relative">
<div class="text-body-md font-body-md text-on-surface leading-relaxed">
                  Pada suatu pagi yang tenang, 
                  <mark class="bg-tertiary-fixed text-on-tertiary-fixed px-1.5 py-0.5 rounded font-bold transition-all shadow-sm">Kancil yang cerdik</mark> 
                  berjalan menyusuri tepi sungai berair jernih...
                </div>
<div class="w-full h-1.5 bg-secondary-fixed-dim/40 rounded-full mt-2">
<div class="w-2/5 h-full bg-primary rounded-full transition-all duration-500"></div>
</div>
</div>
<div class="flex items-center gap-2 mt-3 pt-2">
<button class="flex items-center gap-1.5 px-3 py-1.5 bg-primary text-on-primary rounded-full font-label-sm text-label-sm font-bold shadow-sm active:translate-y-0.5 transition-transform" type="button">
<span class="material-symbols-outlined text-base">play_arrow</span> Dengar Kata
                </button>
<span class="font-label-sm text-label-sm text-on-surface-variant">Font ramah mata</span>
</div>
</div>
<div class="flex flex-wrap gap-2 mb-space-lg">
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-primary">record_voice_over</span> Teks-ke-Suara
              </span>
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-primary">spellcheck</span> Font Nyaman
              </span>
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-primary">view_headline</span> Mode Fokus Baris
              </span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full inline-flex items-center justify-center gap-2 px-space-lg py-space-md bg-primary hover:bg-primary-container text-on-primary rounded-full font-label-lg text-label-lg font-bold shadow-sm active:translate-y-0.5 transition-all text-center" data-path="reading-buddy" href="reading-buddy-pengenalan.php">
<span>Pilih Membaca (Reading Buddy)</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
</div>
</article>
<article class="group relative flex flex-col justify-between bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all duration-300">
<div class="absolute top-0 left-8 right-8 h-2 rounded-b-full bg-tertiary-fixed-dim"></div>
<div class="flex flex-col">
<div class="flex items-center justify-between gap-space-xs mt-2 mb-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full font-bold">
<span class="material-symbols-outlined text-sm">widgets</span>
                Visualisasi Blok &amp; Permainan
              </span>
<span class="w-10 h-10 rounded-full bg-tertiary-fixed/60 text-tertiary flex items-center justify-center font-bold font-label-md text-label-md">02</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold mb-space-xs group-hover:text-primary transition-colors">
              Memahami Angka Melalui Permainan &amp; Visual
            </h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">
              Melihat penjumlahan dan pengurangan dalam bentuk balok warna-warni yang dapat disentuh dan digerakkan, tanpa rumus yang menakutkan.
            </p>
<div class="w-full bg-surface-container-low rounded-lg p-space-md mb-space-md select-none overflow-hidden relative">
<div class="flex items-center justify-between mb-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1 font-bold text-tertiary">
<span class="material-symbols-outlined text-base">category</span> Balok Ajaib
                </span>
<span class="text-xs bg-surface-container-lowest px-2 py-0.5 rounded-full font-semibold">Santai • Bebas Waktu</span>
</div>
<div class="bg-surface-container-lowest rounded-DEFAULT p-space-sm shadow-sm space-y-3">
<div class="flex items-center justify-center gap-2 py-1">
<div class="flex gap-1 p-1 bg-secondary-fixed/50 rounded-DEFAULT">
<span class="w-7 h-7 rounded-md bg-primary-container text-on-primary text-xs font-bold flex items-center justify-center shadow-sm">1</span>
<span class="w-7 h-7 rounded-md bg-primary-container text-on-primary text-xs font-bold flex items-center justify-center shadow-sm">2</span>
<span class="w-7 h-7 rounded-md bg-primary-container text-on-primary text-xs font-bold flex items-center justify-center shadow-sm">3</span>
</div>
<span class="text-lg font-bold text-tertiary px-1">+</span>
<div class="flex gap-1 p-1 bg-tertiary-fixed/60 rounded-DEFAULT">
<span class="w-7 h-7 rounded-md bg-tertiary text-on-primary text-xs font-bold flex items-center justify-center shadow-sm">1</span>
<span class="w-7 h-7 rounded-md bg-tertiary text-on-primary text-xs font-bold flex items-center justify-center shadow-sm">2</span>
</div>
<span class="text-lg font-bold text-on-surface-variant px-1">=</span>
<div class="w-9 h-9 rounded-full bg-tertiary-fixed text-on-tertiary font-bold font-headline-sm text-headline-sm flex items-center justify-center shadow-sm">
                    5<span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span>
                  </div>
</div>
<div class="flex items-center justify-between px-2 pt-1 border-t-0 bg-surface-container rounded-md py-1 text-xs font-bold text-on-surface-variant">
<span>0</span><span>1</span><span>2</span><span class="text-primary underline">3</span><span>4</span><span class="text-tertiary font-extrabold bg-tertiary-fixed/80 px-1 rounded">5</span><span>6</span><span>7</span>
</div>
</div>
<div class="flex items-center gap-2 mt-3 pt-2">
<span class="material-symbols-outlined text-base text-tertiary">check_circle</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Konsep nyata, bukan hafalan cepat</span>
</div>
</div>
<div class="flex flex-wrap gap-2 mb-space-lg">
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-tertiary">dashboard_customize</span> Balok Visual
              </span>
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-tertiary">linear_scale</span> Garis Bilangan Ceria
              </span>
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-tertiary">hourglass_disabled</span> Tanpa Timer
              </span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full inline-flex items-center justify-center gap-2 px-space-lg py-space-md bg-tertiary hover:opacity-90 text-on-tertiary rounded-full font-label-lg text-label-lg font-bold shadow-sm active:translate-y-0.5 transition-all text-center" data-path="number-explorer" href="number-explorer-pengenalan.php">
<span>Pilih Berhitung (Number Explorer)</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
</div>
</article>
<article class="group relative flex flex-col justify-between bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all duration-300">
<div class="absolute top-0 left-8 right-8 h-2 rounded-b-full bg-secondary-fixed"></div>
<div class="flex flex-col">
<div class="flex items-center justify-between gap-space-xs mt-2 mb-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm rounded-full font-bold">
<span class="material-symbols-outlined text-sm">draw</span>
                Panduan Menulis &amp; Kata
              </span>
<span class="w-10 h-10 rounded-full bg-secondary-fixed/60 text-secondary flex items-center justify-center font-bold font-label-md text-label-md">03</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold mb-space-xs group-hover:text-primary transition-colors">
              Melatih Kemampuan Menulis Bertahap
            </h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">
              Mengikuti garis huruf putus-putus dengan kuas lembut, menyusun kepingan kata, atau cukup berbicara langsung untuk menuangkan ide.
            </p>
<div class="w-full bg-surface-container-low rounded-lg p-space-md mb-space-md select-none overflow-hidden relative">
<div class="flex items-center justify-between mb-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1 font-bold text-secondary">
<span class="material-symbols-outlined text-base">history_edu</span> Papan Jejak Lembut
                </span>
<span class="text-xs bg-surface-container-lowest px-2 py-0.5 rounded-full font-semibold">Toleransi Gerak Luas</span>
</div>
<div class="bg-surface-container-lowest rounded-DEFAULT p-space-sm shadow-sm relative flex flex-col items-center justify-center min-h-[92px]">
<div class="relative w-40 h-16 flex items-center justify-center">
<svg class="w-full h-full" fill="none" viewbox="0 0 160 60" xmlns="http://www.w3.org/2000/svg">
<line stroke="#cac4d6" stroke-dasharray="4 4" stroke-width="1.5" x1="10" x2="150" y1="12" y2="12"></line>
<line stroke="#c4b0fe" stroke-width="1.5" x1="10" x2="150" y1="36" y2="36"></line>
<line stroke="#cac4d6" stroke-width="1.5" x1="10" x2="150" y1="52" y2="52"></line>
<path d="M 50 48 L 70 16 L 90 48" stroke="#7556d8" stroke-linecap="round" stroke-linejoin="round" stroke-width="6"></path>
<path d="M 58 36 L 82 36" stroke="#7556d8" stroke-linecap="round" stroke-width="6"></path>
<path d="M 105 18 L 105 48 M 105 18 Q 125 18 125 32 Q 105 32 105 32 Q 128 32 128 48 Q 105 48 105 48" stroke="#cac4d6" stroke-dasharray="3 3" stroke-linecap="round" stroke-width="3"></path>
</svg>
<div class="absolute top-2 left-20 bg-secondary text-on-secondary w-7 h-7 rounded-full flex items-center justify-center shadow-md animate-bounce">
<span class="material-symbols-outlined text-sm">edit</span>
</div>
</div>
<div class="w-full flex items-center justify-between text-xs text-on-surface-variant pt-1 px-1">
<span class="flex items-center gap-1 font-semibold text-primary">
<span class="material-symbols-outlined text-sm">mic</span> Rekam Suara Tersedia
                  </span>
<span>Sentuhan Jari / Stylus</span>
</div>
</div>
<div class="flex items-center gap-2 mt-3 pt-2">
<span class="material-symbols-outlined text-base text-secondary">gesture</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Bebas lelah tangan &amp; pegal motorik</span>
</div>
</div>
<div class="flex flex-wrap gap-2 mb-space-lg">
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">timeline</span> Jalur Berpemandu
              </span>
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">mic</span> Dikte Suara
              </span>
<span class="px-space-sm py-1 bg-surface-container rounded-full font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-secondary">extension</span> Susun Kata Balok
              </span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full inline-flex items-center justify-center gap-2 px-space-lg py-space-md bg-secondary hover:opacity-90 text-on-secondary rounded-full font-label-lg text-label-lg font-bold shadow-sm active:translate-y-0.5 transition-all text-center" data-path="writing-studio" href="writing-studio-ayo-menulis.php">
<span>Pilih Menulis (Writing Studio)</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
</div>
</article>
</section>
<section aria-label="Eksplorasi Bebas" class="mb-space-lg">
<div class="bg-gradient-to-r from-surface-container-high via-surface-container-low to-secondary-fixed/40 rounded-xl p-space-md lg:p-space-lg flex flex-col md:flex-row items-center justify-between gap-space-md shadow-sm">
<div class="flex items-center gap-space-md">
<div class="w-16 h-16 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-md">
<span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">explore</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2 mb-1">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">
                  Aku ingin menjelajahi semuanya!
                </span>
<span class="px-2 py-0.5 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full font-bold">Semua Akses</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                Ingin mencoba membaca, berhitung, dan menulis secara serempak? Buka semua modul dalam satu Learning Hub yang seru dan terarah.
              </p>
</div>
</div>
<div class="shrink-0 w-full md:w-auto">
<a class="w-full md:w-auto inline-flex items-center justify-center gap-space-xs px-space-xl py-space-md bg-surface-container-lowest text-primary hover:bg-surface-bright rounded-full font-label-lg text-label-lg font-bold shadow-sm active:scale-98 transition-all" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">
<span>Buka Semua di Learning Hub</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
</div>
</div>
</section>
<section class="grid grid-cols-1 md:grid-cols-3 gap-space-md mb-space-lg">
<div class="bg-surface-container-lowest rounded-lg p-space-md flex items-center gap-space-sm shadow-sm">
<img class="w-16 h-16 rounded-DEFAULT object-cover shrink-0" data-alt="A smiling 9-year-old child wearing comfortable pastel headphones, peacefully reading on an ergonomic tablet with warm soothing screen lighting, soft purple and cream studio setting, happy expression, high quality photographic editorial style." src="assets/images/generated/AO.png"/>
<div>
<h3 class="font-label-md text-label-md text-on-surface font-bold">Ritme Sendiri</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">Tidak ada kata terlambat, setiap langkah kecil adalah kebanggaan.</p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex items-center gap-space-sm shadow-sm">
<img class="w-16 h-16 rounded-DEFAULT object-cover shrink-0" data-alt="Close up photograph of child hands assembling tactile colorful math counting blocks with friendly rounded wooden textures on a warm cream surface with soft ambient room lighting." src="assets/images/generated/AP.png"/>
<div>
<h3 class="font-label-md text-label-md text-on-surface font-bold">Eksplorasi Nyata</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">Belajar lewat gambar, sentuhan, dan interaksi yang hidup.</p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex items-center gap-space-sm shadow-sm">
<img class="w-16 h-16 rounded-DEFAULT object-cover shrink-0" data-alt="Warm modern educational living space showing a child smiling while practicing digital drawing on a screen with an encouraging parent sitting nearby, natural morning sunlight, clean calming lilac pastel tones." src="assets/images/generated/AQ.png"/>
<div>
<h3 class="font-label-md text-label-md text-on-surface font-bold">Bebas Rasa Cemas</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">Dirancang tanpa batasan waktu agar anak merasa aman dan percaya diri.</p>
</div>
</div>
</section>
<section aria-label="Catatan Keamanan dan Kenyamanan" class="bg-surface-container-low rounded-xl p-space-lg mb-space-lg">
<div class="flex flex-col sm:flex-row items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-secondary-fixed text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">favorite</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Catatan Ramah untuk Kita Semua</span>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-semibold">Inklusif &amp; Suportif</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
<strong>LEARNOVA bukan tes atau diagnosa medis.</strong> Halaman ini adalah cara mudah dan penuh kegembiraan bagi anak untuk menemukan gaya belajar yang paling nyaman dan disukai hari ini. Setiap anak adalah pembelajar berbakat dengan keunikan istimewa masing-masing.
            </p>
<div class="flex flex-wrap items-center gap-space-sm pt-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-sm text-primary">verified</span> Mengacu Pedoman Aksesibilitas WCAG
              </span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-sm text-primary">palette</span> Bebas Silau Visual
              </span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-sm text-primary">volume_mute</span> Kontrol Suara Tenang
              </span>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
<script>
  (function() {
    const narratorBtn = document.getElementById('narratorBtn');
    const narratorIcon = document.getElementById('narratorIcon');
    let isSpeaking = false;

    if (narratorBtn && 'speechSynthesis' in window) {
      narratorBtn.addEventListener('click', function() {
        if (isSpeaking) {
          window.speechSynthesis.cancel();
          isSpeaking = false;
          narratorIcon.textContent = 'volume_up';
        } else {
          const text = "Halo teman belajar! Di halaman ini, kamu bisa memilih petualangan belajarmu. Ada membaca bersama cerita seru, berhitung dengan balok warna-warni, atau berlatih menulis bertahap. Kamu juga bisa menjelajahi semuanya bersama-sama. Pilih yang paling kamu sukai ya!";
          const utterance = new SpeechSynthesisUtterance(text);
          utterance.lang = 'id-ID';
          utterance.rate = (localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : 0.9);
          
          utterance.onend = function() {
            isSpeaking = false;
            narratorIcon.textContent = 'volume_up';
          };
          
          utterance.onerror = function() {
            isSpeaking = false;
            narratorIcon.textContent = 'volume_up';
          };

          window.speechSynthesis.speak(utterance);
          isSpeaking = true;
          narratorIcon.textContent = 'pause';
        }
      });
    }
  })();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>