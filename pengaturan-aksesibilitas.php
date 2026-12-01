<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/pengaturan-aksesibilitas.css">
</head><body data-page="pengaturan-aksesibilitas" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="pengaturan-aksesibilitas"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="px-space-sm py-space-xs bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm rounded-full uppercase tracking-wider">Ruang Kenyamanan Belajar</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">•</span>
<span class="font-label-sm text-label-sm text-secondary">Aksesibilitas Personal</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">Sesuaikan Pengalaman Belajarmu</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
          Atur ukuran huruf, warna latar, dan suara bacaan sesuai kenyamanan matamu. Setiap perubahan langsung terlihat di kotak cerita sebelah kanan.
        </p>
</div>
<div class="lg:col-span-5">
<div class="relative rounded-lg overflow-hidden bg-surface-container shadow-md p-space-sm">
<img alt="Ilustrasi ruang belajar nyaman" class="w-full h-48 object-cover rounded-DEFAULT" data-alt="A warm, inviting, sunlit study desk illustration for children aged 7 to 12, featuring soft lavender and warm cream tones, an open storybook, pastel colored pencils, and a friendly glowing reading lamp, rendered in a calm soft editorial minimalist style with zero visual clutter." src="assets/images/generated/B.png"/>
<div class="mt-space-xs flex items-center justify-between px-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Profil aktif: Pengaturan Nyaman</span>
<span class="font-label-sm text-label-sm text-primary font-bold">Mengacu WCAG</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<div class="bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">format_size</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Ukuran &amp; Jarak Teks</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Geser tombol untuk memperbesar huruf dan memberi ruang napas antar baris.</p>
</div>
</div>
<div class="bg-surface-container-low rounded-DEFAULT p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface" for="slider-font-size">Ukuran Teks (2 pilihan)</label>
<span class="px-space-sm py-space-xs bg-primary text-on-primary font-label-md text-label-md rounded-full" id="val-font-size">16 / 18 px</span>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Kecil</span>
<div aria-label="Pilihan ukuran teks" class="learnova-size-options" role="group"><button class="learnova-size-choice" data-learnova-size="small" type="button">A− <span>Standar</span></button><button class="learnova-size-choice" data-learnova-size="large" type="button">A+ <span>Besar</span></button></div>
<span class="font-label-lg text-label-lg text-on-surface-variant">Besar</span>
</div>
</div>
<div class="bg-surface-container-low rounded-DEFAULT p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface" for="slider-line-height">Jarak Baris (Line Spacing)</label>
<span class="px-space-sm py-space-xs bg-secondary text-on-secondary font-label-md text-label-md rounded-full" id="val-line-height">1.8x</span>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Rapat</span>
<input class="w-full h-3 bg-surface-container-highest rounded-full appearance-none cursor-pointer accent-primary" id="slider-line-height" max="2.6" min="1.4" step="0.2" type="range" value="1.8"/>
<span class="font-label-lg text-label-lg text-on-surface-variant">Lega</span>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">font_download</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Pilihan Huruf (Font)</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Pilih bentuk huruf yang paling mudah kamu bedakan saat membaca.</p>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm" id="font-selector">
<button class="font-option p-space-md rounded-DEFAULT bg-surface-container-low text-on-surface flex flex-col items-start gap-space-xs text-left transition-all hover:bg-surface-container cursor-pointer" data-font="Plus Jakarta Sans" type="button">
<span class="font-headline-sm text-headline-sm">Aa Bb</span>
<span class="font-label-md text-label-md">Plus Jakarta Sans</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Bersih &amp; modern</span>
</button>
<button class="font-option p-space-md rounded-DEFAULT bg-primary-fixed text-on-primary-fixed shadow-sm flex flex-col items-start gap-space-xs text-left transition-all cursor-pointer" data-font="Atkinson Hyperlegible Next" type="button">
<span class="font-headline-sm text-headline-sm">Aa Bb</span>
<span class="font-label-md text-label-md font-bold">Atkinson Hyperlegible</span>
<span class="font-label-sm text-label-sm text-on-primary-fixed-variant">Huruf sangat jelas</span>
</button>
<button class="font-option p-space-md rounded-DEFAULT bg-surface-container-low text-on-surface flex flex-col items-start gap-space-xs text-left transition-all hover:bg-surface-container cursor-pointer" data-font="OpenDyslexic" type="button">
<span class="font-headline-sm text-headline-sm">Aa Bb</span>
<span class="font-label-md text-label-md">OpenDyslexic</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Ramah disleksia</span>
</button>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">palette</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Warna Latar Nyaman</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Pilih warna kertas yang tidak membuat matamu silau.</p>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm" id="bg-selector">
<button class="bg-option p-space-md rounded-DEFAULT bg-primary-fixed text-on-primary-fixed shadow-sm flex items-center gap-space-sm text-left transition-all cursor-pointer" data-bg="warm-cream" type="button">
<span class="w-10 h-10 rounded-full bg-tertiary-fixed/40 shadow-sm shrink-0"></span>
<div class="min-w-0">
<div class="font-label-md text-label-md font-bold truncate">Warm Cream</div>
<div class="font-label-sm text-label-sm text-on-primary-fixed-variant">#FFF9F1</div>
</div>
</button>
<button class="bg-option p-space-md rounded-DEFAULT bg-surface-container-low text-on-surface flex items-center gap-space-sm text-left transition-all hover:bg-surface-container cursor-pointer" data-bg="soft-lilac" type="button">
<span class="w-10 h-10 rounded-full bg-surface-container-high shadow-sm shrink-0"></span>
<div class="min-w-0">
<div class="font-label-md text-label-md truncate">Soft Lilac</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">#F0ECFA</div>
</div>
</button>
<button class="bg-option p-space-md rounded-DEFAULT bg-surface-container-low text-on-surface flex items-center gap-space-sm text-left transition-all hover:bg-surface-container cursor-pointer" data-bg="pure-white" type="button">
<span class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm shrink-0"></span>
<div class="min-w-0">
<div class="font-label-md text-label-md truncate">Putih Bersih</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">#FFFFFF</div>
</div>
</button>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">tune</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Kenyamanan Visual &amp; Suara</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Aktifkan alat bantu fokus dan atur kecepatan suara pembaca.</p>
</div>
</div>
<div class="flex flex-col gap-space-sm">
<label class="p-space-md rounded-DEFAULT bg-surface-container-low flex items-center justify-between gap-space-md cursor-pointer hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-2xl">contrast</span>
<div>
<div class="font-label-lg text-label-lg text-on-surface">Mode Kontras Tinggi</div>
<div class="font-body-md text-body-md text-on-surface-variant">Mempertegas warna tulisan agar lebih mudah dibaca.</div>
</div>
</div>
<input class="w-7 h-7 accent-primary rounded-DEFAULT cursor-pointer shrink-0" id="toggle-contrast" type="checkbox"/>
</label>
<label class="p-space-md rounded-DEFAULT bg-surface-container-low flex items-center justify-between gap-space-md cursor-pointer hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-2xl">center_focus_strong</span>
<div>
<div class="font-label-lg text-label-lg text-on-surface">Mode Fokus Membaca</div>
<div class="font-body-md text-body-md text-on-surface-variant">Menyorot satu baris bacaan agar mata tidak mudah melompat.</div>
</div>
</div>
<input checked="" class="w-7 h-7 accent-primary rounded-DEFAULT cursor-pointer shrink-0" id="toggle-focus" type="checkbox"/>
</label>
<label class="p-space-md rounded-DEFAULT bg-surface-container-low flex items-center justify-between gap-space-md cursor-pointer hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-2xl">motion_photos_off</span>
<div>
<div class="font-label-lg text-label-lg text-on-surface">Kurangi Animasi</div>
<div class="font-body-md text-body-md text-on-surface-variant">Membuat tampilan lebih tenang tanpa gerakan berlebih.</div>
</div>
</div>
<input class="w-7 h-7 accent-primary rounded-DEFAULT cursor-pointer shrink-0" id="toggle-motion" type="checkbox"/>
</label>
</div>
<div class="bg-surface-container-low rounded-DEFAULT p-space-md flex flex-col gap-space-xs mt-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-xl">record_voice_over</span>
<label class="font-label-lg text-label-lg text-on-surface" for="slider-tts-speed">Kecepatan Suara (Text-to-Speech)</label>
</div>
<span class="px-space-sm py-space-xs bg-primary text-on-primary font-label-md text-label-md rounded-full" id="val-tts-speed">1.0x Normal</span>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Lambat</span>
<input class="w-full h-3 bg-surface-container-highest rounded-full appearance-none cursor-pointer accent-primary" id="slider-tts-speed" max="1.4" min="0.6" step="0.2" type="range" value="1.0"/>
<span class="font-label-lg text-label-lg text-on-surface-variant">Cepat</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row items-center gap-space-md pt-space-xs">
<button class="w-full sm:w-auto px-space-xl py-space-md bg-primary text-on-primary font-label-lg text-label-lg rounded-full shadow-md hover:bg-primary-container transition-all cursor-pointer flex items-center justify-center gap-space-xs" id="btn-save" type="button">
<span class="material-symbols-outlined text-xl">check_circle</span>
<span>Simpan Pengaturan</span>
</button>
<button class="w-full sm:w-auto px-space-lg py-space-md bg-surface-container text-on-surface font-label-lg text-label-lg rounded-full hover:bg-surface-container-high transition-all cursor-pointer flex items-center justify-center gap-space-xs" id="btn-reset" type="button">
<span class="material-symbols-outlined text-xl">restart_alt</span>
<span>Kembalikan ke Default</span>
</button>
</div>
<div class="hidden p-space-md rounded-DEFAULT bg-primary-fixed text-on-primary-fixed font-label-md text-label-md flex items-center gap-space-sm shadow-sm" id="status-banner">
<span class="material-symbols-outlined text-xl">task_alt</span>
<span id="status-text">Pengaturan berhasil disimpan!</span>
</div>
</div>
<div class="lg:col-span-5 lg:sticky lg:top-28 flex flex-col gap-space-md">
<div class="bg-surface-container rounded-lg p-space-lg shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-2xl">visibility</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Pratinjau Langsung</h2>
</div>
<button class="px-space-md py-space-xs bg-primary text-on-primary font-label-md text-label-md rounded-full shadow-sm hover:bg-primary-container transition-all cursor-pointer flex items-center gap-space-xs" id="btn-speak" type="button">
<span class="material-symbols-outlined text-lg">volume_up</span>
<span>Dengarkan</span>
</button>
</div>
<div class="rounded-lg p-space-lg shadow-sm transition-all duration-300" id="preview-box" style="background-color: #FFF9F1; color: #201731; font-family: 'Atkinson Hyperlegible Next', sans-serif; font-size: 18px; line-height: 1.8;">
<div class="font-label-sm text-label-sm uppercase tracking-wider text-primary mb-space-xs">Contoh Cerita</div>
<h3 class="font-bold mb-space-sm" style="font-size: 1.25em;">Petualangan Bintang Kecil</h3>
<p class="mb-space-sm px-space-xs rounded-DEFAULT transition-colors" id="preview-line-1">
              Di sebuah taman yang tenang, Lala menemukan buku bersinar berwarna ungu lembut.
            </p>
<p class="mb-space-sm px-space-xs rounded-DEFAULT bg-primary-fixed/60 transition-colors" id="preview-line-2">
              Setiap kata di dalamnya dapat bersuara ramah dan membantu Lala membaca tanpa terburu-buru.
            </p>
<p class="px-space-xs rounded-DEFAULT transition-colors" id="preview-line-3">
              Hari ini, Lala belajar dengan hati gembira dan penuh rasa percaya diri.
            </p>
</div>
<div class="bg-surface-container-lowest rounded-DEFAULT p-space-md flex flex-wrap items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Ringkasan aktif:</span>
<span class="px-space-sm py-0.5 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full" id="summary-font">Atkinson Hyperlegible</span>
<span class="px-space-sm py-0.5 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full" id="summary-size">18 px</span>
<span class="px-space-sm py-0.5 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full" id="summary-bg">Warm Cream</span>
</div>
</div>
</div>
</div>
</section>
</div>
<script>(() => {
const root=document.documentElement;
const prefs=(()=>{try{return JSON.parse(localStorage.getItem('learnovaAccessibility')||'{}')}catch(e){return {}}})();
const size=prefs.size==='large'?'large':'small';
function applySize(s){prefs.size=s;root.style.fontSize=s==='large'?'18px':'16px';document.querySelectorAll('[data-learnova-size]').forEach(b=>{b.classList.toggle('is-selected',b.dataset.learnovaSize===s);b.setAttribute('aria-pressed',b.dataset.learnovaSize===s?'true':'false')});const v=document.getElementById('val-font-size');if(v)v.textContent=s==='large'?'18 px':'16 px';const sum=document.getElementById('summary-size');if(sum)sum.textContent=s==='large'?'18 px':'16 px';localStorage.setItem('learnovaAccessibility',JSON.stringify(prefs));}
document.querySelectorAll('[data-learnova-size]').forEach(b=>b.addEventListener('click',()=>applySize(b.dataset.learnovaSize)));applySize(size);
const contrast=document.getElementById('toggle-contrast');if(contrast){contrast.checked=!!prefs.contrast;contrast.addEventListener('change',()=>{prefs.contrast=contrast.checked;root.classList.toggle('learnova-comfort-contrast',contrast.checked);localStorage.setItem('learnovaAccessibility',JSON.stringify(prefs));});root.classList.toggle('learnova-comfort-contrast',!!prefs.contrast);}
const line=document.getElementById('slider-line-height');if(line){line.value=prefs.lineHeight||1.8;line.addEventListener('input',()=>{prefs.lineHeight=line.value;document.body.style.lineHeight=line.value;localStorage.setItem('learnovaAccessibility',JSON.stringify(prefs));});}
const speed=document.getElementById('slider-tts-speed');if(speed){speed.value=prefs.speed||1;const v=document.getElementById('val-tts-speed');if(v)v.textContent=Number(speed.value).toFixed(1)+'x';speed.addEventListener('input',()=>{prefs.speed=speed.value;if(v)v.textContent=Number(speed.value).toFixed(1)+'x';localStorage.setItem('learnovaAccessibility',JSON.stringify(prefs));});}
const speak=document.getElementById('btn-speak');if(speak)speak.addEventListener('click',()=>{const t=document.querySelector('#preview-box')?.innerText||'';if(!('speechSynthesis'in window)){alert('Browser ini belum mendukung Baca Nyaring.');return;}speechSynthesis.cancel();const u=new SpeechSynthesisUtterance(t);u.lang='id-ID';u.rate=Number(speed?.value||1);speechSynthesis.speak(u);});
const save=document.getElementById('btn-save');if(save)save.addEventListener('click',()=>{localStorage.setItem('learnovaAccessibility',JSON.stringify(prefs));const s=document.getElementById('status-banner');if(s){s.classList.remove('hidden');const t=document.getElementById('status-text');if(t)t.textContent='Pengaturan aksesibilitas berhasil disimpan.';}});
const reset=document.getElementById('btn-reset');if(reset)reset.addEventListener('click',()=>{localStorage.removeItem('learnovaAccessibility');location.reload();});
const fontOptions=document.querySelectorAll('.font-option');fontOptions.forEach(b=>b.addEventListener('click',()=>{prefs.font=b.dataset.font||'Atkinson Hyperlegible Next';document.body.style.fontFamily='\"'+prefs.font+'\", Arial, sans-serif';fontOptions.forEach(x=>x.classList.toggle('is-selected',x===b));const sf=document.getElementById('summary-font');if(sf)sf.textContent=prefs.font.replace(' Next','');localStorage.setItem('learnovaAccessibility',JSON.stringify(prefs));}));
const bgMap={'warm-cream':'#fff9f1','soft-lilac':'#f0ecfa','pure-white':'#ffffff'};const bgOptions=document.querySelectorAll('.bg-option');bgOptions.forEach(b=>b.addEventListener('click',()=>{prefs.background=b.dataset.bg||'warm-cream';const box=document.getElementById('preview-box');if(box)box.style.backgroundColor=bgMap[prefs.background]||'#fff9f1';bgOptions.forEach(x=>x.classList.toggle('is-selected',x===b));const sb=document.getElementById('summary-bg');if(sb)sb.textContent=b.innerText.split('\n')[0].trim();localStorage.setItem('learnovaAccessibility',JSON.stringify(prefs));}));
const focus=document.getElementById('toggle-focus');if(focus)focus.addEventListener('change',()=>{const line=document.getElementById('preview-line-2');if(line)line.style.background=focus.checked?'#e7deff':'transparent';});
const motion=document.getElementById('toggle-motion');if(motion)motion.addEventListener('change',()=>{document.body.classList.toggle('learnova-reduced-motion',motion.checked);});

})();</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>