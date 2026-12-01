<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/pages/beranda.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/index.css">
</head><body data-page="index" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="index"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a aria-current="page" class="px-space-md py-space-xs transition-colors bg-primary-container text-on-primary font-bold rounded-full shadow-sm learnova-nav-active" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="relative w-full px-gutter-mobile lg:px-margin pt-space-xl pb-space-xl overflow-hidden bg-gradient-to-b from-surface via-surface-container-low to-surface">
<div class="absolute -top-24 -left-20 w-96 h-96 rounded-full bg-secondary-fixed/40 blur-3xl pointer-events-none"></div>
<div class="absolute top-1/3 -right-24 w-80 h-80 rounded-full bg-tertiary-fixed/30 blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto flex flex-col gap-space-xl relative z-10">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 bg-surface-container-highest text-on-secondary-container font-label-md text-label-md rounded-full shadow-sm">
<span class="material-symbols-outlined text-primary text-base">diversity_3</span>
          Inklusif: Disleksia, Diskalkulia, Disgrafia
        </span>
<span class="inline-flex items-center gap-1.5 px-space-md py-1 bg-surface-container-lowest text-on-surface font-label-md text-label-md rounded-full shadow-sm">
<span class="material-symbols-outlined text-tertiary text-base">verified</span>
          Dirancang Mengacu Pedoman WCAG
        </span>
<span class="inline-flex items-center gap-1.5 px-space-md py-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md rounded-full shadow-sm">
<span class="material-symbols-outlined text-base">timer_off</span>
          Bebas Tekanan Waktu
        </span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-bold">Ruang Belajar Ramah Saraf &amp; Sensorik</span>
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight leading-tight">
              Setiap Anak Punya Cara Belajar yang <span class="text-primary underline decoration-tertiary-fixed-dim decoration-wavy decoration-2 underline-offset-8">Berbeda</span>.
            </h1>
</div>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-2xl">
            Temukan cara belajar yang lebih menyenangkan melalui visualisasi, audio, dan aktivitas interaktif yang dirancang khusus untuk kenyamanan setiap anak.
          </p>
<div class="w-full max-w-xl p-space-sm bg-surface-container-lowest rounded-full shadow-sm flex items-center justify-between gap-space-sm transition-all hover:shadow-md">
<div class="flex items-center gap-space-xs">
<button aria-label="Putar contoh suara ramah pemandu" class="w-12 h-12 shrink-0 rounded-full bg-primary text-on-primary flex items-center justify-center transition-transform active:scale-95 shadow-sm focus:outline-none" id="heroAudioToggle" type="button">
<span class="material-symbols-outlined text-2xl" id="heroAudioIcon">play_arrow</span>
</button>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Dengarkan panduan suara ramah</span>
<span class="font-label-sm text-label-sm text-on-surface-variant" id="heroAudioStatus">Suara Kiki • Pelan &amp; Jelas (10s)</span>
</div>
</div>
<div class="hidden sm:flex items-center gap-1 pr-space-md">
<span class="w-1 h-3 bg-secondary-container rounded-full animate-pulse"></span>
<span class="w-1 h-6 bg-primary rounded-full animate-pulse"></span>
<span class="w-1 h-4 bg-tertiary-fixed-dim rounded-full animate-pulse"></span>
<span class="w-1 h-7 bg-primary rounded-full animate-pulse"></span>
<span class="w-1 h-3 bg-secondary-container rounded-full animate-pulse"></span>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs px-space-lg py-3.5 bg-primary text-on-primary font-label-lg text-label-lg rounded-full shadow-md hover:bg-primary-container transition-all active:translate-y-0.5" href="jelajahi-aktivitas.php">
<span>Mulai Belajar</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-lg py-3.5 bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg rounded-full shadow-sm hover:bg-surface-container-high transition-all" href="tentang-learnova.php">
<span class="material-symbols-outlined text-xl">explore</span>
<span>Jelajahi Fitur</span>
</a>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-space-xs pt-space-xs whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-lg">check_circle</span>
<span>Tanpa Iklan Bising</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-lg">check_circle</span>
<span>Font Ramah Disleksia</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-lg">check_circle</span>
<span>Dukungan Multisensori</span>
</div>
</div>
</div>
<div class="lg:col-span-5 relative flex justify-center">
<div class="w-full max-w-lg bg-surface-container-lowest rounded-xl p-space-md shadow-xl flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-error-container"></span>
<span class="w-3 h-3 rounded-full bg-tertiary-fixed"></span>
<span class="w-3 h-3 rounded-full bg-secondary-fixed"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant ml-2 font-bold">Studio Belajar Tenang</span>
</div>
<span class="px-space-sm py-0.5 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full font-bold"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span> 3 Aktivitas Siap</span>
</div>
<div class="relative w-full h-72 rounded-lg overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover" data-alt="Three joyful children with diverse learning abilities gathered around an inviting warm cream learning table. One child explores a colorful illustrated open storybook with soft audio visualizer waves, another child builds tactile geometric counting number blocks in lilac, pastel yellow and sky blue, and the third child practices writing graceful letter strokes on an interactive screen. Warm golden sunlight, soft editorial illustration style, calming pastel palette, comforting studio atmosphere." src="assets/images/generated/M.png"/>
<div class="absolute bottom-3 left-3 bg-surface-container-lowest/90 backdrop-blur-md px-space-sm py-1 rounded-full shadow-md flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-base">auto_stories</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">Reading Buddy: Suara Lembut</span>
</div>
<div class="absolute top-3 right-3 bg-tertiary-container text-on-tertiary-container px-space-sm py-1 rounded-full shadow-md flex items-center gap-1.5 font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-base">calculate</span>
<span>Taman Angka Aktif</span>
</div>
</div>
<div class="bg-surface-container-low p-space-sm rounded-DEFAULT flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold">K</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface font-bold">Kiki sang Pemandu</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">"Kamu hebat, ambil waktu sebanyak yang kamu mau!"</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-xl">favorite</span>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface" id="fitur-belajar">
<div class="max-w-7xl mx-auto flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary font-bold">Pilar Pembelajaran</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
            Kenali Cara Belajarmu
          </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
            Setiap metode dirancang berbasis pendekatan multisensori yang menghormati ritme alami dan rasa ingin tahu anak.
          </p>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-primary">psychology_alt</span>
<span>Disesuaikan bersama pakar ortopedagogik</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md hover:shadow-xl transition-all flex flex-col justify-between gap-space-md group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="px-space-md py-1 bg-surface-container-high text-on-secondary-container font-label-sm text-label-sm rounded-full font-bold">
                Membaca &amp; Fonik
              </span>
<div class="w-12 h-12 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-2xl">record_voice_over</span>
</div>
</div>
<div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="An open, welcoming children storybook graphic showing highlighted sentence pacing line, high-legibility dyslexia-friendly letters with weighted bottoms, and cheerful audio soundwaves drifting upwards. Pastel violet and soft cream tones with comforting warm lighting." src="assets/images/generated/N.png"/>
<div class="absolute bottom-2 left-2 px-space-xs py-0.5 bg-surface-container-lowest/90 backdrop-blur-md rounded-full text-on-surface font-label-sm text-label-sm flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-primary text-sm">volume_up</span>
<span>Baca Nyaring Baris-demi-Baris</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-md text-headline-md text-on-surface">Disleksia</h3>
<p class="font-body-md text-body-md text-secondary font-semibold">Reading Buddy: Belajar membaca dengan bantuan audio dan visual.</p>
<p class="font-body-md text-body-md text-on-surface-variant">
                Menghilangkan kecemasan membaca kata-kata panjang. Huruf dirancang memiliki bobot bawah yang seimbang agar tidak berputar atau terbalik dalam persepsi visual anak.
              </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Font Ramah Disleksia</span>
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Panduan Garis Fokus</span>
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Kontras Lembut</span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full flex items-center justify-between px-space-md py-3 bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full hover:bg-secondary-container transition-colors shadow-sm" href="reading-buddy-pengenalan.php">
<span class="font-bold">Coba Reading Buddy</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md hover:shadow-xl transition-all flex flex-col justify-between gap-space-md group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="px-space-md py-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full font-bold">
                Logika &amp; Angka
              </span>
<div class="w-12 h-12 rounded-full bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
<span class="material-symbols-outlined text-2xl">extension</span>
</div>
</div>
<div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Playful tactile counting blocks arranged on a wooden table, representing numbers visually in stacks of pastel golden yellow, soft lavender, and mint green. A friendly animated number line path in the background. Clean, relaxing composition with no intimidating math symbols." src="assets/images/generated/O.png"/>
<div class="absolute bottom-2 left-2 px-space-xs py-0.5 bg-surface-container-lowest/90 backdrop-blur-md rounded-full text-on-surface font-label-sm text-label-sm flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-tertiary text-sm">widgets</span>
<span>Blok Hitung Visual</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-md text-headline-md text-on-surface">Diskalkulia</h3>
<p class="font-body-md text-body-md text-tertiary font-semibold">Number Explorer: Memahami angka melalui permainan dan visualisasi.</p>
<p class="font-body-md text-body-md text-on-surface-variant">
                Membantu anak memahami "kuantitas" dan "hubungan spasial" secara konkret, bukan sekadar menghafal rumus abstrak di atas kertas putih yang membingungkan.
              </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Konsep Blok Warna</span>
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Bebas Timer Waktu</span>
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Garis Bilangan Taktil</span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full flex items-center justify-between px-space-md py-3 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md rounded-full hover:bg-tertiary-fixed-dim transition-colors shadow-sm" href="number-explorer-pengenalan.php">
<span class="font-bold">Coba Number Explorer</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md hover:shadow-xl transition-all flex flex-col justify-between gap-space-md group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="px-space-md py-1 bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm rounded-full font-bold">
                Motorik &amp; Menulis
              </span>
<div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
<span class="material-symbols-outlined text-2xl">draw</span>
</div>
</div>
<div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Digital tablet screen displaying a warm dotted letter tracing guide for children. A friendly stylus pen rest next to a microphone icon for speech-to-text dictation. Generous line spacing, soft purple guides, supportive and reassuring educational setting." src="assets/images/generated/P.png"/>
<div class="absolute bottom-2 left-2 px-space-xs py-0.5 bg-surface-container-lowest/90 backdrop-blur-md rounded-full text-on-surface font-label-sm text-label-sm flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-primary text-sm">mic</span>
<span>Dikte Suara &amp; Tracing Santai</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-md text-headline-md text-on-surface">Disgrafia</h3>
<p class="font-body-md text-body-md text-primary font-semibold">Writing Studio: Melatih kemampuan menulis dengan cara bertahap.</p>
<p class="font-body-md text-body-md text-on-surface-variant">
                Mengurangi kelelahan fisik motorik halus tangan dengan menggabungkan penyusunan blok kata, tracing huruf tanpa tekanan, serta dukungan dikte suara ke teks.
              </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Garis Pandu Lebar</span>
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Blok Susun Kalimat</span>
<span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-full">Speech-to-Text</span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full flex items-center justify-between px-space-md py-3 bg-primary text-on-primary font-label-md text-label-md rounded-full hover:bg-primary-container transition-colors shadow-sm" href="writing-studio-ayo-menulis.php">
<span class="font-bold">Coba Writing Studio</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto flex flex-col gap-space-lg">
<div class="flex flex-col items-center text-center gap-space-xs max-w-2xl mx-auto">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-bold">Proses Sederhana</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          Cara LEARNOVA Membantu
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Tiga langkah mudah menuju pengalaman belajar yang ramah, mandiri, dan membangkitkan rasa percaya diri.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="w-14 h-14 rounded-full bg-secondary-fixed text-on-secondary-fixed font-headline-md text-headline-md flex items-center justify-center font-bold">
              1
            </span>
<span class="material-symbols-outlined text-secondary text-3xl">touch_app</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Pilih Cara Belajar</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Temukan modalitas belajar yang paling nyaman untuk anak: lewat visualisasi gambar, suara naratif yang lembut, atau sentuhan interaktif tanpa beban.
            </p>
</div>
<div class="mt-auto p-space-sm bg-surface-container rounded-DEFAULT flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-base">palette</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Mode warna dan pembaca dapat diubah sesukamu</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="w-14 h-14 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-headline-md text-headline-md flex items-center justify-center font-bold">
              2
            </span>
<span class="material-symbols-outlined text-tertiary text-3xl">auto_stories</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Jelajahi Aktivitas</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Ikuti alur cerita bergambar, manipulasi blok hitung ceria, serta panduan menyusun kata bertahap yang bebas dari batas waktu yang mencemaskan.
            </p>
</div>
<div class="mt-auto p-space-sm bg-surface-container rounded-DEFAULT flex items-center gap-space-xs">
<span class="material-symbols-outlined text-tertiary text-base">volume_up</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Dengar kata demi kata dengan satu ketukan</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="w-14 h-14 rounded-full bg-primary-fixed text-on-primary-fixed font-headline-md text-headline-md flex items-center justify-center font-bold">
              3
            </span>
<span class="material-symbols-outlined text-primary text-3xl">military_tech</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Rayakan Progresmu</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Setiap usaha anak dihargai dengan bintang ceria dan lencana apresiasi. Tanpa perbandingan ranking, tanpa angka merah, penuh afirmasi positif.
            </p>
</div>
<div class="mt-auto p-space-sm bg-surface-container rounded-DEFAULT flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-base">sentiment_satisfied</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Membangun rasa mampu dan percaya diri</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface" id="aktivitas-favorit">
<div class="max-w-7xl mx-auto flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-bold">Materi Terpilih Pekan Ini</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
            Aktivitas Pilihan Favorit Siswa
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Aktivitas interaktif yang paling digemari anak untuk mengawali perjalanan belajar hari ini.
          </p>
</div>
<div class="flex items-center gap-2">
<span aria-live="polite" class="learnova-carousel-status" id="learnova-activity-carousel-status"></span>
<button aria-controls="learnova-activity-carousel" aria-label="Aktivitas Sebelumnya" data-carousel-prev="learnova-activity-carousel" class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface hover:bg-surface-container-high transition-colors" type="button">
<span class="material-symbols-outlined text-xl">chevron_left</span>
</button>
<button aria-controls="learnova-activity-carousel" aria-label="Aktivitas Selanjutnya" data-carousel-next="learnova-activity-carousel" class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface hover:bg-surface-container-high transition-colors" type="button">
<span class="material-symbols-outlined text-xl">chevron_right</span>
</button>
</div>
</div>
<div aria-label="Aktivitas pilihan favorit siswa" aria-roledescription="carousel" class="learnova-carousel-track" data-learnova-carousel id="learnova-activity-carousel" role="region" tabindex="0">
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md flex flex-col transition-all hover:shadow-xl group">
<div class="relative w-full h-48 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A friendly illustrated cat named Kiki carrying an explorer backpack through a whimsical forest of giant open alphabet books and glowing stars. Warm daylight, child-friendly storybook illustration in gentle lilac and sunshine yellow tones." src="assets/images/generated/Q.png"/>
<div class="absolute top-3 left-3 flex items-center gap-1.5 px-space-sm py-1 bg-surface-container-lowest/90 backdrop-blur-sm rounded-full text-on-surface font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-primary text-sm">menu_book</span>
<span>Reading Buddy</span>
</div>
<div class="absolute top-3 right-3 px-space-sm py-1 bg-secondary-fixed text-on-secondary-fixed rounded-full font-label-sm text-label-sm font-bold">
              7–9 Tahun
            </div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Petualangan Membaca Bersama Kiki
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Membaca kisah kancil yang ramah dengan dukungan pembaca audio otomatis dan penekanan warna suku kata.
              </p>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-outline-variant/30">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-base">volume_up</span>
                  Audio Aktif
                </span>
<span>•</span>
<span>12 Menit Santai</span>
</div>
<a class="activity-start-btn" href="reading-buddy-pengenalan.php" aria-label="Mulai aktivitas Reading Buddy: Petualangan Membaca Bersama Kiki">
                Mulai
              </a>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md flex flex-col transition-all hover:shadow-xl group">
<div class="relative w-full h-48 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="An enchanted park filled with friendly number sculptures, counting trees with colorful apples, and modular interactive calculation stepping stones. Calm aesthetic, warm tones, joyful and welcoming educational game setting." src="assets/images/generated/R.png"/>
<div class="absolute top-3 left-3 flex items-center gap-1.5 px-space-sm py-1 bg-surface-container-lowest/90 backdrop-blur-sm rounded-full text-on-surface font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-tertiary text-sm">calculate</span>
<span>Number Explorer</span>
</div>
<div class="absolute top-3 right-3 px-space-sm py-1 bg-tertiary-fixed text-on-tertiary-fixed rounded-full font-label-sm text-label-sm font-bold">
              6–8 Tahun
            </div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-tertiary transition-colors">
                Petualangan Taman Angka 3 + 2
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Mengelompokkan buah ceri ke dalam keranjang interaktif untuk membayangkan konsep penjumlahan secara riil.
              </p>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-outline-variant/30">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-tertiary text-base">touch_app</span>
                  Visual Taktil
                </span>
<span>•</span>
<span>Tanpa Timer</span>
</div>
<a
  class="activity-start-btn"
  href="number-explorer-pengenalan.php"
  aria-label="Mulai aktivitas Number Explorer: Petualangan Taman Angka 3 + 2"
>
  Mulai
</a>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-md flex flex-col transition-all hover:shadow-xl group">
<div class="relative w-full h-48 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Delightful illustrated workbench with colorful letter puzzle pieces being slotted together to form words. Soft glow, clean warm cream canvas background, encouraging playful tone with cute friendly stationery characters." src="assets/images/generated/S.png"/>
<div class="absolute top-3 left-3 flex items-center gap-1.5 px-space-sm py-1 bg-surface-container-lowest/90 backdrop-blur-sm rounded-full text-on-surface font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-secondary text-sm">edit_note</span>
<span>Writing Studio</span>
</div>
<div class="absolute top-3 right-3 px-space-sm py-1 bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-bold">
              8–11 Tahun
            </div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Menyusun Kata Bersama Teman Ceria
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Menyambungkan suku kata menjadi kalimat utuh dengan drag-and-drop yang ringan tanpa melelahkan tangan.
              </p>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-outline-variant/30">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-base">mic</span>
                  Dukungan Suara
                </span>
<span>•</span>
<span>Langkah Santai</span>
</div>
<a
  class="activity-start-btn"
  href="writing-studio-ayo-menulis.php"
  aria-label="Mulai aktivitas Writing Studio: Menyusun Kata Bersama Teman Ceria"
>
  Mulai
</a>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface-container-low" id="pembelajaran-inklusif">
<div class="max-w-7xl mx-auto flex flex-col gap-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-bold">Mengapa Inklusivitas Itu Penting</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
              Desain Ramah Sensorik: Belajar Tanpa Tekanan dan Kelelahan
            </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
              Kami merancang antarmuka LEARNOVA dengan prinsip neurodiversitas. Menyingkirkan kebisingan visual agar energi kognitif anak tercurah sepenuhnya untuk rasa ingin tahu.
            </p>
</div>
<div class="flex flex-col gap-space-md pt-space-xs">
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-lowest rounded-lg shadow-sm">
<div class="w-12 h-12 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">visibility</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-on-surface">Visual yang Tenang</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
                  Skema warna lembut dan latar belakang hangat (Warm Cream) mengurangi stres visual dan scotopic sensitivity dibandingkan layar putih yang terlalu terang.
                </p>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-lowest rounded-lg shadow-sm">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">hearing</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-on-surface">Audio Pendukung (Multimodal)</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
                  Fitur Text-to-Speech berkualitas tinggi memungkinkan anak mendengarkan intonasi alami tanpa rasa tertinggal dalam menyerap cerita atau soal latihan.
                </p>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-lowest rounded-lg shadow-sm">
<div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">hourglass_disabled</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-on-surface">Tanpa Timer Stres</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
                  Tidak ada hitungan mundur warna merah yang memicu kepanikan. Setiap anak diberi kebebasan berpikir dengan kecepatan unik masing-masing.
                </p>
</div>
</div>
</div>
</div>
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-bold">Simulasi Tampilan Ramah Baca:</span>
<span class="px-space-sm py-0.5 bg-surface-container-high text-on-surface font-label-sm text-label-sm rounded-full">Pratinjau Nyata</span>
</div>
<div class="p-space-md rounded-lg bg-surface transition-all duration-300 flex flex-col gap-space-sm" id="demoTextContainer">
<div class="flex items-center justify-between pb-space-xs border-b border-outline-variant/20">
<span class="font-label-sm text-label-sm text-secondary font-bold">Kisah: Menara Bintang di Bukit Lilac</span>
<button class="flex items-center gap-1 text-primary font-label-sm text-label-sm font-bold focus:outline-none" id="demoPlayBtn" type="button">
<span class="material-symbols-outlined text-base">volume_up</span>
<span id="demoPlayText">Dengarkan</span>
</button>
</div>
<div class="flex flex-col gap-2 font-body-lg text-body-lg text-on-surface" id="demoStoryLines">
<div class="p-1.5 rounded-DEFAULT bg-secondary-fixed/50 transition-colors" id="demoLine1">
                  Rani senang melihat bintang yang bersinar di langit malam.
                </div>
<div class="p-1.5 rounded-DEFAULT hover:bg-surface-container transition-colors" id="demoLine2">
                  Ia menghitung tiga bintang emas yang tampak paling terang.
                </div>
<div class="p-1.5 rounded-DEFAULT hover:bg-surface-container transition-colors" id="demoLine3">
                  "Satu, dua, tiga," ucap Rani dengan hati riang dan tenang.
                </div>
</div>
<div class="pt-space-xs flex flex-wrap items-center justify-between gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="font-bold">Coba ubah tampilan:</span>
<div class="flex items-center gap-1">
<button class="px-space-sm py-1 bg-surface-container rounded-full hover:bg-surface-container-high text-on-surface font-bold" id="togglePacer" type="button">
                    Pemandu Baris
                  </button>
<button class="px-space-sm py-1 bg-surface-container rounded-full hover:bg-surface-container-high text-on-surface font-bold" id="toggleSpacing" type="button">
                    Spasi Ekstra
                  </button>
</div>
</div>
</div>
<div class="bg-surface-container-high p-space-md rounded-lg flex items-center gap-space-sm">
<span class="material-symbols-outlined text-3xl text-primary shrink-0">format_quote</span>
<p class="font-body-md text-body-md text-on-surface italic">
                "Anak saya dulu selalu menangis setiap kali diminta membaca buku sekolah. Sejak memakai modul suara dan font khusus di LEARNOVA, dia tersenyum dan mulai membaca sendiri tanpa disuruh."
              </p>
</div>
<div class="flex items-center justify-end gap-space-xs pr-space-xs">
<span class="font-label-sm text-label-sm text-on-surface font-bold">Ibu Dewi</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">• Orang tua siswa kelas 3 SD (Bandung)</span>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface">
<div class="max-w-7xl mx-auto">
<div class="w-full bg-inverse-surface text-inverse-on-surface rounded-xl p-space-lg lg:p-space-xl shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-primary/30 blur-3xl pointer-events-none"></div>
<div class="absolute left-1/4 -bottom-20 w-64 h-64 rounded-full bg-tertiary-fixed-dim/20 blur-2xl pointer-events-none"></div>
<div class="flex flex-col gap-space-md max-w-2xl relative z-10">
<div class="flex items-center gap-2">
<span class="px-space-sm py-0.5 bg-primary text-on-primary font-label-sm text-label-sm rounded-full font-bold">Gratis Mulai Sekarang</span>
<span class="font-label-sm text-label-sm text-surface-dim">Dapat digunakan di tablet, laptop, dan ponsel</span>
</div>
<h2 class="font-display-lg text-display-lg text-surface-bright tracking-tight leading-tight">
            Belajar Tidak Harus Sama untuk Semua.
          </h2>
<p class="font-body-xl text-body-xl text-surface-dim">
            Beri ruang bagi anak untuk berkembang dengan ritme dan cara terbaik mereka bersama LEARNOVA.
          </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs px-space-lg py-4 bg-tertiary-fixed text-on-tertiary-fixed font-label-lg text-label-lg rounded-full font-bold shadow-lg hover:bg-tertiary-fixed-dim transition-all active:scale-95" href="#fitur-belajar">
<span>Mulai Perjalanan Belajarku</span>
<span class="material-symbols-outlined text-xl">arrow_back_ios_new</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-lg py-4 bg-surface-container-lowest/15 text-surface-bright hover:bg-surface-container-lowest/25 font-label-lg text-label-lg rounded-full transition-all" href="panduan-orang-tua-guru.php">
<span class="material-symbols-outlined text-xl">menu_book</span>
<span>Baca Panduan Orang Tua &amp; Guru</span>
</a>
</div>
</div>
<div class="w-full md:w-80 shrink-0 bg-surface-container-lowest/10 backdrop-blur-md rounded-xl p-space-md flex flex-col gap-space-sm relative z-10">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-tertiary-fixed text-2xl">verified_user</span>
<span class="font-label-md text-label-md text-surface-bright font-bold">Keamanan &amp; Kenyamanan</span>
</div>
<div class="flex flex-col gap-2 font-label-sm text-label-sm text-surface-dim">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-tertiary-fixed text-base">check</span>
<span>100% Bebas iklan komersial</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-tertiary-fixed text-base">check</span>
<span>Audio ramah &amp; intonasi pelan</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-tertiary-fixed text-base">check</span>
<span>Laporan perkembangan tanpa angka merah</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-tertiary-fixed text-base">check</span>
<span>Kompatibel pembaca layar &amp; keyboard</span>
</div>
</div>
</div>
</div>
</div>
</section>
</div>
<script>
  (function initLearnovaPage() {
    const heroBtn = document.getElementById('heroAudioToggle');
    const heroIcon = document.getElementById('heroAudioIcon');
    const heroStatus = document.getElementById('heroAudioStatus');
    let heroUtterance = null;
    const guideText = 'Halo sahabat Learnova! Selamat datang di ruang belajar yang tenang. Kamu boleh belajar dengan cara yang paling nyaman. Dengarkan, lihat, dan coba perlahan. Tidak perlu terburu-buru. Kita mulai petualangan belajar bersama, ya!';

    function stopHeroAudio(resetLabel = true) {
      if ('speechSynthesis' in window) window.speechSynthesis.cancel();
      heroUtterance = null;
      if (heroBtn) heroBtn.setAttribute('aria-pressed', 'false');
      if (heroIcon) heroIcon.textContent = 'play_arrow';
      if (heroStatus && resetLabel) heroStatus.textContent = 'Panduan suara otomatis • Bahasa Indonesia';
    }

    if (heroBtn && heroIcon && heroStatus) {
      heroStatus.textContent = 'Panduan suara otomatis • Bahasa Indonesia';
      heroBtn.setAttribute('aria-pressed', 'false');
      heroBtn.addEventListener('click', function() {
        if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
          heroStatus.textContent = 'Suara otomatis tidak didukung browser ini. Coba Chrome atau Edge terbaru.';
          return;
        }
        if (window.speechSynthesis.speaking || window.speechSynthesis.pending) {
          stopHeroAudio();
          return;
        }
        window.speechSynthesis.cancel();
        heroUtterance = new SpeechSynthesisUtterance(guideText);
        heroUtterance.lang = 'id-ID';
        heroUtterance.rate = localStorage.getItem('learnovaSpeechSlow') === '1' ? 0.76 : 0.88;
        heroUtterance.pitch = 1.05;
        const voices = window.speechSynthesis.getVoices();
        const indonesianVoice = voices.find(v => /^id(-|_)/i.test(v.lang));
        if (indonesianVoice) heroUtterance.voice = indonesianVoice;
        heroUtterance.onstart = function() {
          heroBtn.setAttribute('aria-pressed', 'true');
          heroIcon.textContent = 'pause';
          heroStatus.textContent = 'Sedang memutar panduan suara…';
        };
        heroUtterance.onend = function() {
          heroBtn.setAttribute('aria-pressed', 'false');
          heroIcon.textContent = 'play_arrow';
          heroStatus.textContent = 'Panduan suara selesai. Tekan untuk mendengarkan lagi.';
          heroUtterance = null;
        };
        heroUtterance.onerror = function(event) {
          heroBtn.setAttribute('aria-pressed', 'false');
          heroIcon.textContent = 'play_arrow';
          heroStatus.textContent = event.error === 'canceled' ? 'Panduan suara dihentikan.' : 'Suara tidak dapat diputar. Coba lagi atau periksa suara browser.';
          heroUtterance = null;
        };
        window.speechSynthesis.resume();
        window.speechSynthesis.speak(heroUtterance);
      });
    }

    const togglePacerBtn = document.getElementById('togglePacer');
    const toggleSpacingBtn = document.getElementById('toggleSpacing');
    const demoLines = document.getElementById('demoStoryLines');
    const line1 = document.getElementById('demoLine1');
    const line2 = document.getElementById('demoLine2');
    const line3 = document.getElementById('demoLine3');
    const demoPlayBtn = document.getElementById('demoPlayBtn');
    const demoPlayText = document.getElementById('demoPlayText');

    let pacerActive = true;
    let extraSpacing = false;
    let readingAudio = false;

    if (togglePacerBtn) {
      togglePacerBtn.addEventListener('click', function() {
        pacerActive = !pacerActive;
        if (!pacerActive) {
          line1.classList.remove('bg-secondary-fixed/50');
          togglePacerBtn.classList.remove('bg-primary', 'text-on-primary');
          togglePacerBtn.classList.add('bg-surface-container', 'text-on-surface');
        } else {
          line1.classList.add('bg-secondary-fixed/50');
          togglePacerBtn.classList.add('bg-primary', 'text-on-primary');
          togglePacerBtn.classList.remove('bg-surface-container', 'text-on-surface');
        }
      });
    }

    if (toggleSpacingBtn) {
      toggleSpacingBtn.addEventListener('click', function() {
        extraSpacing = !extraSpacing;
        if (extraSpacing) {
          demoLines.classList.remove('gap-2');
          demoLines.classList.add('gap-6');
          toggleSpacingBtn.classList.add('bg-primary', 'text-on-primary');
          toggleSpacingBtn.classList.remove('bg-surface-container', 'text-on-surface');
        } else {
          demoLines.classList.remove('gap-6');
          demoLines.classList.add('gap-2');
          toggleSpacingBtn.classList.remove('bg-primary', 'text-on-primary');
          toggleSpacingBtn.classList.add('bg-surface-container', 'text-on-surface');
        }
      });
    }

    if (demoPlayBtn) {
      demoPlayBtn.addEventListener('click', function() {
        readingAudio = !readingAudio;
        if (readingAudio) {
          demoPlayText.textContent = 'Membaca baris 1...';
          line1.classList.add('bg-tertiary-fixed');
          line1.classList.remove('bg-secondary-fixed/50');
          setTimeout(() => {
            line1.classList.remove('bg-tertiary-fixed');
            line2.classList.add('bg-tertiary-fixed');
            demoPlayText.textContent = 'Membaca baris 2...';
          }, 2000);
          setTimeout(() => {
            line2.classList.remove('bg-tertiary-fixed');
            line3.classList.add('bg-tertiary-fixed');
            demoPlayText.textContent = 'Membaca baris 3...';
          }, 4000);
          setTimeout(() => {
            line3.classList.remove('bg-tertiary-fixed');
            if (pacerActive) line1.classList.add('bg-secondary-fixed/50');
            demoPlayText.textContent = 'Dengarkan';
            readingAudio = false;
          }, 6000);
        } else {
          demoPlayText.textContent = 'Dengarkan';
          line1.classList.remove('bg-tertiary-fixed');
          line2.classList.remove('bg-tertiary-fixed');
          line3.classList.remove('bg-tertiary-fixed');
          if (pacerActive) line1.classList.add('bg-secondary-fixed/50');
        }
      });
    }
  })();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>