<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/panduan-orang-tua-guru.css">
</head><body data-page="panduan-orang-tua-guru" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="panduan-orang-tua-guru"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="px-space-md py-space-xs bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm rounded-full uppercase tracking-wider">Panduan Orang Tua &amp; Pendidik</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">01 / Ruang Pendamping</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight">Belajar Bersama Anak</h1>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-2xl">
          Setiap anak memproses informasi dengan cara yang unik. Panduan ini dirancang untuk membantu Anda mendampingi anak usia 7–12 tahun dengan penuh ketenangan, empati, dan kepercayaan diri.
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<a class="px-space-lg py-space-sm bg-primary-container text-on-primary-container font-label-lg text-label-lg rounded-full shadow-sm hover:bg-primary transition-all active:translate-y-0.5 flex items-center gap-space-xs" href="#memahami-preferensi">
<span>Mulai Membaca</span>
<span class="material-symbols-outlined text-lg">arrow_downward</span>
</a>
<button class="px-space-lg py-space-sm bg-surface-container-low text-on-surface font-label-lg text-label-lg rounded-full hover:bg-surface-container transition-all flex items-center gap-space-xs" id="btn-read-intro" type="button">
<span class="material-symbols-outlined text-primary">volume_up</span>
<span>Dengarkan Ringkasan</span>
</button>
</div>
</div>
<div class="lg:col-span-5 relative">
<div class="rounded-xl overflow-hidden shadow-md bg-surface-container-low relative">
<img class="w-full h-80 lg:h-96 object-cover" data-alt="A warm, sunlit home study workshop where a parent and a 9-year-old child sit side by side at a wooden desk, smiling calmly while looking at a tablet with soft pastel educational graphics. The room has soft cream walls, indoor plants, natural morning light, and soft lilac and warm cream accents, conveying trust, patience, and gentle focus." src="assets/images/generated/E.png"/>
<div class="p-space-md bg-surface-container-lowest/95 backdrop-blur-md">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">favorite</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Pendekatan Tanpa Tekanan</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">Fokus pada proses, bukan sekadar kecepatan</p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="bg-tertiary-fixed/60 rounded-lg p-space-md lg:p-space-lg flex flex-col md:flex-row items-start md:items-center gap-space-md shadow-sm">
<div class="w-12 h-12 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">info</span>
</div>
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-on-tertiary-fixed-variant uppercase tracking-wider font-bold">Catatan Penting &amp; Batasan Edukatif</span>
<p class="font-body-lg text-body-lg text-on-tertiary-fixed font-medium">
          LEARNOVA merupakan platform pembelajaran pendamping dan bukan alat diagnosis atau pengganti konsultasi profesional.
        </p>
</div>
</div>
</section>
<section class="w-full bg-surface-container-low py-space-xl" id="memahami-preferensi">
<div class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">02 / Memahami Keunikan Anak</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Memahami Preferensi Belajar yang Berbeda</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
            Kesulitan membaca, berhitung, atau menulis bukanlah tanda kurangnya kecerdasan. Kenali bagaimana cara kerja otak anak dan bagaimana LEARNOVA menyesuaikan diri.
          </p>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-lowest p-1.5 rounded-full shadow-sm self-start">
<button class="pref-tab px-space-md py-space-xs rounded-full font-label-md text-label-md bg-primary-container text-on-primary-container transition-all" data-filter="all" type="button">Semua</button>
<button class="pref-tab px-space-md py-space-xs rounded-full font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="disleksia" type="button">Disleksia</button>
<button class="pref-tab px-space-md py-space-xs rounded-full font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="diskalkulia" type="button">Diskalkulia</button>
<button class="pref-tab px-space-md py-space-xs rounded-full font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="disgrafia" type="button">Disgrafia</button>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg">
<article class="pref-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md transition-transform hover:-translate-y-1" data-category="disleksia">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-2xl">menu_book</span>
</div>
<span class="px-space-sm py-1 bg-surface-container text-on-surface-variant font-label-sm text-label-sm rounded-full">Membaca &amp; Fonik</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface mb-space-xs">Disleksia</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Anak mungkin melihat huruf seolah bergerak, tertukar (seperti “b” dan “d”), atau membutuhkan waktu lebih lama untuk menghubungkan huruf dengan bunyinya.
              </p>
</div>
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary font-bold">Dukungan di LEARNOVA:</span>
<ul class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-lg mt-1 shrink-0">check_circle</span>
<span>Huruf ramah disleksia dengan jarak antar-kata lega.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-lg mt-1 shrink-0">check_circle</span>
<span>Penggaris baca (Line Pacer) dan audio baca nyaring.</span>
</li>
</ul>
</div>
</div>
<div class="pt-space-xs flex items-center justify-between text-primary font-label-md text-label-md">
<span>Modul Terkait: Reading Buddy</span>
<span class="material-symbols-outlined">arrow_forward</span>
</div>
</article>
<article class="pref-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md transition-transform hover:-translate-y-1" data-category="diskalkulia">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-2xl">calculate</span>
</div>
<span class="px-space-sm py-1 bg-surface-container text-on-surface-variant font-label-sm text-label-sm rounded-full">Angka &amp; Logika</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface mb-space-xs">Diskalkulia</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Anak mungkin kesulitan memahami konsep jumlah abstrak, urutan angka, membaca jam, atau mengingat fakta penjumlahan sederhana tanpa bantuan visual.
              </p>
</div>
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-secondary font-bold">Dukungan di LEARNOVA:</span>
<ul class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-lg mt-1 shrink-0">check_circle</span>
<span>Balok visual konkret yang bisa digeser dan dihitung.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-lg mt-1 shrink-0">check_circle</span>
<span>Tanpa batas waktu (timer) agar anak tidak panik.</span>
</li>
</ul>
</div>
</div>
<div class="pt-space-xs flex items-center justify-between text-secondary font-label-md text-label-md">
<span>Modul Terkait: Number Explorer</span>
<span class="material-symbols-outlined">arrow_forward</span>
</div>
</article>
<article class="pref-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md transition-transform hover:-translate-y-1" data-category="disgrafia">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-2xl">edit_note</span>
</div>
<span class="px-space-sm py-1 bg-surface-container text-on-surface-variant font-label-sm text-label-sm rounded-full">Menulis &amp; Motorik</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface mb-space-xs">Disgrafia</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
                Anak memiliki ide yang cemerlang di kepalanya, namun tangan terasa cepat lelah saat menulis, tulisan tidak beraturan, atau kesulitan menuangkan pikiran ke kertas.
              </p>
</div>
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-tertiary font-bold">Dukungan di LEARNOVA:</span>
<ul class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-tertiary text-lg mt-1 shrink-0">check_circle</span>
<span>Fitur Ubah Suara ke Teks (Speech-to-Text) terintegrasi.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-tertiary text-lg mt-1 shrink-0">check_circle</span>
<span>Garis panduan menulis lebar dengan kontras lembut.</span>
</li>
</ul>
</div>
</div>
<div class="pt-space-xs flex items-center justify-between text-tertiary font-label-md text-label-md">
<span>Modul Terkait: Writing Studio</span>
<span class="material-symbols-outlined">arrow_forward</span>
</div>
</article>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<div class="lg:col-span-5 flex flex-col gap-space-md">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">03 / Peran Pendamping</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Cara Mendampingi Anak Saat Beraktivitas</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Kehadiran Anda sebagai “rekan belajar” jauh lebih berarti daripada menjadi pengawas yang mengoreksi setiap kesalahan.
        </p>
<div class="rounded-xl overflow-hidden shadow-sm bg-surface-container">
<img class="w-full h-64 object-cover" data-alt="A calm elementary school teacher sitting beside a young student in a quiet, well-lit studio classroom, pointing gently at a colorful tactile number block activity on a tablet. Soft lilac and warm cream color palette, encouraging atmosphere, natural daylight." src="assets/images/generated/F.png"/>
</div>
</div>
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed font-headline-sm text-headline-sm flex items-center justify-center shrink-0 font-bold">1</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Biarkan Anak Memegang Kendali</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Biarkan anak memilih warna latar (Overlay) atau ukuran huruf yang paling nyaman untuk matanya sendiri. Rasa memiliki kendali akan menurunkan kecemasan belajar.
            </p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-secondary-fixed text-on-secondary-fixed font-headline-sm text-headline-sm flex items-center justify-center shrink-0 font-bold">2</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Gunakan Aturan 15–20 Menit</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Sesi singkat yang konsisten jauh lebih efektif daripada belajar berjam-jam. Jika anak mulai terlihat lelah atau frustrasi, ajaklah beristirahat sejenak untuk minum atau meregangkan badan.
            </p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-headline-sm text-headline-sm flex items-center justify-center shrink-0 font-bold">3</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Tunggu Sebelum Membantu</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Berikan jeda 5–10 detik saat anak berpikir. Alih-alih langsung memberi jawaban, tanyakan: <em>“Mau coba pencet tombol suara dulu, atau kita hitung pakai baloknya?”</em>
</p>
</div>
</div>
</div>
</div>
</section>
<section class="w-full bg-surface-container py-space-xl">
<div class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin flex flex-col gap-space-lg">
<div class="max-w-2xl flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">04 / Komunikasi Positif</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Cara Memberikan Umpan Balik Suportif</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Pujian yang tepat membangun <em>growth mindset</em>—membantu anak percaya bahwa kemampuan mereka bisa terus bertumbuh.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-error-container text-on-error-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined">chat_bubble_outline</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Hindari Fokus pada Kesalahan</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="p-space-md bg-error-container/30 rounded-lg">
<p class="font-body-md text-body-md text-on-surface">“Kok ini masih salah lagi sih? Tadi kan sudah dikasih tahu.”</p>
</div>
<div class="p-space-md bg-error-container/30 rounded-lg">
<p class="font-body-md text-body-md text-on-surface">“Ayo lebih cepat, nanti ketinggalan sama teman-teman.”</p>
</div>
<div class="p-space-md bg-error-container/30 rounded-lg">
<p class="font-body-md text-body-md text-on-surface">“Wah, kamu pintar banget!” <span class="text-on-surface-variant text-label-sm block mt-1">(Terlalu umum, membuat anak takut gagal di tantangan berikutnya)</span></p>
</div>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Apresiasi Usaha &amp; Strategi</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="p-space-md bg-primary-fixed/40 rounded-lg">
<p class="font-body-md text-body-md text-on-surface">“Ibu lihat kamu teliti sekali mengecek satu per satu hurufnya tadi. Keren!”</p>
</div>
<div class="p-space-md bg-primary-fixed/40 rounded-lg">
<p class="font-body-md text-body-md text-on-surface">“Tidak apa-apa pelan-pelan, yang penting kamu paham langkahnya.”</p>
</div>
<div class="p-space-md bg-primary-fixed/40 rounded-lg">
<p class="font-body-md text-body-md text-on-surface">“Cara kamu memakai balok warna tadi membantu banget, ya! Mau coba satu soal lagi?”</p>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<div class="lg:col-span-6 bg-surface-container-low rounded-xl p-space-lg lg:p-space-xl flex flex-col justify-between gap-space-lg">
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">05 / Ruang Tenang</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Menciptakan Lingkungan Belajar yang Nyaman</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Anak dengan perbedaan belajar sering kali lebih sensitif terhadap gangguan suara dan visual.
          </p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="bg-surface-container-lowest p-space-md rounded-lg flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-primary text-2xl">wb_sunny</span>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">Cahaya Lembut</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Hindari pantulan layar yang menyilaukan. Gunakan mode kontras nyaman di LEARNOVA.</p>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-2xl">volume_off</span>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">Minim Distraksi</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Matikan notifikasi TV atau ponsel lain di sekitar meja belajar.</p>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-tertiary text-2xl">chair</span>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">Posisi Duduk Rileks</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Pastikan kaki anak menapak nyaman dan layar sejajar dengan pandangan mata.</p>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-primary text-2xl">headphones</span>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">Gunakan Earphone</h4>
<p class="font-body-md text-body-md text-on-surface-variant">Membantu anak fokus mendengarkan instruksi suara tanpa terganggu suara luar.</p>
</div>
</div>
</div>
<div class="lg:col-span-6 bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col justify-between gap-space-lg">
<div class="flex flex-col gap-space-sm">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">06 / Membaca Perkembangan</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Cara Memaknai Progres Belajar Anak</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Di LEARNOVA, kami tidak menggunakan sistem peringkat atau nilai angka yang kaku. Progres diukur dari konsistensi dan keberanian mencoba.
          </p>
</div>
<div class="bg-surface-container-low rounded-lg p-space-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="text-2xl"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span>
<div>
<p class="font-label-lg text-label-lg text-on-surface font-bold">Bintang Belajar &amp; Lencana</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">Simbol usaha yang konsisten, bukan kompetisi</p>
</div>
</div>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface">Keberanian Mencoba Tantangan Baru</span>
<span class="text-primary font-bold">Bertumbuh</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary-container rounded-full w-4/5"></div>
</div>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface">Kenyamanan Menggunakan Alat Bantu</span>
<span class="text-secondary font-bold">Mandiri</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-secondary rounded-full w-3/4"></div>
</div>
</div>
</div>
<div class="flex items-center justify-between gap-space-md pt-space-xs">
<p class="font-body-md text-body-md text-on-surface-variant">
            Pantau catatan perkembangan mingguan di halaman Perjalanan Belajar.
          </p>
<a class="px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full hover:bg-secondary-container transition-colors shrink-0" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">
            Lihat Progres
          </a>
</div>
</div>
</div>
</section>
</div>
<script>
  (function () {
    const tabs = document.querySelectorAll('.pref-tab');
    const cards = document.querySelectorAll('.pref-card');

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const filter = tab.getAttribute('data-filter');

        tabs.forEach((t) => {
          t.classList.remove('bg-primary-container', 'text-on-primary-container');
          t.classList.add('text-on-surface-variant');
        });
        tab.classList.add('bg-primary-container', 'text-on-primary-container');
        tab.classList.remove('text-on-surface-variant');

        cards.forEach((card) => {
          if (filter === 'all' || card.getAttribute('data-category') === filter) {
            card.classList.remove('hidden');
          } else {
            card.classList.add('hidden');
          }
        });
      });
    });

    const readBtn = document.getElementById('btn-read-intro');
    if (readBtn && 'speechSynthesis' in window) {
      readBtn.addEventListener('click', () => {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(
          'Belajar Bersama Anak. Setiap anak memproses informasi dengan cara yang unik. Panduan ini dirancang untuk membantu Anda mendampingi anak usia 7 hingga 12 tahun dengan penuh ketenangan, empati, dan kepercayaan diri.'
        );
        utterance.lang = 'id-ID';
        utterance.rate = (localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : 0.92);
        window.speechSynthesis.speak(utterance);
      });
    }
  })();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>