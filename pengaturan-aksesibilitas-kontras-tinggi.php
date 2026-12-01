<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html class="dark" lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=JetBrains+Mono:wght@400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        "colors": {
          "inverse-primary": "#755b00",
          "on-tertiary-fixed-variant": "#004d62",
          "on-secondary": "#390094",
          "on-tertiary-container": "#00647f",
          "on-secondary-container": "#bea8ff",
          "primary-fixed-dim": "#efc134",
          "surface": "#141026",
          "on-surface-variant": "#d1c5ae",
          "secondary-container": "#5028ae",
          "surface-container-highest": "#363249",
          "primary": "#ffd043",
          "surface-container-lowest": "#0f0b21",
          "error": "#ffb4ab",
          "on-error-container": "#ffdad6",
          "surface-tint": "#efc134",
          "inverse-on-surface": "#322d45",
          "surface-container-low": "#1c182f",
          "on-primary-fixed": "#241a00",
          "tertiary-fixed": "#baeaff",
          "tertiary-container": "#95e0ff",
          "on-primary-container": "#725900",
          "on-primary": "#241a00",
          "secondary-fixed": "#e8ddff",
          "on-tertiary-fixed": "#001f29",
          "surface-dim": "#141026",
          "secondary-fixed-dim": "#cebdff",
          "surface-container-high": "#2b273e",
          "on-secondary-fixed-variant": "#5028ae",
          "error-container": "#93000a",
          "surface-bright": "#3a364e",
          "on-secondary-fixed": "#21005e",
          "surface-variant": "#363249",
          "surface-container": "#211c33",
          "background": "#141026",
          "secondary": "#cebdff",
          "primary-fixed": "#ffe08f",
          "tertiary": "#e1f5ff",
          "inverse-surface": "#e6defd",
          "on-background": "#e6defd",
          "on-primary-fixed-variant": "#584400",
          "on-error": "#690005",
          "on-tertiary": "#003545",
          "primary-container": "#ffd043",
          "on-surface": "#ffffff",
          "tertiary-fixed-dim": "#5fd4fe",
          "outline": "#ffd043",
          "outline-variant": "#4e4634"
        },
        "borderRadius": {
          "DEFAULT": "0.25rem",
          "lg": "0.5rem",
          "xl": "0.75rem",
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
          "headline-sm": ["18px", { "lineHeight": "26px", "letterSpacing": "0.01em", "fontWeight": "700" }],
          "display-lg": ["44px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "800" }],
          "display-lg-mobile": ["32px", { "lineHeight": "40px", "letterSpacing": "0em", "fontWeight": "800" }],
          "headline-md": ["22px", { "lineHeight": "30px", "letterSpacing": "0.01em", "fontWeight": "700" }],
          "body-lg": ["18px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }],
          "label-md": ["13px", { "lineHeight": "18px", "letterSpacing": "0.05em", "fontWeight": "500" }],
          "headline-lg": ["28px", { "lineHeight": "36px", "letterSpacing": "0em", "fontWeight": "700" }],
          "label-lg": ["15px", { "lineHeight": "20px", "letterSpacing": "0.04em", "fontWeight": "600" }],
          "body-md": ["16px", { "lineHeight": "26px", "letterSpacing": "0.015em", "fontWeight": "400" }],
          "headline-xl-mobile": ["26px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }],
          "headline-xl": ["36px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }],
          "label-sm": ["11px", { "lineHeight": "16px", "letterSpacing": "0.06em", "fontWeight": "500" }]
        }
      }
    }
  }
</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/pengaturan-aksesibilitas-kontras-tinggi.css">
</head><body data-page="pengaturan-aksesibilitas-kontras-tinggi" class="bg-surface font-body-md text-body-md text-on-surface antialiased selection:bg-primary selection:text-surface" data-learnova-page="pengaturan-aksesibilitas-kontras-tinggi"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-low/95 backdrop-blur-xl border-b-2 border-[#ffd043]/50 shadow-[0_2px_16px_rgba(0,0,0,0.6)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="h-8 w-auto object-contain brightness-125" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container px-space-sm py-space-xs rounded-full border border-[#cebdff]/40"><a class="px-space-md py-space-xs font-label-md text-label-md text-secondary hover:text-white transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-secondary hover:text-white transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-secondary hover:text-white transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-secondary hover:text-white transition-colors rounded-full learnova-nav-active" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-secondary hover:text-white transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-[#ffd043] text-[#241a00] font-label-md text-label-md font-bold rounded-full border-2 border-white hover:bg-yellow-300 transition-all cursor-pointer shadow-[0_0_12px_rgba(255,208,67,0.4)]" type="button"><span class="material-symbols-outlined text-lg leading-none font-bold">tune</span><span class="hidden md:inline">Aksesibilitas Aktif</span></button><div class="flex items-center gap-1 bg-surface-container text-[#ffd043] font-label-md text-label-md px-space-sm py-space-xs rounded-full border-2 border-[#ffd043]/60 shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold text-white">128</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-[#ffd043]" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-white hover:text-primary rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t-2 border-[#ffd043]/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-[#ffd043] text-base font-bold">accessibility_new</span><span class="font-label-sm text-label-sm text-white font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-low text-white font-label-sm text-label-sm rounded-full border border-[#cebdff]/60 hover:border-[#ffd043] hover:text-[#ffd043] transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-low text-white font-label-sm text-label-sm rounded-full border border-[#cebdff]/60 hover:border-[#ffd043] hover:text-[#ffd043] transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-[#ffd043] text-[#241a00] font-bold font-label-sm text-label-sm rounded-full border-2 border-white transition-colors shadow-sm" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Tinggi (Aktif)</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-low text-white font-label-sm text-label-sm rounded-full border border-[#cebdff]/60 hover:border-[#ffd043] transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none text-[#ffd043]">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-[#ffd043] font-bold flex items-center gap-1"><span class="inline-block w-2 h-2 rounded-full bg-[#ffd043] animate-pulse"></span>Mode Kontras Tinggi</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="px-space-sm py-space-xs bg-[#ffd043] text-[#241a00] font-label-sm text-label-sm font-extrabold rounded-full uppercase tracking-wider border border-white">Ruang Kenyamanan Belajar</span>
<span class="font-label-sm text-label-sm text-yellow-400">•</span>
<span class="font-label-sm text-label-sm text-[#cebdff] font-bold">Aksesibilitas Personal</span>
</div>
<h1 class="font-display-lg text-display-lg text-white font-extrabold tracking-tight">Sesuaikan Pengalaman Belajarmu</h1>
<p class="font-body-lg text-body-lg text-[#e6defd] max-w-2xl leading-relaxed">
          Atur ukuran huruf, warna latar, dan suara bacaan sesuai kenyamanan matamu. Setiap perubahan langsung terlihat di kotak cerita sebelah kanan dengan kontras visual tinggi yang tajam dan nyaman.
        </p>
</div>
<div class="lg:col-span-5">
<div class="relative rounded-lg overflow-hidden bg-surface-container-low border-2 border-[#ffd043] shadow-[0_0_20px_rgba(255,208,67,0.15)] p-space-sm">
<img alt="Ilustrasi ruang belajar nyaman" class="w-full h-48 object-cover rounded-DEFAULT border border-[#ffd043]/40 filter contrast-110" data-alt="A warm, inviting, sunlit study desk illustration for children aged 7 to 12, featuring soft lavender and warm cream tones, an open storybook, pastel colored pencils, and a friendly glowing reading lamp, rendered in a calm soft editorial minimalist style with zero visual clutter." src="assets/images/generated/B.png"/>
<div class="mt-space-xs flex items-center justify-between px-space-xs">
<span class="font-label-sm text-label-sm text-[#cebdff]">Profil aktif: <strong class="text-white">Kontras Tinggi Maksimal</strong></span>
<span class="font-label-sm text-label-sm text-[#241a00] bg-[#ffd043] px-space-sm py-0.5 rounded-full font-extrabold">KONTRAS TINGGI</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<div class="bg-surface-container-low rounded-lg p-space-lg shadow-lg border-2 border-[#cebdff]/60 hover:border-[#ffd043] transition-colors flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-[#ffd043] text-[#241a00] flex items-center justify-center shrink-0 border-2 border-white shadow-md">
<span class="material-symbols-outlined text-2xl font-bold">format_size</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-white font-bold">Ukuran &amp; Jarak Teks</h2>
<p class="font-body-md text-body-md text-[#d1c5ae]">Geser tombol untuk memperbesar huruf dan memberi ruang napas antar baris.</p>
</div>
</div>
<div class="bg-surface-container rounded-DEFAULT p-space-md border-2 border-[#cebdff]/40 flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-white font-bold" for="slider-font-size">Ukuran Teks</label>
<span class="px-space-sm py-space-xs bg-[#ffd043] text-[#241a00] font-label-md text-label-md font-bold rounded-full border border-white" id="val-font-size">18 px</span>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<span class="font-label-sm text-label-sm text-[#d1c5ae]">Kecil</span>
<input class="w-full h-3 bg-surface-container-highest rounded-full appearance-none cursor-pointer accent-[#ffd043] ring-1 ring-[#ffd043]/50 focus:ring-2 focus:ring-[#ffd043]" id="slider-font-size" max="28" min="14" step="2" type="range" value="18"/>
<span class="font-label-lg text-label-lg text-white font-bold">Besar</span>
</div>
</div>
<div class="bg-surface-container rounded-DEFAULT p-space-md border-2 border-[#cebdff]/40 flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-white font-bold" for="slider-line-height">Jarak Baris (Line Spacing)</label>
<span class="px-space-sm py-space-xs bg-[#cebdff] text-[#21005e] font-label-md text-label-md font-bold rounded-full border border-white" id="val-line-height">1.8x</span>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<span class="font-label-sm text-label-sm text-[#d1c5ae]">Rapat</span>
<input class="w-full h-3 bg-surface-container-highest rounded-full appearance-none cursor-pointer accent-[#ffd043] ring-1 ring-[#ffd043]/50 focus:ring-2 focus:ring-[#ffd043]" id="slider-line-height" max="2.6" min="1.4" step="0.2" type="range" value="1.8"/>
<span class="font-label-lg text-label-lg text-white font-bold">Lega</span>
</div>
</div>
</div>
<div class="bg-surface-container-low rounded-lg p-space-lg shadow-lg border-2 border-[#cebdff]/60 hover:border-[#ffd043] transition-colors flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-[#cebdff] text-[#21005e] flex items-center justify-center shrink-0 border-2 border-white shadow-md">
<span class="material-symbols-outlined text-2xl font-bold">font_download</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-white font-bold">Pilihan Huruf (Font)</h2>
<p class="font-body-md text-body-md text-[#d1c5ae]">Pilih bentuk huruf yang paling mudah kamu bedakan saat membaca.</p>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm" id="font-selector">
<button class="font-option p-space-md rounded-DEFAULT bg-surface-container text-[#e6defd] border-2 border-[#cebdff]/30 flex flex-col items-start gap-space-xs text-left transition-all hover:border-[#ffd043] cursor-pointer" data-font="Plus Jakarta Sans" type="button">
<span class="font-headline-sm text-headline-sm font-bold text-white">Aa Bb</span>
<span class="font-label-md text-label-md font-bold">Plus Jakarta Sans</span>
<span class="font-label-sm text-label-sm text-[#d1c5ae]">Bersih &amp; modern</span>
</button>
<button class="font-option p-space-md rounded-DEFAULT bg-[#ffd043] text-[#241a00] border-2 border-white shadow-md flex flex-col items-start gap-space-xs text-left transition-all cursor-pointer ring-2 ring-[#ffd043]" data-font="Atkinson Hyperlegible Next" type="button">
<span class="font-headline-sm text-headline-sm font-bold">Aa Bb</span>
<span class="font-label-md text-label-md font-extrabold">Atkinson Hyperlegible</span>
<span class="font-label-sm text-label-sm text-[#3d2e00] font-bold">Huruf sangat jelas (AAA)</span>
</button>
<button class="font-option p-space-md rounded-DEFAULT bg-surface-container text-[#e6defd] border-2 border-[#cebdff]/30 flex flex-col items-start gap-space-xs text-left transition-all hover:border-[#ffd043] cursor-pointer" data-font="OpenDyslexic" type="button">
<span class="font-headline-sm text-headline-sm font-bold text-white">Aa Bb</span>
<span class="font-label-md text-label-md font-bold">OpenDyslexic</span>
<span class="font-label-sm text-label-sm text-[#d1c5ae]">Ramah disleksia</span>
</button>
</div>
</div>
<div class="bg-surface-container-low rounded-lg p-space-lg shadow-lg border-2 border-[#cebdff]/60 hover:border-[#ffd043] transition-colors flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-[#ffd043] text-[#241a00] flex items-center justify-center shrink-0 border-2 border-white shadow-md">
<span class="material-symbols-outlined text-2xl font-bold">palette</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-white font-bold">Warna Latar Nyaman</h2>
<p class="font-body-md text-body-md text-[#d1c5ae]">Pilih warna kertas yang tidak membuat matamu silau.</p>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm" id="bg-selector">
<button class="bg-option p-space-md rounded-DEFAULT bg-[#ffd043] text-[#241a00] border-2 border-white shadow-md flex items-center gap-space-sm text-left transition-all cursor-pointer ring-2 ring-[#ffd043]" data-bg="warm-cream" type="button">
<span class="w-10 h-10 rounded-full bg-[#FFF9F1] border-2 border-[#241a00] shadow-sm shrink-0"></span>
<div class="min-w-0">
<div class="font-label-md text-label-md font-extrabold truncate">Warm Cream</div>
<div class="font-label-sm text-label-sm text-[#3d2e00] font-bold">#FFF9F1</div>
</div>
</button>
<button class="bg-option p-space-md rounded-DEFAULT bg-surface-container text-[#e6defd] border-2 border-[#cebdff]/30 flex items-center gap-space-sm text-left transition-all hover:border-[#ffd043] cursor-pointer" data-bg="soft-lilac" type="button">
<span class="w-10 h-10 rounded-full bg-[#2b273e] border border-[#cebdff] shadow-sm shrink-0"></span>
<div class="min-w-0">
<div class="font-label-md text-label-md font-bold text-white truncate">Soft Lilac</div>
<div class="font-label-sm text-label-sm text-[#d1c5ae]">#F0ECFA</div>
</div>
</button>
<button class="bg-option p-space-md rounded-DEFAULT bg-surface-container text-[#e6defd] border-2 border-[#cebdff]/30 flex items-center gap-space-sm text-left transition-all hover:border-[#ffd043] cursor-pointer" data-bg="pure-white" type="button">
<span class="w-10 h-10 rounded-full bg-white border border-[#cebdff] shadow-sm shrink-0"></span>
<div class="min-w-0">
<div class="font-label-md text-label-md font-bold text-white truncate">Putih Bersih</div>
<div class="font-label-sm text-label-sm text-[#d1c5ae]">#FFFFFF</div>
</div>
</button>
</div>
</div>
<div class="bg-surface-container-low rounded-lg p-space-lg shadow-lg border-2 border-[#ffd043] flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-[#ffd043] text-[#241a00] flex items-center justify-center shrink-0 border-2 border-white shadow-md">
<span class="material-symbols-outlined text-2xl font-bold">tune</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md text-white font-bold">Kenyamanan Visual &amp; Suara</h2>
<p class="font-body-md text-body-md text-[#d1c5ae]">Aktifkan alat bantu fokus dan atur kecepatan suara pembaca.</p>
</div>
</div>
<div class="flex flex-col gap-space-sm">
<label class="p-space-md rounded-DEFAULT bg-surface-container border-2 border-[#ffd043] bg-gradient-to-r from-surface-container to-surface-container-high flex items-center justify-between gap-space-md cursor-pointer shadow-[0_0_15px_rgba(255,208,67,0.15)] transition-all">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[#ffd043] text-2xl font-bold">contrast</span>
<div>
<div class="font-label-lg text-label-lg text-white font-bold flex items-center gap-2">Mode Kontras Tinggi <span class="bg-[#ffd043] text-[#241a00] text-xs font-extrabold px-2 py-0.5 rounded-full">AKTIF</span></div>
<div class="font-body-md text-body-md text-[#ffd043]">Mempertegas warna tulisan, border tegas, dan latar gelap anti-silau.</div>
</div>
</div>
<input checked="" class="w-7 h-7 accent-[#ffd043] rounded-DEFAULT cursor-pointer shrink-0 border-2 border-white ring-2 ring-[#ffd043]" id="toggle-contrast" type="checkbox"/>
</label>
<label class="p-space-md rounded-DEFAULT bg-surface-container border-2 border-[#cebdff]/40 flex items-center justify-between gap-space-md cursor-pointer hover:border-[#ffd043] transition-colors">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[#ffd043] text-2xl font-bold">center_focus_strong</span>
<div>
<div class="font-label-lg text-label-lg text-white font-bold">Mode Fokus Membaca</div>
<div class="font-body-md text-body-md text-[#d1c5ae]">Menyorot satu baris bacaan agar mata tidak mudah melompat.</div>
</div>
</div>
<input checked="" class="w-7 h-7 accent-[#ffd043] rounded-DEFAULT cursor-pointer shrink-0 border-2 border-white ring-2 ring-[#ffd043]" id="toggle-focus" type="checkbox"/>
</label>
<label class="p-space-md rounded-DEFAULT bg-surface-container border-2 border-[#cebdff]/40 flex items-center justify-between gap-space-md cursor-pointer hover:border-[#ffd043] transition-colors">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[#ffd043] text-2xl font-bold">motion_photos_off</span>
<div>
<div class="font-label-lg text-label-lg text-white font-bold">Kurangi Animasi</div>
<div class="font-body-md text-body-md text-[#d1c5ae]">Membuat tampilan lebih tenang tanpa gerakan berlebih.</div>
</div>
</div>
<input class="w-7 h-7 accent-[#ffd043] rounded-DEFAULT cursor-pointer shrink-0 border-2 border-white ring-2 ring-[#ffd043]" id="toggle-motion" type="checkbox"/>
</label>
</div>
<div class="bg-surface-container rounded-DEFAULT p-space-md border-2 border-[#cebdff]/40 flex flex-col gap-space-xs mt-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[#ffd043] text-xl font-bold">record_voice_over</span>
<label class="font-label-lg text-label-lg text-white font-bold" for="slider-tts-speed">Kecepatan Suara (Text-to-Speech)</label>
</div>
<span class="px-space-sm py-space-xs bg-[#ffd043] text-[#241a00] font-label-md text-label-md font-bold rounded-full border border-white" id="val-tts-speed">1.0x Normal</span>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<span class="font-label-sm text-label-sm text-[#d1c5ae]">Lambat</span>
<input class="w-full h-3 bg-surface-container-highest rounded-full appearance-none cursor-pointer accent-[#ffd043] ring-1 ring-[#ffd043]/50 focus:ring-2 focus:ring-[#ffd043]" id="slider-tts-speed" max="1.4" min="0.6" step="0.2" type="range" value="1.0"/>
<span class="font-label-lg text-label-lg text-white font-bold">Cepat</span>
</div>
</div>
</div>
<div class="flex flex-col sm:flex-row items-center gap-space-md pt-space-xs">
<button class="w-full sm:w-auto px-space-xl py-space-md bg-[#ffd043] text-[#241a00] font-label-lg text-label-lg font-extrabold rounded-full shadow-[0_0_20px_rgba(255,208,67,0.4)] hover:bg-yellow-300 border-2 border-white focus:outline-none focus:ring-4 focus:ring-[#ffd043] transition-all cursor-pointer flex items-center justify-center gap-space-xs" id="btn-save" type="button">
<span class="material-symbols-outlined text-xl font-bold">check_circle</span>
<span>Simpan Pengaturan</span>
</button>
<button class="w-full sm:w-auto px-space-lg py-space-md bg-surface-container text-white font-label-lg text-label-lg font-bold rounded-full border-2 border-[#cebdff] hover:bg-surface-container-high hover:border-[#ffd043] focus:outline-none focus:ring-4 focus:ring-[#cebdff] transition-all cursor-pointer flex items-center justify-center gap-space-xs" id="btn-reset" type="button">
<span class="material-symbols-outlined text-xl font-bold">restart_alt</span>
<span>Kembalikan ke Default</span>
</button>
</div>
<div class="hidden p-space-md rounded-DEFAULT bg-[#ffd043] text-[#241a00] font-label-md text-label-md font-bold flex items-center gap-space-sm shadow-lg border-2 border-white" id="status-banner">
<span class="material-symbols-outlined text-xl font-bold">task_alt</span>
<span id="status-text">Pengaturan berhasil disimpan!</span>
</div>
</div>
<div class="lg:col-span-5 lg:sticky lg:top-28 flex flex-col gap-space-md">
<div class="bg-surface-container-low rounded-lg p-space-lg shadow-xl border-2 border-[#ffd043] flex flex-col gap-space-md">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[#ffd043] text-2xl font-bold">visibility</span>
<h2 class="font-headline-md text-headline-md text-white font-bold">Pratinjau Langsung</h2>
</div>
<button class="px-space-md py-space-xs bg-[#ffd043] text-[#241a00] font-label-md text-label-md font-extrabold rounded-full border-2 border-white shadow-[0_0_12px_rgba(255,208,67,0.3)] hover:bg-yellow-300 transition-all cursor-pointer flex items-center gap-space-xs" id="btn-speak" type="button">
<span class="material-symbols-outlined text-lg font-bold">volume_up</span>
<span>Dengarkan</span>
</button>
</div>
<div class="rounded-lg p-space-lg shadow-2xl transition-all duration-300 border-2 border-[#ffd043]" id="preview-box" style="background-color: #0f0b21; color: #ffffff; font-family: 'Atkinson Hyperlegible Next', sans-serif; font-size: 18px; line-height: 1.8;">
<div class="font-label-sm text-label-sm uppercase tracking-wider text-[#ffd043] font-extrabold mb-space-xs flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-[#ffd043]"></span>Contoh Cerita (Kontras Tinggi)</div>
<h3 class="font-bold mb-space-sm text-white" style="font-size: 1.25em;">Petualangan Bintang Kecil</h3>
<p class="mb-space-sm px-space-xs rounded-DEFAULT transition-colors text-white font-medium" id="preview-line-1">
              Di sebuah taman yang tenang, Lala menemukan buku bersinar berwarna ungu lembut.
            </p>
<p class="mb-space-sm px-space-xs rounded-DEFAULT bg-[#ffd043] text-[#141026] font-bold transition-colors border-l-4 border-white" id="preview-line-2">
              Setiap kata di dalamnya dapat bersuara ramah dan membantu Lala membaca tanpa terburu-buru.
            </p>
<p class="px-space-xs rounded-DEFAULT transition-colors text-white font-medium" id="preview-line-3">
              Hari ini, Lala belajar dengan hati gembira dan penuh rasa percaya diri.
            </p>
</div>
<div class="bg-surface-container rounded-DEFAULT p-space-md border-2 border-[#cebdff]/40 flex flex-wrap items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-[#ffd043] font-bold">Ringkasan aktif:</span>
<span class="px-space-sm py-0.5 bg-[#ffd043] text-[#241a00] font-label-sm text-label-sm font-bold rounded-full" id="summary-font">Atkinson Hyperlegible</span>
<span class="px-space-sm py-0.5 bg-surface-container-high text-white border border-[#cebdff] font-label-sm text-label-sm rounded-full font-bold" id="summary-size">18 px</span>
<span class="px-space-sm py-0.5 bg-[#ffd043] text-[#241a00] font-label-sm text-label-sm font-bold rounded-full" id="summary-bg">Kontras Tinggi (Dark)</span>
</div>
</div>
</div>
</div>
</section>
</div>
<script>
  (function () {
    const previewBox = document.getElementById('preview-box');
    const sliderFontSize = document.getElementById('slider-font-size');
    const valFontSize = document.getElementById('val-font-size');
    const sliderLineHeight = document.getElementById('slider-line-height');
    const valLineHeight = document.getElementById('val-line-height');
    const sliderTtsSpeed = document.getElementById('slider-tts-speed');
    const valTtsSpeed = document.getElementById('val-tts-speed');
    const toggleContrast = document.getElementById('toggle-contrast');
    const toggleFocus = document.getElementById('toggle-focus');
    const toggleMotion = document.getElementById('toggle-motion');
    const previewLine2 = document.getElementById('preview-line-2');
    const fontOptions = document.querySelectorAll('.font-option');
    const bgOptions = document.querySelectorAll('.bg-option');
    const btnSpeak = document.getElementById('btn-speak');
    const btnSave = document.getElementById('btn-save');
    const btnReset = document.getElementById('btn-reset');
    const statusBanner = document.getElementById('status-banner');
    const statusText = document.getElementById('status-text');
    const summaryFont = document.getElementById('summary-font');
    const summarySize = document.getElementById('summary-size');
    const summaryBg = document.getElementById('summary-bg');

    const bgMap = {
      'warm-cream': { color: '#FFF9F1', label: 'Warm Cream' },
      'soft-lilac': { color: '#2b273e', label: 'Soft Lilac' },
      'pure-white': { color: '#FFFFFF', label: 'Putih Bersih' }
    };

    let currentBg = 'warm-cream';
    let currentFont = 'Atkinson Hyperlegible Next';

    function updatePreview() {
      const size = sliderFontSize.value;
      const line = sliderLineHeight.value;
      valFontSize.textContent = size + ' px';
      valLineHeight.textContent = line + 'x';
      summarySize.textContent = size + ' px';

      previewBox.style.fontSize = size + 'px';
      previewBox.style.lineHeight = line;
      previewBox.style.fontFamily = "'" + currentFont + "', sans-serif";

      if (toggleContrast.checked) {
        previewBox.style.backgroundColor = '#0f0b21';
        previewBox.style.color = '#FFFFFF';
        previewBox.style.border = '2px solid #ffd043';
        summaryBg.textContent = 'Kontras Tinggi (Dark)';
      } else {
        previewBox.style.backgroundColor = bgMap[currentBg].color;
        previewBox.style.color = currentBg === 'soft-lilac' ? '#FFFFFF' : '#141026';
        previewBox.style.border = '2px solid #9D7BFF';
        summaryBg.textContent = bgMap[currentBg].label;
      }

      if (toggleFocus.checked) {
        if (toggleContrast.checked) {
          previewLine2.className = 'mb-space-sm px-space-xs rounded-DEFAULT bg-[#ffd043] text-[#141026] font-bold transition-colors border-l-4 border-white';
        } else {
          previewLine2.className = 'mb-space-sm px-space-xs rounded-DEFAULT bg-[#cebdff]/40 text-on-surface font-bold transition-colors border-l-4 border-[#cebdff]';
        }
      } else {
        previewLine2.className = 'mb-space-sm px-space-xs rounded-DEFAULT transition-colors';
      }

      if (toggleMotion.checked) {
        previewBox.classList.remove('transition-all', 'duration-300');
      } else {
        previewBox.classList.add('transition-all', 'duration-300');
      }
    }

    sliderFontSize.addEventListener('input', updatePreview);
    sliderLineHeight.addEventListener('input', updatePreview);
    toggleContrast.addEventListener('change', updatePreview);
    toggleFocus.addEventListener('change', updatePreview);
    toggleMotion.addEventListener('change', updatePreview);

    sliderTtsSpeed.addEventListener('input', function () {
      const sp = parseFloat(this.value);
      let label = sp.toFixed(1) + 'x';
      if (sp === 1.0) label += ' Normal';
      else if (sp < 1.0) label += ' Lambat';
      else label += ' Cepat';
      valTtsSpeed.textContent = label;
    });

    fontOptions.forEach(function (btn) {
      btn.addEventListener('click', function () {
        fontOptions.forEach(function (b) {
          b.className = 'font-option p-space-md rounded-DEFAULT bg-surface-container text-[#e6defd] border-2 border-[#cebdff]/30 flex flex-col items-start gap-space-xs text-left transition-all hover:border-[#ffd043] cursor-pointer';
        });
        this.className = 'font-option p-space-md rounded-DEFAULT bg-[#ffd043] text-[#241a00] border-2 border-white shadow-md flex flex-col items-start gap-space-xs text-left transition-all cursor-pointer ring-2 ring-[#ffd043]';
        currentFont = this.getAttribute('data-font');
        summaryFont.textContent = currentFont.replace(' Next', '');
        updatePreview();
      });
    });

    bgOptions.forEach(function (btn) {
      btn.addEventListener('click', function () {
        bgOptions.forEach(function (b) {
          b.className = 'bg-option p-space-md rounded-DEFAULT bg-surface-container text-[#e6defd] border-2 border-[#cebdff]/30 flex items-center gap-space-sm text-left transition-all hover:border-[#ffd043] cursor-pointer';
        });
        this.className = 'bg-option p-space-md rounded-DEFAULT bg-[#ffd043] text-[#241a00] border-2 border-white shadow-md flex items-center gap-space-sm text-left transition-all cursor-pointer ring-2 ring-[#ffd043]';
        currentBg = this.getAttribute('data-bg');
        if (!toggleContrast.checked) {
          summaryBg.textContent = bgMap[currentBg].label;
        }
        updatePreview();
      });
    });

    btnSpeak.addEventListener('click', function () {
      if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
        const text = 'Petualangan Bintang Kecil. Di sebuah taman yang tenang, Lala menemukan buku bersinar berwarna ungu lembut.';
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'id-ID';
        utterance.rate = parseFloat(sliderTtsSpeed.value);
        window.speechSynthesis.speak(utterance);
      }
    });

    function showStatus(msg) {
      statusText.textContent = msg;
      statusBanner.classList.remove('hidden');
      setTimeout(function () {
        statusBanner.classList.add('hidden');
      }, 3500);
    }

    btnSave.addEventListener('click', function () {
      showStatus('Pengaturan tema Kontras Tinggi kamu berhasil disimpan!');
    });

    btnReset.addEventListener('click', function () {
      sliderFontSize.value = 18;
      sliderLineHeight.value = 1.8;
      sliderTtsSpeed.value = 1.0;
      valTtsSpeed.textContent = '1.0x Normal';
      toggleContrast.checked = true;
      toggleFocus.checked = true;
      toggleMotion.checked = false;
      currentFont = 'Atkinson Hyperlegible Next';
      currentBg = 'warm-cream';
      summaryFont.textContent = 'Atkinson Hyperlegible';
      fontOptions[1].click();
      bgOptions[0].click();
      updatePreview();
      showStatus('Pengaturan dikembalikan ke setelan Kontras Tinggi awal.');
    });

    updatePreview();
  })();
</script></main><?php learnova_footer('contrast'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>