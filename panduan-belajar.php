<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/panduan-belajar.css">
</head><body data-page="panduan-belajar" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="panduan-belajar"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full">
            Ruang Panduan Inklusif
          </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">
            Anak • Orang Tua • Guru
          </span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">
          Panduan Belajar
        </h1>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-2xl">
          Ikuti enam langkah sederhana ini untuk menjelajahi LEARNOVA dengan tenang, nyaman, dan sesuai ritme belajarmu sendiri.
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<button class="flex items-center gap-space-xs px-space-md py-space-sm bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md rounded-full shadow-sm hover:bg-tertiary-fixed-dim transition-colors cursor-pointer" onclick="toggleAudioGuide(this)" type="button">
<span class="material-symbols-outlined text-lg">volume_up</span>
<span>Dengarkan Ringkasan</span>
</button>
</div>
</div>
<div class="lg:col-span-5">
<div class="relative rounded-xl overflow-hidden bg-surface-container-low shadow-md p-space-sm">
<img class="w-full h-72 object-cover rounded-lg" data-alt="Warm, calming editorial illustration of a child and parent sitting together at a sunlit wooden desk using a tablet with soft violet and cream interface elements, surrounded by gentle indoor plants, soft studio lighting, flat vector-inspired storybook aesthetic with high legibility and serene atmosphere." src="assets/images/generated/AV.png"/>
<div class="mt-space-sm px-space-sm py-space-xs flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">6 Langkah Mudah • Bebas Tekanan</span>
<span class="material-symbols-outlined text-primary">auto_stories</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-lg">
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm">
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-space-sm">
<a class="flex items-center gap-space-xs p-space-sm bg-surface-container-lowest rounded-DEFAULT hover:bg-primary-fixed transition-colors" href="#langkah-1">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center shrink-0">1</span>
<span class="font-label-md text-label-md text-on-surface truncate">Pilih Aktivitas</span>
</a>
<a class="flex items-center gap-space-xs p-space-sm bg-surface-container-lowest rounded-DEFAULT hover:bg-primary-fixed transition-colors" href="#langkah-2">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center shrink-0">2</span>
<span class="font-label-md text-label-md text-on-surface truncate">Reading Buddy</span>
</a>
<a class="flex items-center gap-space-xs p-space-sm bg-surface-container-lowest rounded-DEFAULT hover:bg-primary-fixed transition-colors" href="#langkah-3">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center shrink-0">3</span>
<span class="font-label-md text-label-md text-on-surface truncate">Number Explorer</span>
</a>
<a class="flex items-center gap-space-xs p-space-sm bg-surface-container-lowest rounded-DEFAULT hover:bg-primary-fixed transition-colors" href="#langkah-4">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center shrink-0">4</span>
<span class="font-label-md text-label-md text-on-surface truncate">Writing Studio</span>
</a>
<a class="flex items-center gap-space-xs p-space-sm bg-surface-container-lowest rounded-DEFAULT hover:bg-primary-fixed transition-colors" href="#langkah-5">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center shrink-0">5</span>
<span class="font-label-md text-label-md text-on-surface truncate">Aksesibilitas</span>
</a>
<a class="flex items-center gap-space-xs p-space-sm bg-surface-container-lowest rounded-DEFAULT hover:bg-primary-fixed transition-colors" href="#langkah-6">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center justify-center shrink-0">6</span>
<span class="font-label-md text-label-md text-on-surface truncate">Progres Otomatis</span>
</a>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<article class="lg:col-span-6 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md" id="langkah-1">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-12 h-12 rounded-full bg-primary text-on-primary font-headline-md text-headline-md flex items-center justify-center shrink-0">1</span>
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">Langkah Pertama</span>
</div>
<span class="material-symbols-outlined text-primary text-3xl">explore</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Cara Memilih Aktivitas Belajar
          </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
            Buka menu <strong class="text-on-surface">Jelajahi Belajar</strong> di bagian atas layar. Kamu akan melihat tiga studio utama yang dirancang khusus sesuai kebutuhanmu: membaca, berhitung, atau menulis.
          </p>
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-sm">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary mt-1">check_circle</span>
<p class="font-body-md text-body-md text-on-surface"><strong class="text-primary">Untuk Anak:</strong> Pilih gambar studio yang paling ingin kamu coba hari ini. Tidak ada urutan wajib!</p>
</div>
<div class="flex items-start gap-space-sm" data-audience="pendamping">
<span class="material-symbols-outlined text-secondary mt-1">supervisor_account</span>
<p class="font-body-md text-body-md text-on-surface-variant"><strong class="text-secondary">Orang Tua &amp; Guru:</strong> Ajak anak memilih satu aktivitas fokus selama 10–15 menit agar tidak kelelahan secara visual.</p>
</div>
</div>
</div>
</article>
<article class="lg:col-span-6 bg-primary-fixed rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md text-on-primary-fixed" id="langkah-2">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-12 h-12 rounded-full bg-primary text-on-primary font-headline-md text-headline-md flex items-center justify-center shrink-0">2</span>
<span class="font-label-md text-label-md text-on-primary-fixed-variant uppercase tracking-wider">Langkah Kedua</span>
</div>
<span class="material-symbols-outlined text-primary text-3xl">menu_book</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-primary-fixed">
            Cara Menggunakan Reading Buddy
          </h2>
<p class="font-body-lg text-body-lg text-on-primary-fixed-variant">
            Reading Buddy membantu anak disleksia membaca kalimat demi kalimat dengan tenang menggunakan <strong class="text-on-primary-fixed">Penggaris Baca (Line Pacer)</strong> dan suara pemandu.
          </p>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col gap-space-sm text-on-surface">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary mt-1">volume_up</span>
<p class="font-body-md text-body-md">Ketuk ikon <strong class="text-primary">Speaker</strong> untuk mendengarkan kata atau kalimat dibacakan dengan tempo pelan.</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary mt-1">horizontal_rule</span>
<p class="font-body-md text-body-md">Geser sorotan biru lembut ke baris berikutnya saat kamu selesai membaca satu baris.</p>
</div>
</div>
</div>
</article>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<article class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md" id="langkah-3">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-12 h-12 rounded-full bg-secondary text-on-secondary font-headline-md text-headline-md flex items-center justify-center shrink-0">3</span>
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">Langkah Ketiga</span>
</div>
<span class="material-symbols-outlined text-secondary text-3xl">calculate</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
          Cara Menggunakan Number Explorer
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Number Explorer mengubah angka abstrak menjadi balok visual yang bisa disentuh dan dipindahkan, sangat membantu anak dengan diskalkulia.
        </p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md pt-space-xs">
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-2xl">touch_app</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Sentuh &amp; Hitung</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Ketuk setiap balok warna untuk menghitung satu per satu dengan suara yang jelas.</p>
</div>
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-2xl">swap_horiz</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Geser Kelompok</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Pindahkan balok ke kotak penjumlahan atau pengurangan untuk melihat hasilnya langsung.</p>
</div>
</div>
</article>
<article class="lg:col-span-5 bg-tertiary-fixed rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md text-on-tertiary-fixed" id="langkah-4">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-12 h-12 rounded-full bg-tertiary text-on-tertiary font-headline-md text-headline-md flex items-center justify-center shrink-0">4</span>
<span class="font-label-md text-label-md text-on-tertiary-fixed-variant uppercase tracking-wider">Langkah Keempat</span>
</div>
<span class="material-symbols-outlined text-tertiary text-3xl">edit_note</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-tertiary-fixed">
            Cara Menggunakan Writing Studio
          </h2>
<p class="font-body-lg text-body-lg text-on-tertiary-fixed-variant">
            Writing Studio mendukung anak disgrafia menulis tanpa rasa frustrasi menggunakan garis bantu lebar dan fitur dikte suara.
          </p>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col gap-space-sm text-on-surface">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-tertiary mt-1">mic</span>
<p class="font-body-md text-body-md"><strong class="text-tertiary">Suara ke Teks:</strong> Tekan tombol mikrofon jika tanganmu lelah mengetik atau menulis.</p>
</div>
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-tertiary mt-1">format_line_spacing</span>
<p class="font-body-md text-body-md"><strong class="text-tertiary">Garis Bantu:</strong> Gunakan garis horizontal lembut untuk menjaga ukuran huruf tetap rapi.</p>
</div>
</div>
</article>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-lg" id="langkah-5">
<div class="bg-surface-container rounded-xl p-space-lg lg:p-space-xl shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-5">
<img class="w-full h-64 object-cover rounded-lg shadow-sm" data-alt="Minimalist, calming illustration of accessibility controls floating gently over a soft lavender and warm cream background, showing large readable typography cards, a contrast toggle, and a friendly speaker icon, clean editorial style." src="assets/images/generated/AW.png"/>
</div>
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-12 h-12 rounded-full bg-primary text-on-primary font-headline-md text-headline-md flex items-center justify-center shrink-0">5</span>
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">Langkah Kelima</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
          Cara Menyesuaikan Pengaturan Aksesibilitas
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Setiap anak memiliki kenyamanan mata yang berbeda. Kamu bisa mengubah tampilan kapan saja melalui bilah <strong class="text-on-surface">Bantuan Membaca</strong> di bagian atas layar:
        </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
<div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-headline-sm text-headline-sm text-primary">A- / A+</span>
<span class="font-body-md text-body-md text-on-surface-variant">Perbesar atau perkecil ukuran huruf agar mudah dibaca.</span>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-headline-sm text-headline-sm text-primary">Huruf Disleksia</span>
<span class="font-body-md text-body-md text-on-surface-variant">Aktifkan jarak huruf yang lebih lega agar tidak tertukar.</span>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-headline-sm text-headline-sm text-primary">Kontras Nyaman</span>
<span class="font-body-md text-body-md text-on-surface-variant">Ubah warna latar ke mode yang paling menenangkan matamu.</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-lg pb-space-xl" id="langkah-6">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-8 flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-12 h-12 rounded-full bg-primary text-on-primary font-headline-md text-headline-md flex items-center justify-center shrink-0">6</span>
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">Langkah Keenam</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
          Bagaimana Progres Belajar Disimpan Secara Otomatis
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Kamu tidak perlu menekan tombol simpan. Setiap kali kamu menyelesaikan satu bacaan, menghitung balok, atau menulis kalimat, <strong class="text-on-surface">LEARNOVA langsung menyimpan progresmu</strong> secara otomatis.
        </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<div class="flex items-center gap-space-xs px-space-md py-space-sm bg-tertiary-fixed text-on-tertiary-fixed rounded-full">
<span class="text-lg"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span>
<span class="font-label-md text-label-md">Bintang Belajar Bertambah Otomatis</span>
</div>
<div class="flex items-center gap-space-xs px-space-md py-space-sm bg-secondary-fixed text-on-secondary-fixed rounded-full">
<span class="material-symbols-outlined text-lg">cloud_done</span>
<span class="font-label-md text-label-md">Aman di Perjalanan Belajar</span>
</div>
</div>
</div>
<div class="lg:col-span-4 flex flex-col items-center justify-center bg-surface-container-low rounded-xl p-space-lg text-center gap-space-sm">
<div class="w-20 h-20 rounded-full bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">verified</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Siap Mulai Belajar?</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
          Semua langkah sudah jelas. Ayo pilih aktivitas pertamamu!
        </p>
<a class="mt-space-xs px-space-lg py-space-sm bg-primary text-on-primary font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary-container transition-colors" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">
          Jelajahi Belajar
        </a>
</div>
</div>
</section>
</div>
<script>
  function setGuideAudience(role) {
    const buttons = {
      semua: document.getElementById('btn-role-semua'),
      anak: document.getElementById('btn-role-anak'),
      pendamping: document.getElementById('btn-role-pendamping')
    };

    Object.keys(buttons).forEach(key => {
      if (!buttons[key]) return;
      if (key === role) {
        buttons[key].className = 'px-space-md py-space-sm bg-primary text-on-primary font-label-lg text-label-lg rounded-full shadow-sm transition-transform active:scale-95 cursor-pointer';
      } else {
        buttons[key].className = 'px-space-md py-space-sm bg-surface-container text-on-surface font-label-lg text-label-lg rounded-full hover:bg-surface-container-high transition-colors cursor-pointer';
      }
    });

    const pendampingNotes = document.querySelectorAll('[data-audience="pendamping"]');
    pendampingNotes.forEach(el => {
      if (role === 'anak') {
        el.classList.add('hidden');
      } else {
        el.classList.remove('hidden');
      }
    });
  }

  function toggleAudioGuide(btn) {
    const label = btn.querySelector('span:last-child');
    if (label.textContent === 'Dengarkan Ringkasan') {
      label.textContent = 'Dengarkan Ringkasan';
      btn.classList.remove('bg-tertiary-fixed', 'text-on-tertiary-fixed');
      btn.classList.add('bg-primary', 'text-on-primary');
    } else {
      label.textContent = 'Dengarkan Ringkasan';
      btn.classList.remove('bg-primary', 'text-on-primary');
      btn.classList.add('bg-tertiary-fixed', 'text-on-tertiary-fixed');
    }
  }
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>