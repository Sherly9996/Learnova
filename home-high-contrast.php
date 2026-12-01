<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html class="dark" lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits (Kontras Tinggi)</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=JetBrains+Mono:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;background-color:#141026;color:#ffffff;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      "colors": {
        "inverse-primary": "#755b00",
        "on-tertiary-fixed-variant": "#004d62",
        "on-secondary": "#141026",
        "on-tertiary-container": "#00647f",
        "on-secondary-container": "#ffffff",
        "primary-fixed-dim": "#ffd043",
        "surface": "#141026",
        "on-surface-variant": "#f0eaff",
        "secondary-container": "#321d63",
        "surface-container-highest": "#363052",
        "primary": "#ffd043",
        "surface-container-lowest": "#0b0817",
        "error": "#ffb4ab",
        "on-error-container": "#ffdad6",
        "surface-tint": "#ffd043",
        "inverse-on-surface": "#141026",
        "surface-container-low": "#18142d",
        "on-primary-fixed": "#241a00",
        "tertiary-fixed": "#baeaff",
        "tertiary-container": "#004d62",
        "on-primary-container": "#141026",
        "on-primary": "#141026",
        "secondary-fixed": "#cebdff",
        "on-tertiary-fixed": "#001f29",
        "surface-dim": "#141026",
        "secondary-fixed-dim": "#cebdff",
        "surface-container-high": "#282341",
        "on-secondary-fixed-variant": "#5028ae",
        "error-container": "#93000a",
        "surface-bright": "#3d375c",
        "on-secondary-fixed": "#141026",
        "surface-variant": "#2f2949",
        "surface-container": "#201b38",
        "background": "#141026",
        "secondary": "#cebdff",
        "primary-fixed": "#ffe08f",
        "tertiary": "#baeaff",
        "inverse-surface": "#ffffff",
        "on-background": "#ffffff",
        "on-primary-fixed-variant": "#584400",
        "on-error": "#690005",
        "on-tertiary": "#003545",
        "primary-container": "#ffd043",
        "on-surface": "#ffffff",
        "tertiary-fixed-dim": "#5fd4fe",
        "outline": "#ffd043",
        "outline-variant": "#635882"
      },
      "borderRadius": {
        "DEFAULT": "0.5rem",
        "lg": "0.75rem",
        "xl": "1rem",
        "full": "9999px"
      },
      "spacing": {
        "gutter-mobile": "1rem",
        "gutter": "1.5rem",
        "space-lg": "2rem",
        "space-md": "1.25rem",
        "margin": "2.5rem",
        "margin-mobile": "1.25rem",
        "space-sm": "0.75rem",
        "space-xl": "3rem",
        "space-xs": "0.375rem"
      },
      "fontFamily": {
        "body-sm": ["Atkinson Hyperlegible Next", "sans-serif"],
        "headline-sm": ["Atkinson Hyperlegible Next", "sans-serif"],
        "display-lg": ["Atkinson Hyperlegible Next", "sans-serif"],
        "display-lg-mobile": ["Atkinson Hyperlegible Next", "sans-serif"],
        "headline-md": ["Atkinson Hyperlegible Next", "sans-serif"],
        "body-lg": ["Atkinson Hyperlegible Next", "sans-serif"],
        "label-md": ["JetBrains Mono", "monospace"],
        "headline-lg": ["Atkinson Hyperlegible Next", "sans-serif"],
        "label-lg": ["JetBrains Mono", "monospace"],
        "body-md": ["Atkinson Hyperlegible Next", "sans-serif"],
        "headline-xl-mobile": ["Atkinson Hyperlegible Next", "sans-serif"],
        "headline-xl": ["Atkinson Hyperlegible Next", "sans-serif"],
        "label-sm": ["JetBrains Mono", "monospace"]
      },
      "fontSize": {
        "body-sm": ["14px", { "lineHeight": "22px", "letterSpacing": "0.02em", "fontWeight": "400" }],
        "headline-sm": ["20px", { "lineHeight": "28px", "letterSpacing": "0.01em", "fontWeight": "700" }],
        "display-lg": ["44px", { "lineHeight": "54px", "letterSpacing": "-0.01em", "fontWeight": "800" }],
        "display-lg-mobile": ["32px", { "lineHeight": "40px", "letterSpacing": "0em", "fontWeight": "800" }],
        "headline-md": ["24px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "700" }],
        "body-lg": ["18px", { "lineHeight": "30px", "letterSpacing": "0.015em", "fontWeight": "400" }],
        "label-md": ["13px", { "lineHeight": "18px", "letterSpacing": "0.05em", "fontWeight": "600" }],
        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "0em", "fontWeight": "700" }],
        "label-lg": ["15px", { "lineHeight": "20px", "letterSpacing": "0.04em", "fontWeight": "700" }],
        "body-md": ["16px", { "lineHeight": "26px", "letterSpacing": "0.015em", "fontWeight": "400" }],
        "headline-xl": ["38px", { "lineHeight": "46px", "letterSpacing": "0em", "fontWeight": "700" }],
        "label-sm": ["11px", { "lineHeight": "16px", "letterSpacing": "0.06em", "fontWeight": "600" }]
      }
    }
  }
}</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/home-high-contrast.css">
</head><body data-page="home-high-contrast" class="bg-surface font-body-md text-body-md text-on-surface antialiased selection:bg-primary selection:text-surface" data-learnova-page="home-high-contrast"><header class="fixed top-0 left-0 w-full z-50 bg-[#0b0817]/95 backdrop-blur-xl border-b-2 border-primary/40 shadow-[0_4px_24px_rgba(0,0,0,0.6)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-4 focus:ring-primary rounded-lg p-1 bg-surface-container-low border border-primary/50" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="h-8 w-auto object-contain brightness-125 contrast-125" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-1.5 rounded-full border-2 border-outline-variant" data-active-classes="bg-primary text-surface font-bold rounded-full shadow"><a aria-current="page" class="px-space-md py-space-xs transition-colors bg-primary text-surface font-bold rounded-full shadow border-2 border-primary learnova-nav-active" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface hover:text-primary hover:bg-surface-container-high transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface hover:text-primary hover:bg-surface-container-high transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface hover:text-primary hover:bg-surface-container-high transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface hover:text-primary hover:bg-surface-container-high transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-2 bg-secondary text-surface font-label-md text-label-md rounded-full border-2 border-white hover:bg-white transition-all cursor-pointer font-bold focus:ring-4 focus:ring-primary focus:outline-none" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1.5 bg-[#ffd043] text-[#141026] font-label-md text-label-md px-3 py-1.5 rounded-full border-2 border-white font-extrabold shadow" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span>128</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-4 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-9 h-9 rounded-full object-cover ring-2 ring-primary border-2 border-surface" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-2 text-white bg-surface-container-high border-2 border-primary rounded-lg focus:outline-none focus:ring-4 focus:ring-primary" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container-lowest border-t-2 border-b-2 border-primary/50 px-gutter-mobile lg:px-margin py-2 flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-lg">accessibility_new</span><span class="font-label-sm text-label-sm text-primary font-bold uppercase tracking-wider hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-2"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border-2 border-outline-variant hover:border-primary hover:text-primary transition-colors font-bold" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border-2 border-outline-variant hover:border-primary hover:text-primary transition-colors font-bold" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1.5 px-3 py-1 bg-primary text-surface font-label-sm text-label-sm rounded-full border-2 border-white transition-colors font-extrabold shadow" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span>Kontras Tinggi Aktif</span><span class="inline-block w-2 h-2 rounded-full bg-surface animate-ping"></span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border-2 border-outline-variant hover:border-primary hover:text-primary transition-colors font-bold" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none text-primary">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 flex items-center gap-2"><span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#321d63] border-2 border-secondary text-secondary font-label-sm text-label-sm font-bold"><span class="w-2 h-2 rounded-full bg-secondary"></span>Kontras Tinggi Siap</span><span class="font-label-sm text-label-sm text-primary font-bold hidden lg:inline">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen text-on-surface"><div class="flex flex-col w-full">
<section class="relative w-full px-gutter-mobile lg:px-margin pt-space-xl pb-space-xl overflow-hidden bg-gradient-to-b from-surface via-surface-container-low to-surface border-b-2 border-outline-variant/50">
<div class="absolute -top-24 -left-20 w-96 h-96 rounded-full bg-secondary/15 blur-3xl pointer-events-none"></div>
<div class="absolute top-1/3 -right-24 w-80 h-80 rounded-full bg-primary/10 blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto flex flex-col gap-space-xl relative z-10">
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-surface-container-high text-secondary font-label-md text-label-md rounded-full border-2 border-secondary font-bold shadow">
<span class="material-symbols-outlined text-primary text-base">diversity_3</span>
          Inklusif: Disleksia, Diskalkulia, Disgrafia
        </span>
<span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-surface-container-lowest text-white font-label-md text-label-md rounded-full border-2 border-primary font-bold shadow">
<span class="material-symbols-outlined text-primary text-base">verified</span>
          Kontras Tinggi Aktif
        </span>
<span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-surface-container-high text-primary font-label-md text-label-md rounded-full border-2 border-primary font-bold shadow">
<span class="material-symbols-outlined text-base">timer_off</span>
          Bebas Tekanan Waktu
        </span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-extrabold flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></span>
              Ruang Belajar Ramah Saraf &amp; Sensorik
            </span>
<h1 class="font-display-lg text-display-lg text-white tracking-tight leading-tight font-extrabold">
              Setiap Anak Punya Cara Belajar yang <span class="text-primary underline decoration-primary decoration-4 underline-offset-8">Berbeda</span>.
            </h1>
</div>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-2xl font-normal leading-relaxed">
            Temukan cara belajar yang lebih menyenangkan melalui visualisasi, audio, dan aktivitas interaktif yang dirancang khusus untuk kenyamanan setiap anak.
          </p>
<div class="w-full max-w-xl p-space-sm bg-surface-container-lowest rounded-xl border-2 border-primary shadow-[0_4px_20px_rgba(0,0,0,0.8)] flex items-center justify-between gap-space-sm transition-all hover:border-white">
<div class="flex items-center gap-space-xs">
<button aria-label="Putar contoh suara ramah pemandu" class="w-12 h-12 shrink-0 rounded-full bg-primary text-surface flex items-center justify-center transition-transform active:scale-95 shadow border-2 border-white focus:outline-none focus:ring-4 focus:ring-secondary" id="heroAudioToggle" type="button">
<span class="material-symbols-outlined text-2xl font-bold" id="heroAudioIcon">play_arrow</span>
</button>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-white font-extrabold">Dengarkan panduan suara ramah</span>
<span class="font-label-sm text-label-sm text-primary" id="heroAudioStatus">Suara Kiki • Pelan &amp; Jelas (10s)</span>
</div>
</div>
<div class="hidden sm:flex items-center gap-1.5 pr-space-md">
<span class="w-1.5 h-3 bg-secondary rounded-full animate-pulse"></span>
<span class="w-1.5 h-7 bg-primary rounded-full animate-pulse"></span>
<span class="w-1.5 h-4 bg-white rounded-full animate-pulse"></span>
<span class="w-1.5 h-8 bg-primary rounded-full animate-pulse"></span>
<span class="w-1.5 h-3 bg-secondary rounded-full animate-pulse"></span>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs px-space-lg py-3.5 bg-primary text-surface font-label-lg text-label-lg rounded-full font-extrabold border-2 border-white shadow-[0_0_15px_rgba(255,208,67,0.4)] hover:bg-white hover:text-surface transition-all active:translate-y-0.5 focus:ring-4 focus:ring-white" href="#fitur-belajar">
<span>Mulai Belajar</span>
<span class="material-symbols-outlined text-xl font-bold">arrow_forward</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-lg py-3.5 bg-surface-container-high text-white font-label-lg text-label-lg rounded-full font-bold border-2 border-secondary shadow hover:bg-secondary hover:text-surface transition-all focus:ring-4 focus:ring-primary" href="#pembelajaran-inklusif">
<span class="material-symbols-outlined text-xl text-primary">explore</span>
<span>Jelajahi Fitur</span>
</a>
</div>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs text-on-surface-variant font-label-md text-label-md">
<div class="flex items-center gap-1.5 text-white font-semibold">
<span class="material-symbols-outlined text-primary text-xl font-bold">check_circle</span>
<span>Tanpa Iklan Bising</span>
</div>
<div class="flex items-center gap-1.5 text-white font-semibold">
<span class="material-symbols-outlined text-primary text-xl font-bold">check_circle</span>
<span>Font Ramah Disleksia</span>
</div>
<div class="flex items-center gap-1.5 text-white font-semibold">
<span class="material-symbols-outlined text-primary text-xl font-bold">check_circle</span>
<span>Dukungan Multisensori</span>
</div>
</div>
</div>
<div class="lg:col-span-5 relative flex justify-center">
<div class="w-full max-w-lg bg-surface-container-lowest rounded-xl p-space-md shadow-2xl border-2 border-secondary flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between pb-space-xs border-b border-outline-variant/40">
<div class="flex items-center gap-space-xs">
<span class="w-3.5 h-3.5 rounded-full bg-error border border-white"></span>
<span class="w-3.5 h-3.5 rounded-full bg-primary border border-white"></span>
<span class="w-3.5 h-3.5 rounded-full bg-secondary border border-white"></span>
<span class="font-label-sm text-label-sm text-white ml-2 font-bold uppercase tracking-wider">Studio Belajar Tenang</span>
</div>
<span class="px-3 py-1 bg-primary text-surface font-label-sm text-label-sm rounded-full font-extrabold border border-white"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span> 3 Aktivitas Siap</span>
</div>
<div class="relative w-full h-72 rounded-lg overflow-hidden bg-surface-container border-2 border-outline-variant">
<img class="w-full h-full object-cover filter contrast-105" data-alt="Three joyful children with diverse learning abilities gathered around an inviting warm cream learning table. One child explores a colorful illustrated open storybook with soft audio visualizer waves, another child builds tactile geometric counting number blocks in lilac, pastel yellow and sky blue, and the third child practices writing graceful letter strokes on an interactive screen. Warm golden sunlight, soft editorial illustration style, calming pastel palette, comforting studio atmosphere." src="assets/images/generated/M.png"/>
<div class="absolute bottom-3 left-3 bg-[#0b0817]/95 px-3 py-1.5 rounded-full shadow-lg border-2 border-primary flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-base">auto_stories</span>
<span class="font-label-sm text-label-sm text-white font-extrabold">Reading Buddy: Suara Lembut</span>
</div>
<div class="absolute top-3 right-3 bg-secondary text-surface px-3 py-1.5 rounded-full shadow-lg border-2 border-white flex items-center gap-1.5 font-label-sm text-label-sm font-extrabold">
<span class="material-symbols-outlined text-base">calculate</span>
<span>Taman Angka Aktif</span>
</div>
</div>
<div class="bg-surface-container-high p-space-sm rounded-lg border-2 border-primary/50 flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs">
<div class="w-10 h-10 rounded-full bg-primary text-surface border-2 border-white flex items-center justify-center font-extrabold text-base">K</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-primary font-bold">Kiki sang Pemandu</span>
<span class="font-label-sm text-label-sm text-white">"Kamu hebat, ambil waktu sebanyak yang kamu mau!"</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-2xl">favorite</span>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface border-b-2 border-outline-variant/40" id="fitur-belajar">
<div class="max-w-7xl mx-auto flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-extrabold flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></span>
            Pilar Pembelajaran
          </span>
<h2 class="font-headline-lg text-headline-lg text-white tracking-tight font-extrabold">
            Kenali Cara Belajarmu
          </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
            Setiap metode dirancang berbasis pendekatan multisensori yang menghormati ritme alami dan rasa ingin tahu anak.
          </p>
</div>
<div class="flex items-center gap-space-xs text-white font-label-md text-label-md bg-surface-container-high px-4 py-2 rounded-full border-2 border-secondary font-bold">
<span class="material-symbols-outlined text-primary">psychology_alt</span>
<span>Disesuaikan bersama pakar ortopedagogik</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg border-2 border-secondary shadow-xl hover:border-white transition-all flex flex-col justify-between gap-space-md group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="px-space-md py-1 bg-surface-container-high text-secondary font-label-sm text-label-sm rounded-full font-bold border border-secondary">
                Membaca &amp; Fonik
              </span>
<div class="w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-surface border-2 border-white">
<span class="material-symbols-outlined text-2xl font-bold">record_voice_over</span>
</div>
</div>
<div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container relative border-2 border-outline-variant">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="An open, welcoming children storybook graphic showing highlighted sentence pacing line, high-legibility dyslexia-friendly letters with weighted bottoms, and cheerful audio soundwaves drifting upwards. Pastel violet and soft cream tones with comforting warm lighting." src="assets/images/generated/N.png"/>
<div class="absolute bottom-2 left-2 px-space-xs py-1 bg-[#0b0817]/95 border border-primary rounded-full text-white font-label-sm text-label-sm flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-primary text-sm">volume_up</span>
<span>Baca Nyaring Baris-demi-Baris</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-md text-headline-md text-primary font-bold">Disleksia</h3>
<p class="font-body-md text-body-md text-secondary font-bold">Reading Buddy: Belajar membaca dengan bantuan audio dan visual.</p>
<p class="font-body-md text-body-md text-on-surface-variant">
                Menghilangkan kecemasan membaca kata-kata panjang. Huruf dirancang memiliki bobot bawah yang seimbang agar tidak berputar atau terbalik dalam persepsi visual anak.
              </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Font Ramah Disleksia</span>
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Panduan Garis Fokus</span>
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Kontras Lembut</span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full flex items-center justify-between px-space-md py-3.5 bg-secondary text-surface font-label-md text-label-md rounded-full font-extrabold hover:bg-white transition-colors shadow border-2 border-white focus:ring-4 focus:ring-primary" href="reading-buddy-pengenalan.php">
<span>Coba Reading Buddy</span>
<span class="material-symbols-outlined text-lg font-bold">arrow_forward</span>
</a>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg border-2 border-primary shadow-xl hover:border-white transition-all flex flex-col justify-between gap-space-md group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="px-space-md py-1 bg-surface-container-high text-primary font-label-sm text-label-sm rounded-full font-bold border border-primary">
                Logika &amp; Angka
              </span>
<div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-surface border-2 border-white">
<span class="material-symbols-outlined text-2xl font-bold">extension</span>
</div>
</div>
<div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container relative border-2 border-outline-variant">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Playful tactile counting blocks arranged on a wooden table, representing numbers visually in stacks of pastel golden yellow, soft lavender, and mint green. A friendly animated number line path in the background. Clean, relaxing composition with no intimidating math symbols." src="assets/images/generated/O.png"/>
<div class="absolute bottom-2 left-2 px-space-xs py-1 bg-[#0b0817]/95 border border-primary rounded-full text-white font-label-sm text-label-sm flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-primary text-sm">widgets</span>
<span>Blok Hitung Visual</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-md text-headline-md text-primary font-bold">Diskalkulia</h3>
<p class="font-body-md text-body-md text-[#ffe08f] font-bold">Number Explorer: Memahami angka melalui permainan dan visualisasi.</p>
<p class="font-body-md text-body-md text-on-surface-variant">
                Membantu anak memahami "kuantitas" dan "hubungan spasial" secara konkret, bukan sekadar menghafal rumus abstrak di atas kertas putih yang membingungkan.
              </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Konsep Blok Warna</span>
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Bebas Timer Waktu</span>
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Garis Bilangan Taktil</span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full flex items-center justify-between px-space-md py-3.5 bg-primary text-surface font-label-md text-label-md rounded-full font-extrabold hover:bg-white transition-colors shadow border-2 border-white focus:ring-4 focus:ring-secondary" href="number-explorer-pengenalan.php">
<span>Coba Number Explorer</span>
<span class="material-symbols-outlined text-lg font-bold">arrow_forward</span>
</a>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg border-2 border-secondary shadow-xl hover:border-white transition-all flex flex-col justify-between gap-space-md group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="px-space-md py-1 bg-surface-container-high text-secondary font-label-sm text-label-sm rounded-full font-bold border border-secondary">
                Motorik &amp; Menulis
              </span>
<div class="w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-surface border-2 border-white">
<span class="material-symbols-outlined text-2xl font-bold">draw</span>
</div>
</div>
<div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container relative border-2 border-outline-variant">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Digital tablet screen displaying a warm dotted letter tracing guide for children. A friendly stylus pen rest next to a microphone icon for speech-to-text dictation. Generous line spacing, soft purple guides, supportive and reassuring educational setting." src="assets/images/generated/P.png"/>
<div class="absolute bottom-2 left-2 px-space-xs py-1 bg-[#0b0817]/95 border border-primary rounded-full text-white font-label-sm text-label-sm flex items-center gap-1 font-bold">
<span class="material-symbols-outlined text-primary text-sm">mic</span>
<span>Dikte Suara &amp; Tracing Santai</span>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-md text-headline-md text-primary font-bold">Disgrafia</h3>
<p class="font-body-md text-body-md text-secondary font-bold">Writing Studio: Melatih kemampuan menulis dengan cara bertahap.</p>
<p class="font-body-md text-body-md text-on-surface-variant">
                Mengurangi kelelahan fisik motorik halus tangan dengan menggabungkan penyusunan blok kata, tracing huruf tanpa tekanan, serta dukungan dikte suara ke teks.
              </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Garis Pandu Lebar</span>
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Blok Susun Kalimat</span>
<span class="px-space-sm py-1 bg-surface-container-high text-white font-label-sm text-label-sm rounded-full border border-outline-variant font-bold">Speech-to-Text</span>
</div>
</div>
<div class="pt-space-sm">
<a class="w-full flex items-center justify-between px-space-md py-3.5 bg-secondary text-surface font-label-md text-label-md rounded-full font-extrabold hover:bg-white transition-colors shadow border-2 border-white focus:ring-4 focus:ring-primary" href="writing-studio-ayo-menulis.php">
<span>Coba Writing Studio</span>
<span class="material-symbols-outlined text-lg font-bold">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface-container-low border-b-2 border-outline-variant/40">
<div class="max-w-7xl mx-auto flex flex-col gap-space-lg">
<div class="flex flex-col items-center text-center gap-space-xs max-w-2xl mx-auto">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-extrabold flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></span>
          Proses Sederhana
        </span>
<h2 class="font-headline-lg text-headline-lg text-white tracking-tight font-extrabold">
          Cara LEARNOVA Membantu
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Tiga langkah mudah menuju pengalaman belajar yang ramah, mandiri, dan membangkitkan rasa percaya diri.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg border-2 border-secondary shadow-md flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="w-14 h-14 rounded-full bg-secondary text-surface font-headline-md text-headline-md flex items-center justify-center font-extrabold border-2 border-white">
              1
            </span>
<span class="material-symbols-outlined text-secondary text-3xl font-bold">touch_app</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-white font-bold">Pilih Cara Belajar</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Temukan modalitas belajar yang paling nyaman untuk anak: lewat visualisasi gambar, suara naratif yang lembut, atau sentuhan interaktif tanpa beban.
            </p>
</div>
<div class="mt-auto p-space-sm bg-surface-container-high rounded-lg border border-outline-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-base">palette</span>
<span class="font-label-sm text-label-sm text-white font-medium">Mode warna dan pembaca dapat diubah sesukamu</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg border-2 border-primary shadow-md flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="w-14 h-14 rounded-full bg-primary text-surface font-headline-md text-headline-md flex items-center justify-center font-extrabold border-2 border-white">
              2
            </span>
<span class="material-symbols-outlined text-primary text-3xl font-bold">auto_stories</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-white font-bold">Jelajahi Aktivitas</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Ikuti alur cerita bergambar, manipulasi blok hitung ceria, serta panduan menyusun kata bertahap yang bebas dari batas waktu yang mencemaskan.
            </p>
</div>
<div class="mt-auto p-space-sm bg-surface-container-high rounded-lg border border-outline-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-base">volume_up</span>
<span class="font-label-sm text-label-sm text-white font-medium">Dengar kata demi kata dengan satu ketukan</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg border-2 border-secondary shadow-md flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="w-14 h-14 rounded-full bg-secondary text-surface font-headline-md text-headline-md flex items-center justify-center font-extrabold border-2 border-white">
              3
            </span>
<span class="material-symbols-outlined text-secondary text-3xl font-bold">military_tech</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-white font-bold">Rayakan Progresmu</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Setiap usaha anak dihargai dengan bintang ceria dan lencana apresiasi. Tanpa perbandingan ranking, tanpa angka merah, penuh afirmasi positif.
            </p>
</div>
<div class="mt-auto p-space-sm bg-surface-container-high rounded-lg border border-outline-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-base">sentiment_satisfied</span>
<span class="font-label-sm text-label-sm text-white font-medium">Membangun rasa mampu dan percaya diri</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface border-b-2 border-outline-variant/40">
<div class="max-w-7xl mx-auto flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-extrabold flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></span>
            Materi Terpilih Pekan Ini
          </span>
<h2 class="font-headline-lg text-headline-lg text-white tracking-tight font-extrabold">
            Aktivitas Pilihan Favorit Siswa
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Aktivitas interaktif yang paling digemari anak untuk mengawali perjalanan belajar hari ini.
          </p>
</div>
<div class="flex items-center gap-2">
<span aria-live="polite" class="learnova-carousel-status" id="learnova-activity-carousel-status"></span>
<button aria-controls="learnova-activity-carousel" aria-label="Aktivitas Sebelumnya" data-carousel-prev="learnova-activity-carousel" class="w-10 h-10 rounded-full bg-surface-container-high border-2 border-outline-variant flex items-center justify-center text-white hover:border-primary hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-xl">chevron_left</span>
</button>
<button aria-controls="learnova-activity-carousel" aria-label="Aktivitas Selanjutnya" data-carousel-next="learnova-activity-carousel" class="w-10 h-10 rounded-full bg-surface-container-high border-2 border-outline-variant flex items-center justify-center text-white hover:border-primary hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-xl">chevron_right</span>
</button>
</div>
</div>
<div aria-label="Aktivitas pilihan favorit siswa" aria-roledescription="carousel" class="learnova-carousel-track" data-learnova-carousel id="learnova-activity-carousel" role="region" tabindex="0">
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-xl border-2 border-secondary flex flex-col transition-all hover:border-white group">
<div class="relative w-full h-48 bg-surface-container border-b-2 border-outline-variant">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A friendly illustrated cat named Kiki carrying an explorer backpack through a whimsical forest of giant open alphabet books and glowing stars. Warm daylight, child-friendly storybook illustration in gentle lilac and sunshine yellow tones." src="assets/images/generated/Q.png"/>
<div class="absolute top-3 left-3 flex items-center gap-1.5 px-3 py-1 bg-[#0b0817]/95 border border-primary rounded-full text-white font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-primary text-sm">menu_book</span>
<span>Reading Buddy</span>
</div>
<div class="absolute top-3 right-3 px-3 py-1 bg-secondary text-surface rounded-full font-label-sm text-label-sm font-extrabold border border-white">
              7–9 Tahun
            </div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-white group-hover:text-primary transition-colors font-bold">
                Petualangan Membaca Bersama Kiki
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Membaca kisah kancil yang ramah dengan dukungan pembaca audio otomatis dan penekanan warna suku kata.
              </p>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-outline-variant/40">
<div class="flex items-center gap-space-xs text-white font-label-sm text-label-sm font-semibold">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-base">volume_up</span>
                  Audio Aktif
                </span>
<span>•</span>
<span>12 Menit Santai</span>
</div>
<button class="px- space-md px-5 py-2 bg-primary text-surface font-label-md text-label-md rounded-full font-extrabold border border-white hover:bg-white transition-colors" type="button">
                Mulai
              </button>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-xl border-2 border-primary flex flex-col transition-all hover:border-white group">
<div class="relative w-full h-48 bg-surface-container border-b-2 border-outline-variant">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="An enchanted park filled with friendly number sculptures, counting trees with colorful apples, and modular interactive calculation stepping stones. Calm aesthetic, warm tones, joyful and welcoming educational game setting." src="assets/images/generated/R.png"/>
<div class="absolute top-3 left-3 flex items-center gap-1.5 px-3 py-1 bg-[#0b0817]/95 border border-primary rounded-full text-white font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-primary text-sm">calculate</span>
<span>Number Explorer</span>
</div>
<div class="absolute top-3 right-3 px-3 py-1 bg-primary text-surface rounded-full font-label-sm text-label-sm font-extrabold border border-white">
              6–8 Tahun
            </div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-white group-hover:text-primary transition-colors font-bold">
                Petualangan Taman Angka 3 + 2
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Mengelompokkan buah ceri ke dalam keranjang interaktif untuk membayangkan konsep penjumlahan secara riil.
              </p>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-outline-variant/40">
<div class="flex items-center gap-space-xs text-white font-label-sm text-label-sm font-semibold">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-base">touch_app</span>
                  Visual Taktil
                </span>
<span>•</span>
<span>Tanpa Timer</span>
</div>
<button class="px-5 py-2 bg-primary text-surface font-label-md text-label-md rounded-full font-extrabold border border-white hover:bg-white transition-colors" type="button">
                Mulai
              </button>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-xl border-2 border-secondary flex flex-col transition-all hover:border-white group">
<div class="relative w-full h-48 bg-surface-container border-b-2 border-outline-variant">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Delightful illustrated workbench with colorful letter puzzle pieces being slotted together to form words. Soft glow, clean warm cream canvas background, encouraging playful tone with cute friendly stationery characters." src="assets/images/generated/S.png"/>
<div class="absolute top-3 left-3 flex items-center gap-1.5 px-3 py-1 bg-[#0b0817]/95 border border-primary rounded-full text-white font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-secondary text-sm">edit_note</span>
<span>Writing Studio</span>
</div>
<div class="absolute top-3 right-3 px-3 py-1 bg-secondary text-surface rounded-full font-label-sm text-label-sm font-extrabold border border-white">
              8–11 Tahun
            </div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-white group-hover:text-primary transition-colors font-bold">
                Menyusun Kata Bersama Teman Ceria
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Menyambungkan suku kata menjadi kalimat utuh dengan drag-and-drop yang ringan tanpa melelahkan tangan.
              </p>
</div>
<div class="flex items-center justify-between pt-space-xs border-t border-outline-variant/40">
<div class="flex items-center gap-space-xs text-white font-label-sm text-label-sm font-semibold">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-primary text-base">mic</span>
                  Dukungan Suara
                </span>
<span>•</span>
<span>Langkah Santai</span>
</div>
<button class="px-5 py-2 bg-secondary text-surface font-label-md text-label-md rounded-full font-extrabold border border-white hover:bg-white transition-colors" type="button">
                Mulai
              </button>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface-container-low border-b-2 border-outline-variant/40" id="pembelajaran-inklusif">
<div class="max-w-7xl mx-auto flex flex-col gap-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary font-extrabold flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></span>
              Mengapa Inklusivitas Itu Penting
            </span>
<h2 class="font-headline-lg text-headline-lg text-white tracking-tight font-extrabold">
              Desain Ramah Sensorik: Belajar Tanpa Tekanan dan Kelelahan
            </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
              Kami merancang antarmuka LEARNOVA dengan prinsip neurodiversitas. Menyingkirkan kebisingan visual agar energi kognitif anak tercurah sepenuhnya untuk rasa ingin tahu.
            </p>
</div>
<div class="flex flex-col gap-space-md pt-space-xs">
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-lowest rounded-lg border-2 border-secondary shadow-md">
<div class="w-12 h-12 rounded-full bg-secondary text-surface flex items-center justify-center shrink-0 border-2 border-white">
<span class="material-symbols-outlined text-2xl font-bold">visibility</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-primary font-bold">Visual yang Tenang</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
                  Skema latar gelap pekat dan kontras maksimal membantu mengurangi kelelahan visual (scotopic sensitivity) dan silau layar putih yang mengaburkan teks.
                </p>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-lowest rounded-lg border-2 border-primary shadow-md">
<div class="w-12 h-12 rounded-full bg-primary text-surface flex items-center justify-center shrink-0 border-2 border-white">
<span class="material-symbols-outlined text-2xl font-bold">hearing</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-primary font-bold">Audio Pendukung (Multimodal)</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
                  Fitur Text-to-Speech berkualitas tinggi memungkinkan anak mendengarkan intonasi alami tanpa rasa tertinggal dalam menyerap cerita atau soal latihan.
                </p>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-lowest rounded-lg border-2 border-secondary shadow-md">
<div class="w-12 h-12 rounded-full bg-secondary text-surface flex items-center justify-center shrink-0 border-2 border-white">
<span class="material-symbols-outlined text-2xl font-bold">hourglass_disabled</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-primary font-bold">Tanpa Timer Stres</h4>
<p class="font-body-md text-body-md text-on-surface-variant">
                  Tidak ada hitungan mundur warna merah yang memicu kepanikan. Setiap anak diberi kebebasan berpikir dengan kecepatan unik masing-masing.
                </p>
</div>
</div>
</div>
</div>
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-lg border-2 border-primary shadow-2xl flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-2 border-b border-outline-variant/40">
<span class="font-label-md text-label-md text-primary font-extrabold">Simulasi Tampilan Ramah Baca:</span>
<span class="px-space-sm py-0.5 bg-primary text-surface font-label-sm text-label-sm rounded-full font-extrabold border border-white">Kontras Tinggi Aktif</span>
</div>
<div class="p-space-md rounded-lg bg-surface border-2 border-secondary transition-all duration-300 flex flex-col gap-space-sm" id="demoTextContainer">
<div class="flex items-center justify-between pb-space-xs border-b border-outline-variant/40">
<span class="font-label-sm text-label-sm text-secondary font-bold">Kisah: Menara Bintang di Bukit Lilac</span>
<button class="flex items-center gap-1.5 text-primary font-label-sm text-label-sm font-extrabold focus:outline-none hover:text-white transition-colors" id="demoPlayBtn" type="button">
<span class="material-symbols-outlined text-base">volume_up</span>
<span id="demoPlayText">Dengarkan</span>
</button>
</div>
<div class="flex flex-col gap-2 font-body-lg text-body-lg text-white" id="demoStoryLines">
<div class="p-2 rounded bg-primary text-surface font-bold border-2 border-white transition-colors" id="demoLine1">
                  Rani senang melihat bintang yang bersinar di langit malam.
                </div>
<div class="p-2 rounded hover:bg-surface-container-high transition-colors text-white" id="demoLine2">
                  Ia menghitung tiga bintang emas yang tampak paling terang.
                </div>
<div class="p-2 rounded hover:bg-surface-container-high transition-colors text-white" id="demoLine3">
                  "Satu, dua, tiga," ucap Rani dengan hati riang dan tenang.
                </div>
</div>
<div class="pt-space-xs flex flex-wrap items-center justify-between gap-space-xs text-white font-label-sm text-label-sm">
<span class="font-bold text-primary">Coba ubah tampilan:</span>
<div class="flex items-center gap-2">
<button class="px-space-sm py-1 bg-primary text-surface font-extrabold rounded-full border border-white" id="togglePacer" type="button">
                    Pemandu Baris
                  </button>
<button class="px-space-sm py-1 bg-surface-container-high text-white font-bold rounded-full border-2 border-outline-variant hover:border-primary" id="toggleSpacing" type="button">
                    Spasi Ekstra
                  </button>
</div>
</div>
</div>
<div class="bg-surface-container-high p-space-md rounded-lg border-2 border-outline-variant flex items-center gap-space-sm">
<span class="material-symbols-outlined text-3xl text-primary shrink-0 font-bold">format_quote</span>
<p class="font-body-md text-body-md text-white italic">
                "Anak saya dulu selalu menangis setiap kali diminta membaca buku sekolah. Sejak memakai modul suara dan font khusus di LEARNOVA, dia tersenyum dan mulai membaca sendiri tanpa disuruh."
              </p>
</div>
<div class="flex items-center justify-end gap-space-xs pr-space-xs">
<span class="font-label-sm text-label-sm text-primary font-bold">Ibu Dewi</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">• Orang tua siswa kelas 3 SD (Bandung)</span>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full px-gutter-mobile lg:px-margin py-space-xl bg-surface">
<div class="max-w-7xl mx-auto">
<div class="w-full bg-[#0b0817] text-white rounded-xl p-space-lg lg:p-space-xl shadow-2xl border-2 border-primary relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-primary/20 blur-3xl pointer-events-none"></div>
<div class="absolute left-1/4 -bottom-20 w-64 h-64 rounded-full bg-secondary/20 blur-2xl pointer-events-none"></div>
<div class="flex flex-col gap-space-md max-w-2xl relative z-10">
<div class="flex items-center gap-2">
<span class="px-3 py-1 bg-primary text-surface font-label-sm text-label-sm rounded-full font-extrabold border border-white">Gratis Mulai Sekarang</span>
<span class="font-label-sm text-label-sm text-secondary font-bold">Dapat digunakan di tablet, laptop, dan ponsel</span>
</div>
<h2 class="font-display-lg text-display-lg text-white tracking-tight leading-tight font-extrabold">
            Belajar Tidak Harus Sama untuk Semua.
          </h2>
<p class="font-body-xl text-body-xl text-on-surface-variant">
            Beri ruang bagi anak untuk berkembang dengan ritme dan cara terbaik mereka bersama LEARNOVA.
          </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs px-space-lg py-4 bg-primary text-surface font-label-lg text-label-lg rounded-full font-extrabold shadow-lg border-2 border-white hover:bg-white transition-all active:scale-95 focus:ring-4 focus:ring-secondary" href="#fitur-belajar">
<span>Mulai Perjalanan Belajarku</span>
<span class="material-symbols-outlined text-xl font-bold">arrow_forward</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-lg py-4 bg-surface-container-high text-white hover:bg-secondary hover:text-surface font-label-lg text-label-lg rounded-full transition-all border-2 border-secondary font-bold focus:ring-4 focus:ring-primary" href="panduan-orang-tua-guru.php">
<span class="material-symbols-outlined text-xl text-primary">menu_book</span>
<span>Baca Panduan Orang Tua &amp; Guru</span>
</a>
</div>
</div>
<div class="w-full md:w-80 shrink-0 bg-surface-container-low border-2 border-secondary rounded-xl p-space-md flex flex-col gap-space-sm relative z-10 shadow-lg">
<div class="flex items-center gap-space-xs border-b border-outline-variant/40 pb-2">
<span class="material-symbols-outlined text-primary text-2xl font-bold">verified_user</span>
<span class="font-label-md text-label-md text-white font-extrabold">Keamanan &amp; Kenyamanan</span>
</div>
<div class="flex flex-col gap-2.5 font-label-sm text-label-sm text-white">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-lg font-bold">check</span>
<span>100% Bebas iklan komersial</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-lg font-bold">check</span>
<span>Audio ramah &amp; intonasi pelan</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-lg font-bold">check</span>
<span>Laporan perkembangan tanpa angka merah</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-lg font-bold">check</span>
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
    let isPlaying = false;

    if (heroBtn) {
      heroBtn.addEventListener('click', function() {
        isPlaying = !isPlaying;
        if (isPlaying) {
          heroIcon.textContent = 'pause';
          heroStatus.textContent = 'Memutar: "Halo sahabat! Siap berpetualang?"';
          setTimeout(() => {
            if (isPlaying) {
              isPlaying = false;
              heroIcon.textContent = 'play_arrow';
              heroStatus.textContent = 'Suara Kiki • Pelan & Jelas (10s)';
            }
          }, 5000);
        } else {
          heroIcon.textContent = 'play_arrow';
          heroStatus.textContent = 'Suara Kiki • Pelan & Jelas (10s)';
        }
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
          line1.classList.remove('bg-primary', 'text-surface', 'font-bold', 'border-2', 'border-white');
          togglePacerBtn.classList.remove('bg-primary', 'text-surface', 'border-white');
          togglePacerBtn.classList.add('bg-surface-container-high', 'text-white', 'border-outline-variant');
        } else {
          line1.classList.add('bg-primary', 'text-surface', 'font-bold', 'border-2', 'border-white');
          togglePacerBtn.classList.add('bg-primary', 'text-surface', 'border-white');
          togglePacerBtn.classList.remove('bg-surface-container-high', 'text-white', 'border-outline-variant');
        }
      });
    }

    if (toggleSpacingBtn) {
      toggleSpacingBtn.addEventListener('click', function() {
        extraSpacing = !extraSpacing;
        if (extraSpacing) {
          demoLines.classList.remove('gap-2');
          demoLines.classList.add('gap-6');
          toggleSpacingBtn.classList.add('bg-primary', 'text-surface', 'border-white');
          toggleSpacingBtn.classList.remove('bg-surface-container-high', 'text-white', 'border-outline-variant');
        } else {
          demoLines.classList.remove('gap-6');
          demoLines.classList.add('gap-2');
          toggleSpacingBtn.classList.remove('bg-primary', 'text-surface', 'border-white');
          toggleSpacingBtn.classList.add('bg-surface-container-high', 'text-white', 'border-outline-variant');
        }
      });
    }

    if (demoPlayBtn) {
      demoPlayBtn.addEventListener('click', function() {
        readingAudio = !readingAudio;
        if (readingAudio) {
          demoPlayText.textContent = 'Membaca baris 1...';
          line1.classList.add('bg-secondary', 'text-surface', 'font-bold');
          line1.classList.remove('bg-primary');
          setTimeout(() => {
            line1.classList.remove('bg-secondary', 'text-surface');
            line2.classList.add('bg-secondary', 'text-surface', 'font-bold');
            demoPlayText.textContent = 'Membaca baris 2...';
          }, 2000);
          setTimeout(() => {
            line2.classList.remove('bg-secondary', 'text-surface');
            line3.classList.add('bg-secondary', 'text-surface', 'font-bold');
            demoPlayText.textContent = 'Membaca baris 3...';
          }, 4000);
          setTimeout(() => {
            line3.classList.remove('bg-secondary', 'text-surface');
            if (pacerActive) line1.classList.add('bg-primary', 'text-surface');
            demoPlayText.textContent = 'Dengarkan';
            readingAudio = false;
          }, 6000);
        } else {
          demoPlayText.textContent = 'Dengarkan';
          line1.classList.remove('bg-secondary');
          line2.classList.remove('bg-secondary', 'text-surface');
          line3.classList.remove('bg-secondary', 'text-surface');
          if (pacerActive) line1.classList.add('bg-primary', 'text-surface');
        }
      });
    }
  })();
</script></main><?php learnova_footer('dark'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>