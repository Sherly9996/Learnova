<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/pages/tentang.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/tentang-learnova.css">
<link rel="stylesheet" href="assets/css/pages/learnova-targeted-media-footer-fix.css?v=20261201-img"></head><body data-page="tentang-learnova" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="tentang-learnova"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin pt-space-xl pb-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="px-space-md py-space-xs bg-primary-fixed text-on-primary-fixed font-label-md text-label-md rounded-full">
            01 / TENTANG LEARNOVA
          </span>
<span class="font-label-md text-label-md text-on-surface-variant">
            Learning Beyond Limits
          </span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight">
          Belajar dengan Cara yang Lebih Inklusif
        </h1>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-2xl">
          Setiap anak memproses dunia dengan ritme dan warna yang unik. LEARNOVA hadir sebagai ruang belajar yang tenang, hangat, dan bebas stigma bagi anak usia 7–12 tahun dengan disleksia, diskalkulia, maupun disgrafia.
        </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs px-space-lg py-space-sm bg-primary text-on-primary font-label-lg text-label-lg rounded-full shadow-md hover:bg-primary-container transition-all active:translate-y-0.5" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">
<span>Jelajahi Ruang Belajar</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-lg py-space-sm bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg rounded-full hover:bg-secondary-container transition-all" data-path="panduan" href="panduan-belajar.php">
<span class="material-symbols-outlined text-xl">menu_book</span>
<span>Panduan Orang Tua</span>
</a>
</div>
</div>
<div class="lg:col-span-5 relative">
<div class="about-hero-media relative z-0 rounded-xl overflow-hidden shadow-xl bg-surface-container-low">
<img alt="Anak belajar dengan tenang di ruang belajar inklusif LEARNOVA" class="w-full h-96 object-cover" data-alt="A warm, sunlit editorial illustration of a calm studio workshop where a young child aged 9 is happily reading and exploring tactile wooden letter blocks and soft lilac tablets on a warm cream desk. Soft natural morning light, gentle pastel lavender and warm cream color palette, peaceful atmosphere, no clutter, soft editorial minimalism style." src="./assets/images/learnova-media/about-hero.png?v=20261202-hero" onerror="if(!this.dataset.pathTry){this.dataset.pathTry='1';this.src='../assets/images/learnova-media/about-hero.png?v=20261202-hero';}else if(this.dataset.pathTry==='1'){this.dataset.pathTry='2';this.src='/learnova/assets/images/learnova-media/about-hero.png?v=20261202-hero';}else if(this.dataset.pathTry==='2'){this.dataset.pathTry='3';this.src='/assets/images/learnova-media/about-hero.png?v=20261202-hero';}else{this.onerror=null;}" loading="eager" decoding="async" fetchpriority="high"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/30 via-transparent to-transparent"></div>
</div>
<div class="about-mission-card relative z-10 -mt-10 ml-space-md mr-space-md bg-surface-container-lowest p-space-md rounded-lg shadow-lg flex items-center gap-space-md">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
</div>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface font-bold truncate">Misi Kami: Learning Beyond Limits</p>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">Membuka potensi setiap anak tanpa batasan metode konvensional.</p>
</div>
</div>
</div>
</div>
</section>
<section class="w-full bg-surface-container-low py-space-xl mt-space-lg">
<div class="max-w-7xl mx-auto px-gutter-mobile lg:px-margin flex flex-col gap-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-end">
<div class="lg:col-span-7 flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">02 / MENGAPA USIA 7–12 TAHUN</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Mengapa Pembelajaran Inklusif Sangat Penting di Usia Emas Sekolah Dasar?
          </h2>
</div>
<div class="lg:col-span-5">
<p class="font-body-lg text-body-lg text-on-surface-variant">
            Usia 7 hingga 12 tahun adalah fase krusial pembentukan rasa percaya diri akademik. Ketika metode belajar tidak sesuai dengan cara kerja otak anak, mereka sering kali merasa "tertinggal"—padahal mereka hanya membutuhkan jembatan yang tepat.
          </p>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
<div class="flex flex-col gap-space-sm">
<div class="w-14 h-14 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-3xl">visibility</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Ramah Disleksia</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Huruf yang terasa menari atau sulit dibedakan menjadi lebih tenang dengan tipografi ramah disleksia, penggaris baca (line pacer), dan dukungan audio nyaring.
            </p>
</div>
<div class="bg-surface-container p-space-sm rounded-DEFAULT flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Fokus Utama</span>
<span class="font-label-md text-label-md text-primary">Kejelasan Visual &amp; Fonik</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
<div class="flex flex-col gap-space-sm">
<div class="w-14 h-14 rounded-lg bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-3xl">calculate</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Ramah Diskalkulia</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Angka abstrak diubah menjadi balok visual yang dapat disentuh dan digeser, membantu anak memahami konsep jumlah dan logika matematika secara nyata.
            </p>
</div>
<div class="bg-surface-container p-space-sm rounded-DEFAULT flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Fokus Utama</span>
<span class="font-label-md text-label-md text-tertiary">Visualisasi Konkret</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
<div class="flex flex-col gap-space-sm">
<div class="w-14 h-14 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-3xl">edit_note</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Ramah Disgrafia</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Menulis tanpa rasa lelah berlebih. Dilengkapi garis bantu kontras lembut, ruang ketik luas, serta fitur suara-ke-teks agar ide cemerlang anak tetap mengalir.
            </p>
</div>
<div class="bg-surface-container p-space-sm rounded-DEFAULT flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Fokus Utama</span>
<span class="font-label-md text-label-md text-secondary">Ekspresi Tanpa Hambatan</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-xl">
<div class="bg-surface-container rounded-xl p-space-lg lg:p-space-xl grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-5 flex flex-col gap-space-md">
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">03 / FILOSOFI BELAJAR</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
          Tanpa Tekanan Waktu. Bebas Stigma.
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Di LEARNOVA, tidak ada jam berdetak yang memicu kecemasan, dan tidak ada tanda silang merah yang mengecilkan hati. Kami merayakan setiap langkah kecil sebagai kemajuan nyata.
        </p>
<div class="flex flex-col gap-space-sm pt-space-xs" id="philosophy-tabs">
<button class="philosophy-btn text-left p-space-md rounded-lg bg-surface-container-lowest shadow-sm flex items-center gap-space-md transition-all" data-philosophy="tempo" type="button">
<span class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-xl">hourglass_disabled</span>
</span>
<div class="min-w-0">
<p class="font-label-lg text-label-lg text-on-surface">Ritme Sendiri (Self-Paced)</p>
<p class="font-body-md text-body-md text-on-surface-variant">Anak bebas mengulang dan bereksplorasi tanpa batas waktu.</p>
</div>
</button>
<button class="philosophy-btn text-left p-space-md rounded-lg bg-surface-container-low flex items-center gap-space-md transition-all hover:bg-surface-container-lowest" data-philosophy="stigma" type="button">
<span class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-xl">favorite</span>
</span>
<div class="min-w-0">
<p class="font-label-lg text-label-lg text-on-surface">Umpan Balik Penuh Empati</p>
<p class="font-body-md text-body-md text-on-surface-variant">Kesalahan adalah bagian alami dari proses menemukan cara terbaik.</p>
</div>
</button>
</div>
</div>
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Prinsip Ruang Tenang</span>
<span class="px-space-sm py-space-xs bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm rounded-full">
              100% Bebas Timer
            </span>
</div>
<div class="w-full py-space-md flex items-center justify-center bg-surface-container-low rounded-lg">
<svg aria-label="Ilustrasi ritme belajar yang tenang dan bertahap" class="w-full max-w-md h-28 text-primary" fill="none" viewbox="0 0 400 120" xmlns="http://www.w3.org/2000/svg">
<path d="M20 95 C 80 95, 100 55, 160 60 C 220 65, 250 30, 310 35 C 345 38, 365 20, 380 20" stroke="currentColor" stroke-linecap="round" stroke-width="5"></path>
<circle cx="20" cy="95" fill="currentColor" r="7"></circle>
<circle cx="160" cy="60" fill="currentColor" r="7"></circle>
<circle cx="310" cy="35" fill="currentColor" r="7"></circle>
<circle class="text-tertiary" cx="380" cy="20" fill="currentColor" r="9"></circle>
</svg>
</div>
<p class="font-body-lg text-body-lg text-on-surface italic" id="philosophy-quote">
            "Ketika tekanan waktu dihilangkan, anak-anak tidak lagi sekadar menghafal untuk bertahan—mereka mulai memahami untuk bertumbuh."
          </p>
</div>
</div>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-lg">
<div class="flex flex-col gap-space-sm mb-space-lg">
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">04 / FITUR UTAMA PLATFORM</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
        Tiga Studio Belajar Multisensori
      </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
        Dirancang khusus untuk mendampingi kebutuhan membaca, berhitung, dan menulis dengan pendekatan yang menyenangkan.
      </p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg">
<a class="group bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all flex flex-col" data-path="reading-buddy" href="reading-buddy-pengenalan.php">
<div class="h-52 w-full overflow-hidden bg-primary-fixed">
<img alt="Reading Buddy LEARNOVA" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A calm, inviting digital reading interface illustration on a tablet showing large dyslexia-friendly typography, a soft muted blue reading ruler highlighting one line of text, and friendly audio speaker icons. Warm cream and soft lilac palette, editorial minimalism." src="assets/images/learnova-media/about-reading-buddy.png?v=20261201-fix"/>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase">Untuk Disleksia &amp; Membaca</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Reading Buddy</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Teman membaca interaktif dengan penggaris fokus (line pacer), pemecah suku kata, dan suara bacaan nyaring yang lembut.
            </p>
</div>
<div class="flex items-center gap-space-xs text-primary font-label-md text-label-md pt-space-sm">
<span>Coba Reading Buddy</span>
<span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
</div>
</div>
</a>
<a class="group bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all flex flex-col" data-path="number-explorer" href="number-explorer-pengenalan.php">
<div class="h-52 w-full overflow-hidden bg-tertiary-fixed">
<img alt="Number Explorer LEARNOVA" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A tactile visual math workspace showing colorful pastel wooden counting blocks, number lines, and gentle geometric shapes arranged neatly on a warm cream background. Designed for children with dyscalculia, calm and inviting studio aesthetic." src="assets/images/learnova-media/about-number-explorer.png?v=20261201-fix"/>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-tertiary uppercase">Untuk Diskalkulia &amp; Berhitung</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Number Explorer</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Eksplorasi angka menggunakan balok visual interaktif, garis bilangan, dan langkah bertahap tanpa hafalan yang membingungkan.
            </p>
</div>
<div class="flex items-center gap-space-xs text-tertiary font-label-md text-label-md pt-space-sm">
<span>Coba Number Explorer</span>
<span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
</div>
</div>
</a>
<a class="group bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all flex flex-col" data-path="writing-studio" href="writing-studio-ayo-menulis.php">
<div class="h-52 w-full overflow-hidden bg-secondary-fixed">
<img alt="Writing Studio LEARNOVA" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="A calm digital writing studio for children with dysgraphia, featuring wide horizontal guide lines on warm cream paper, a friendly microphone icon for speech-to-text, and soft lilac accents. Clean, spacious, encouraging visual style." src="assets/images/learnova-media/about-writing-studio.png?v=20261201-fix"/>
</div>
<div class="p-space-lg flex flex-col gap-space-sm flex-1 justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-secondary uppercase">Untuk Disgrafia &amp; Menulis</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Writing Studio</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Ruang menulis dengan garis bantu ergonomis, dikte suara-ke-teks, dan penyusun kalimat visual agar anak bebas bercerita.
            </p>
</div>
<div class="flex items-center gap-space-xs text-secondary font-label-md text-label-md pt-space-sm">
<span>Coba Writing Studio</span>
<span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
</div>
</div>
</a>
</div>
</section>
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-xl">
<div class="bg-surface-container-high rounded-xl p-space-lg lg:p-space-xl flex flex-col md:flex-row items-start md:items-center gap-space-lg">
<div class="w-14 h-14 rounded-full bg-surface-container-lowest text-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-3xl">verified_user</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">
          Disclaimer Edukatif Resmi LEARNOVA
        </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
          LEARNOVA adalah platform pembelajaran pendamping berbasis pendekatan multisensori yang dirancang untuk mendukung kenyamanan belajar anak. Platform ini <strong>bukan merupakan alat diagnosis medis atau klinis</strong>, dan tidak menggantikan peran psikolog anak, terapis wicara, maupun tenaga profesional pendidikan khusus. Jika Anda memiliki kekhawatiran terkait perkembangan belajar anak, kami menganjurkan untuk berkonsultasi dengan tenaga ahli terkait.
        </p>
</div>
</div>
</section>
</div>
<script>
  (function () {
    const buttons = document.querySelectorAll('.philosophy-btn');
    const quoteEl = document.getElementById('philosophy-quote');
    const quotes = {
      tempo: '"Ketika tekanan waktu dihilangkan, anak-anak tidak lagi sekadar menghafal untuk bertahan—mereka mulai memahami untuk bertumbuh."',
      stigma: '"Tidak ada cara yang salah untuk belajar. Setiap anak berhak mendapatkan ruang yang menghargai usaha mereka dengan penuh empati."'
    };

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        buttons.forEach((b) => {
          b.classList.remove('bg-surface-container-lowest', 'shadow-sm');
          b.classList.add('bg-surface-container-low');
        });
        btn.classList.remove('bg-surface-container-low');
        btn.classList.add('bg-surface-container-lowest', 'shadow-sm');
        const key = btn.getAttribute('data-philosophy');
        if (quotes[key] && quoteEl) {
          quoteEl.textContent = quotes[key];
        }
      });
    });
  })();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>