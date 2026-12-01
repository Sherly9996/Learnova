<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php require_once __DIR__ . '/includes/student-auth.php'; require_student(); ?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/hasil-reading-buddy.css">
<link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="hasil-reading-buddy" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="hasil-reading-buddy"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a aria-current="page" class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full learnova-nav-active" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id'])): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold" data-learner-stars>0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-6xl mx-auto px-gutter-mobile lg:px-margin pt-space-lg pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<div class="lg:col-span-7 bg-surface-container-lowest rounded-xl shadow-md p-space-lg lg:p-space-xl flex flex-col justify-between relative overflow-hidden">
<div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-primary-fixed/40 blur-2xl pointer-events-none"></div>
<div class="flex flex-col gap-space-md relative z-10">
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<div class="inline-flex items-center gap-space-xs bg-primary-fixed text-on-primary-fixed px-space-md py-space-xs rounded-full">
<span class="material-symbols-outlined text-primary text-xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span class="font-label-md text-label-md font-bold tracking-wide uppercase">Reading Buddy • Cerita Kiki</span>
</div>
<button aria-label="Dengarkan pesan penyemangat" class="inline-flex items-center gap-space-xs bg-surface-container text-primary hover:bg-primary-fixed px-space-md py-space-xs rounded-full transition-colors cursor-pointer" id="tts-praise-btn" type="button">
<span class="material-symbols-outlined text-lg">volume_up</span>
<span class="font-label-md text-label-md">Dengarkan Pesan</span>
</button>
</div>
<h2 class="font-display-lg text-display-lg text-on-surface mt-space-xs">
            Aktivitas Membaca Selesai!
          </h2>
<p class="font-body-xl text-body-xl text-on-surface-variant max-w-xl" id="praise-text">
            Hebat sekali! Kamu membaca dengan teliti dan memahami cerita Kiki dengan sangat baik.
          </p>
</div>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xl relative z-10">
<a class="inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg px-space-lg py-space-md rounded-full shadow-md transition-transform active:translate-y-0.5" data-path="number-explorer" href="number-explorer-pengenalan.php">
<span>Pelajari Aktivitas Berikutnya</span>
<span class="material-symbols-outlined text-xl">arrow_forward</span>
</a>
<a class="inline-flex items-center justify-center gap-space-xs bg-secondary-fixed hover:bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg px-space-lg py-space-md rounded-full transition-colors" data-path="reading-buddy" href="reading-buddy-pengenalan.php">
<span class="material-symbols-outlined text-xl">replay</span>
<span>Ulangi Membaca</span>
</a>
<a class="inline-flex items-center justify-center gap-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg px-space-md py-space-md rounded-full transition-colors" data-path="beranda" href="index.php">
<span>Kembali ke Learning Hub</span>
</a>
</div>
</div>
<div class="lg:col-span-5 flex flex-col gap-space-lg">
<div class="bg-tertiary-fixed text-on-tertiary-fixed rounded-xl p-space-lg shadow-sm flex items-center justify-between gap-space-md relative overflow-hidden">
<div class="flex flex-col gap-space-xs relative z-10">
<span class="font-label-md text-label-md uppercase tracking-wider text-on-tertiary-fixed-variant">Bintang Diperoleh</span>
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-on-tertiary-fixed">+<span id="star-counter">2</span></span>
<span class="font-headline-sm text-headline-sm text-on-tertiary-fixed-variant">Bintang</span>
</div>
<span class="font-body-md text-body-md text-on-tertiary-fixed-variant">Ditambahkan ke koleksimu</span>
</div>
<div class="w-20 h-20 rounded-full bg-surface-container-lowest/70 flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-tertiary text-5xl" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-lg shadow-sm flex items-center justify-between gap-space-md flex-1">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">Jawaban Benar</span>
<span class="font-headline-lg text-headline-lg text-on-surface" id="reading-result-score">3 dari 3 pertanyaan</span>
<span class="font-body-md text-body-md text-on-surface-variant">Pemahaman bacaan sangat baik</span>
</div>
<div class="relative w-24 h-24 shrink-0 flex items-center justify-center">
<svg aria-hidden="true" class="w-24 h-24 -rotate-90 text-primary" viewbox="0 0 100 100">
<circle cx="50" cy="50" fill="none" r="40" stroke="currentColor" stroke-opacity="0.15" stroke-width="10"></circle>
<circle cx="50" cy="50" fill="none" r="40" stroke="currentColor" stroke-dasharray="251.2" stroke-dashoffset="0" stroke-linecap="round" stroke-width="10"></circle>
</svg>
<span class="absolute font-headline-sm text-headline-sm text-primary font-bold">100%</span>
</div>
</div>
</div>
</div>
</section>
<section class="w-full max-w-6xl mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<div class="lg:col-span-5 bg-surface-container rounded-xl p-space-lg flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-2xl">auto_stories</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Ringkasan Belajar</h3>
</div>
<div class="flex flex-col gap-space-sm">
<div class="bg-surface-container-lowest rounded-lg p-space-md flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings: 'FILL' 1;">task_alt</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Pemahaman Cerita</span>
<span class="font-body-md text-body-md text-on-surface-variant">Menjawab 3 dari 3 pertanyaan tentang alur cerita Kiki dengan tepat.</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings: 'FILL' 1;">visibility</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Fokus Membaca</span>
<span class="font-body-md text-body-md text-on-surface-variant">Membaca seluruh cerita dengan tenang menggunakan bantuan garis baca.</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings: 'FILL' 1;">psychology</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Keterampilan Baru</span>
<span class="font-body-md text-body-md text-on-surface-variant">Mengenali emosi tokoh dan makna kata baru dalam bacaan.</span>
</div>
</div>
</div>
</div>
<div class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col md:flex-row gap-space-lg items-center">
<div class="w-full md:w-56 h-56 rounded-lg overflow-hidden shrink-0 bg-surface-container-low">
<img alt="Ilustrasi Number Explorer — Dunia Angka" class="w-full h-full object-cover" data-alt="A warm, calming editorial illustration for a children's math learning module called Number Explorer. Soft pastel lavender, warm cream, and gentle golden yellow geometric blocks, friendly floating numbers, and a magnifying glass in a sunlit studio workshop aesthetic. Minimalist, uncluttered, soothing lighting, no harsh contrast." src="assets/images/generated/W.png"/>
</div>
<div class="flex flex-col justify-between gap-space-md flex-1">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold">Rekomendasi Aktivitas Berikutnya</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface">Number Explorer — Dunia Angka</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Ayo lanjutkan perjalanan belajarmu! Jelajahi pola angka dan berhitung visual dengan cara yang santai dan menyenangkan.
            </p>
</div>
<div class="flex items-center gap-space-sm pt-space-xs">
<a class="inline-flex items-center gap-space-xs bg-primary-fixed hover:bg-secondary-container text-on-primary-fixed font-label-lg text-label-lg px-space-lg py-space-sm rounded-full transition-colors" data-path="number-explorer" href="number-explorer-pengenalan.php">
<span>Mulai Number Explorer</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
</div>
<script>
  (function () {
    const counterEl = document.getElementById('star-counter');
    if (counterEl) {
      let current = 0;
      const target = 2;
      const stepTime = 45;
      const timer = setInterval(() => {
        current += 1;
        counterEl.textContent = current;
        if (current >= target) {
          clearInterval(timer);
        }
      }, stepTime);
    }

    const ttsBtn = document.getElementById('tts-praise-btn');
    const praiseText = document.getElementById('praise-text');
    if (ttsBtn && praiseText && 'speechSynthesis' in window) {
      ttsBtn.addEventListener('click', () => {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(
          'Aktivitas Membaca Selesai! ' + praiseText.textContent.trim()
        );
        utterance.lang = 'id-ID';
        utterance.rate = (localStorage.getItem('learnovaSpeechSlow')==='1' ? .78 : 0.92);
        window.speechSynthesis.speak(utterance);
      });
    }
  })();
</script></main><?php learnova_footer('default'); ?>
<script>
(function(){try{const r=JSON.parse(sessionStorage.getItem('learnovaReadingResult')||'null');if(!r||!r.finished)return;const score=document.getElementById('reading-result-score');if(score)score.textContent=`${r.correct} dari ${r.total} pertanyaan`;const detail=[...document.querySelectorAll('p,span')].find(x=>x.textContent.includes('Menjawab 3 dari 3'));if(detail)detail.textContent=`Menjawab ${r.correct} dari ${r.total} pertanyaan tentang alur cerita ${r.story} dengan tepat.`;const praise=document.getElementById('praise-text');if(praise)praise.textContent=`Hebat! Kamu menyelesaikan cerita ${r.story} dan menjawab ${r.correct} dari ${r.total} pertanyaan.`;const counter=document.getElementById('star-counter');if(counter)counter.textContent=String(r.correct);const percent=Math.round((r.correct/Math.max(1,r.total))*100);const pct=[...document.querySelectorAll('span')].find(x=>x.textContent.trim()==='100%');if(pct)pct.textContent=percent+'%';const circles=document.querySelectorAll('svg circle[stroke-dasharray]');if(circles[0])circles[0].setAttribute('stroke-dashoffset',String(251.2*(1-percent/100)));}catch(e){}}
)();
</script>
<script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"><script src="assets/js/learnova-pdf-result-summary.js"></script></body></html>