<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/status-kosong-pemberitahuan.css">
</head><body data-page="status-kosong-pemberitahuan" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="status-kosong-pemberitahuan"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
<div class="flex flex-col gap-space-sm max-w-2xl">
<div class="flex items-center gap-space-xs">
<span class="px-space-sm py-space-xs rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
            SISTEM KOMPONEN RAMAH
          </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">7 STATUS UTAMA</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">
          Status Kosong &amp; Pemberitahuan
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Koleksi pesan suportif yang dirancang tenang, jelas, dan bebas rasa cemas untuk mendampingi setiap langkah belajar anak.
        </p>
</div>
<div aria-label="Filter kategori status" class="flex flex-wrap items-center gap-space-xs bg-surface-container-low p-space-xs rounded-full shadow-sm" role="tablist">
<button class="filter-btn px-space-md py-space-xs rounded-full bg-primary text-on-primary font-label-md text-label-md transition-all cursor-pointer" data-filter="all" type="button">
          Semua (7)
        </button>
<button class="filter-btn px-space-md py-space-xs rounded-full bg-transparent text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all cursor-pointer" data-filter="empty" type="button">
          Status Kosong
        </button>
<button class="filter-btn px-space-md py-space-xs rounded-full bg-transparent text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all cursor-pointer" data-filter="system" type="button">
          Memuat &amp; Gangguan
        </button>
<button class="filter-btn px-space-md py-space-xs rounded-full bg-transparent text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all cursor-pointer" data-filter="success" type="button">
          Konfirmasi
        </button>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<article class="status-card lg:col-span-7 bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col md:flex-row items-center gap-space-lg" data-category="empty">
<div class="w-full md:w-5/12 shrink-0">
<div class="relative rounded-lg overflow-hidden bg-primary-fixed/40 aspect-square">
<img class="w-full h-full object-cover" data-alt="Warm editorial illustration of a friendly young child wearing comfortable headphones sitting beside a glowing open storybook and floating soft violet stars in a calm sunlit studio room, soft cream and lavender palette, gentle rounded shapes, reassuring atmosphere" src="assets/images/generated/AB.png"/>
</div>
</div>
<div class="flex flex-col gap-space-md min-w-0 flex-1">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-xl" style="font-variation-settings: 'FILL' 1;">explore</span>
<span class="font-label-sm text-label-sm text-primary">01 / BELUM ADA AKTIVITAS SELESAI</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Yuk, mulai petualangan pertamamu!
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Ruang belajarmu masih bersih dan siap diisi. Pilih satu aktivitas ringan untuk memulai langkah pertamamu hari ini.
          </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<button class="px-space-lg py-space-sm rounded-full bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-all cursor-pointer flex items-center gap-space-xs" type="button">
<span>Mulai Petualangan</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</button>
<button class="px-space-md py-space-sm rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md hover:bg-secondary-container transition-all cursor-pointer" type="button">
              Lihat Contoh
            </button>
</div>
</div>
</article>
<article class="status-card lg:col-span-5 bg-surface-container-low rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col justify-between gap-space-md" data-category="empty">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between gap-space-sm">
<span class="font-label-sm text-label-sm text-secondary">02 / PENCARIAN KOSONG</span>
<div class="w-12 h-12 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed shrink-0">
<span class="material-symbols-outlined text-2xl">search_off</span>
</div>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface">
            Hmm, aktivitas belum ditemukan. Coba kata kunci lain ya!
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Mungkin ada huruf yang tertukar, atau kamu bisa pilih topik populer di bawah ini:
          </p>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex flex-wrap gap-space-xs">
<button class="px-space-md py-space-xs rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors cursor-pointer" type="button">
              Membaca Kata
            </button>
<button class="px-space-md py-space-xs rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors cursor-pointer" type="button">
              Berhitung Visual
            </button>
<button class="px-space-md py-space-xs rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors cursor-pointer" type="button">
              Menulis Rapi
            </button>
</div>
<button class="w-full py-space-sm rounded-full bg-surface-container-highest text-on-surface font-label-md text-label-md hover:bg-secondary-fixed transition-colors cursor-pointer" type="button">
            Reset Pencarian
          </button>
</div>
</article>
<article class="status-card lg:col-span-4 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md" data-category="empty">
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm text-tertiary">03 / BELUM ADA LENCANA</span>
<div class="flex items-center gap-space-md py-space-sm">
<div class="w-16 h-16 rounded-full bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed shrink-0">
<span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
</div>
<div class="flex gap-space-xs">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-outline">
<span class="material-symbols-outlined text-lg">star</span>
</div>
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-outline">
<span class="material-symbols-outlined text-lg">star</span>
</div>
</div>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface">
            Koleksi lencanamu masih menunggu!
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Setiap usaha kecil sangat berarti. Selesaikan satu sesi bermain untuk membuka lencana pertamamu.
          </p>
</div>
<button class="w-full py-space-sm rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md hover:bg-tertiary-fixed-dim transition-colors cursor-pointer" type="button">
          Lihat Daftar Lencana
        </button>
</article>
<article class="status-card lg:col-span-4 bg-surface-container rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md" data-category="system">
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm text-primary">04 / AKTIVITAS SEDANG DIMUAT</span>
<div class="flex items-center gap-space-md py-space-sm">
<svg aria-hidden="true" class="w-14 h-14 text-primary animate-spin" fill="none" viewbox="0 0 48 48">
<circle cx="24" cy="24" r="20" stroke="currentColor" stroke-opacity="0.2" stroke-width="5"></circle>
<path d="M24 4a20 20 0 0 1 20 20" stroke="currentColor" stroke-linecap="round" stroke-width="5"></path>
</svg>
<div class="flex flex-col gap-space-xs flex-1">
<div class="h-3 w-3/4 rounded-full bg-surface-container-highest animate-pulse"></div>
<div class="h-3 w-1/2 rounded-full bg-surface-container-highest animate-pulse"></div>
</div>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface">
            Sebentar ya, ruang belajarmu sedang disiapkan...
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Kami sedang menata kartu kata dan suara agar nyaman digunakan. Tarik napas pelan sejenak.
          </p>
</div>
<div class="px-space-md py-space-xs rounded-full bg-surface-container-lowest text-on-surface-variant font-label-sm text-label-sm self-start">
          Memuat materi interaktif...
        </div>
</article>
<article class="status-card lg:col-span-4 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md" data-category="system">
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm text-error">05 / SEDANG TIDAK TERSEDIA</span>
<div class="w-full h-32 rounded-lg overflow-hidden bg-error-container/30">
<img class="w-full h-full object-cover" data-alt="Calm minimalist illustration of a cozy sleeping cloud resting on a soft pillow next to a closed book, warm cream and soft lavender tones, gentle peaceful mood, no scary elements" src="assets/images/generated/AC.png"/>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface">
            Aktivitas ini sedang beristirahat sejenak
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Jangan khawatir, progresmu tetap aman. Kamu bisa mencoba memuat ulang atau memilih aktivitas lain.
          </p>
</div>
<div class="flex items-center gap-space-xs">
<button class="flex-1 py-space-sm rounded-full bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-colors cursor-pointer" type="button">
            Coba Lagi
          </button>
<button class="px-space-md py-space-sm rounded-full bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors cursor-pointer" type="button">
            Beranda
          </button>
</div>
</article>
<article class="status-card lg:col-span-6 bg-primary-fixed rounded-xl p-space-lg shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md" data-category="success">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-primary-fixed-variant">06 / KONFIRMASI PENGATURAN</span>
<h3 class="font-headline-sm text-headline-sm text-on-primary-fixed">
              Pengaturan aksesibilitas berhasil disimpan!
            </h3>
<p class="font-body-md text-body-md text-on-primary-fixed-variant">
              Ukuran huruf, warna latar, dan bantuan suara kini sudah menyesuaikan kenyamananmu.
            </p>
</div>
</div>
<button class="shrink-0 px-space-md py-space-sm rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-surface-container-low transition-colors cursor-pointer" onclick="showToast('Pengaturan aksesibilitas berhasil disimpan!')" type="button">
          Simulasikan
        </button>
</article>
<article class="status-card lg:col-span-6 bg-tertiary-fixed rounded-xl p-space-lg shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md" data-category="success">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-tertiary text-on-tertiary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">cloud_done</span>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant">07 / KONFIRMASI PROGRES</span>
<h3 class="font-headline-sm text-headline-sm text-on-tertiary-fixed">
              Hebat! Progres belajarmu sudah tersimpan aman.
            </h3>
<p class="font-body-md text-body-md text-on-tertiary-fixed-variant">
              Kamu bisa beristirahat kapan saja dan melanjutkan lagi nanti tanpa kehilangan bintang.
            </p>
</div>
</div>
<button class="shrink-0 px-space-md py-space-sm rounded-full bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-surface-container-low transition-colors cursor-pointer" onclick="showToast('Hebat! Progres belajarmu sudah tersimpan aman.')" type="button">
          Simulasikan
        </button>
</article>
</div>
</section>
<div class="fixed bottom-6 right-6 z-50 hidden items-center gap-space-sm px-space-lg py-space-md rounded-full bg-inverse-surface text-inverse-on-surface shadow-xl transition-all" id="live-toast">
<span class="material-symbols-outlined text-tertiary-fixed" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span class="font-label-md text-label-md" id="live-toast-text"></span>
</div>
</div>
<script>
  const filterButtons = document.querySelectorAll('.filter-btn');
  const statusCards = document.querySelectorAll('.status-card');

  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const filter = btn.getAttribute('data-filter');

      filterButtons.forEach(b => {
        b.classList.remove('bg-primary', 'text-on-primary');
        b.classList.add('bg-transparent', 'text-on-surface-variant');
      });
      btn.classList.remove('bg-transparent', 'text-on-surface-variant');
      btn.classList.add('bg-primary', 'text-on-primary');

      statusCards.forEach(card => {
        const category = card.getAttribute('data-category');
        if (filter === 'all' || category === filter) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });
    });
  });

  let toastTimeout;
  function showToast(message) {
    const toast = document.getElementById('live-toast');
    const toastText = document.getElementById('live-toast-text');
    toastText.textContent = message;
    toast.classList.remove('hidden');
    toast.classList.add('flex');

    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
      toast.classList.add('hidden');
      toast.classList.remove('flex');
    }, 3200);
  }
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>