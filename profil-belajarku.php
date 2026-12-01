<?php require_once __DIR__ . '/includes/site-ui.php'; ?><?php
require_once __DIR__ . '/includes/student-auth.php';
require_student();
if (empty($_SESSION['student_csrf'])) $_SESSION['student_csrf'] = bin2hex(random_bytes(32));
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/profile-schema.php';
require_once __DIR__ . '/includes/learning-progress.php';
try { ensure_profile_columns($pdo); } catch (Throwable $e) {  }
$hasCategoryColumn = true;
try {
    $stmt = $pdo->prepare('SELECT display_name, avatar_url, learning_categories FROM users WHERE id = ? AND is_active = 1 AND role = ? LIMIT 1');
    $stmt->execute([(int)$_SESSION['learner_id'], 'learner']);
} catch (Throwable $e) {
    $hasCategoryColumn = false;
    $stmt = $pdo->prepare('SELECT display_name, avatar_url FROM users WHERE id = ? AND is_active = 1 AND role = ? LIMIT 1');
    $stmt->execute([(int)$_SESSION['learner_id'], 'learner']);
}
$learner = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$learner) { $_SESSION = []; session_destroy(); header('Location: login.php'); exit; }
$profileName = htmlspecialchars($learner['display_name'], ENT_QUOTES, 'UTF-8');
$_SESSION['learner_name'] = $learner['display_name'];
$defaultAvatar = LEARNOVA_DEFAULT_AVATAR;
$avatarRaw = (string)($learner['avatar_url'] ?? '');
$_SESSION['learner_avatar'] = $avatarRaw;
if (!learnova_valid_avatar($avatarRaw)) $avatarRaw = $defaultAvatar;
$profileAvatar = htmlspecialchars($avatarRaw, ENT_QUOTES, 'UTF-8');
$profileCategories = clean_learning_categories($learner['learning_categories'] ?? null);

$profileProgress = ['stars' => 0, 'activities' => 0, 'streak' => 0, 'progress' => 0];
try { $profileProgress = array_merge($profileProgress, learner_progress($pdo, (int)$_SESSION['learner_id'])); } catch (Throwable $e) {  }
$completedActivities = (int)$profileProgress['activities'];
$progressPercent = max(0, min(100, (int)$profileProgress['progress']));
$streakDays = (int)$profileProgress['streak'];
$ringOffset = (int)round(201 * (1 - $progressPercent / 100));
$avatarChoices = [
    ['kiki', 'assets/images/generated/I.png', 'Avatar Kiki', 'Kiki Ceria'],
    ['bintang', 'assets/images/generated/J.png', 'Avatar Bintang', 'Si Pintar'],
    ['alam', 'assets/images/generated/K.png', 'Avatar Alam', 'Penjelajah'],
    ['seni', 'assets/images/generated/L.png', 'Avatar Seni', 'Seniman'],
];
?><?php if (session_status() !== PHP_SESSION_ACTIVE) session_start(); ?><!DOCTYPE html>

<html lang="id"><head><meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['student_csrf'], ENT_QUOTES, 'UTF-8') ?>"><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><title>LEARNOVA - Learning Beyond Limits</title><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible+Next:ital,wght@0,400..700;1,400..700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "background": "#fef7ff", "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#ebc164", "surface": "#fef7ff", "tertiary": "#6d5100", "on-surface": "#201731", "on-primary": "#ffffff", "primary-container": "#7556d8", "error-container": "#ffdad6", "on-tertiary-container": "#ffefd3", "error": "#ba1a1a", "surface-bright": "#fef7ff", "inverse-primary": "#cdbdff", "on-secondary-container": "#513f84", "secondary-fixed": "#e8ddff", "on-surface-variant": "#494553", "surface-container-high": "#f0e3ff", "secondary-fixed-dim": "#cebdff", "on-secondary": "#ffffff", "surface-variant": "#ebdcff", "on-error-container": "#93000a", "tertiary-container": "#8a6811", "inverse-on-surface": "#f7edff", "on-primary-fixed-variant": "#4d29af", "on-error": "#ffffff", "secondary": "#655399", "primary": "#5c3bbe", "tertiary-fixed": "#ffdf9e", "surface-container": "#f4eaff", "surface-container-low": "#f9f1ff", "on-secondary-fixed": "#200a52", "outline": "#7a7585", "on-primary-container": "#f5eeff", "outline-variant": "#cac4d6", "primary-fixed": "#e7deff", "on-primary-fixed": "#1f005f", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#261a00", "surface-container-highest": "#ebdcff", "on-secondary-fixed-variant": "#4d3b7f", "surface-tint": "#6645c8", "primary-fixed-dim": "#cdbdff", "on-tertiary-fixed-variant": "#5b4300", "surface-dim": "#e2d4f7", "inverse-surface": "#352c47", "secondary-container": "#c4b0fe", "on-background": "#201731" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "gutter": "1.5rem", "gutter-mobile": "1rem", "space-sm": "0.75rem", "space-xs": "0.375rem", "space-md": "1.25rem", "space-xl": "3rem", "margin": "2.5rem", "margin-mobile": "1rem", "space-lg": "2rem" }, "fontFamily": { "body-xl": ["Atkinson Hyperlegible Next"], "label-sm": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "display-lg-mobile": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Atkinson Hyperlegible Next"], "headline-md": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"], "body-lg": ["Atkinson Hyperlegible Next"], "label-lg": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"] }, "fontSize": { "body-xl": ["20px", { "lineHeight": "36px", "letterSpacing": "0.025em", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "18px", "letterSpacing": "0.03em", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "letterSpacing": "0em", "fontWeight": "700" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "44px", "letterSpacing": "0em", "fontWeight": "700" }], "body-md": ["16px", { "lineHeight": "28px", "letterSpacing": "0.015em", "fontWeight": "400" }], "headline-md": ["24px", { "lineHeight": "36px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-sm": ["20px", { "lineHeight": "32px", "letterSpacing": "0.01em", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "32px", "letterSpacing": "0.02em", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0.02em", "fontWeight": "600" }], "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.025em", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "letterSpacing": "-0.01em", "fontWeight": "700" }] } } } }</script><link href="assets/css/learnova.css" rel="stylesheet"/><link href="assets/css/learnova-audit-fixes.css" rel="stylesheet"/>
<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/pages/profil-belajarku.css">
<link rel="stylesheet" href="assets/css/learnova-pdf-revisions.css">
</head><body data-page="profil-belajarku" class="bg-surface font-body-md text-body-md text-on-surface antialiased" data-learnova-page="profil-belajarku"><header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-gutter-mobile lg:px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><a aria-label="LEARNOVA Beranda" class="flex items-center gap-space-xs shrink-0 focus:outline-none focus:ring-2 focus:ring-primary rounded-DEFAULT" data-path="beranda" href="index.php"><img alt="LEARNOVA Logo" class="learnova-brand-logo h-11 w-auto max-w-[190px] object-contain" src="assets/images/logo/logo%20learnova.png"/></a></div><nav class="hidden xl:flex items-center gap-space-xs bg-surface-container-low px-space-sm py-space-xs rounded-full" data-active-classes="bg-primary-container text-on-primary font-bold rounded-full shadow-sm"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="beranda" href="index.php">Beranda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="jelajahi-belajar" href="jelajahi-aktivitas.php">Jelajahi Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="perjalanan-belajar" href="perjalanan-belajarku.php">Perjalanan Belajar</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="panduan" href="panduan-belajar.php">Panduan</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" data-path="tentang" href="tentang-learnova.php">Tentang</a><?php if (empty($_SESSION['learner_id']) && empty($_SESSION['admin_id']) && (($_SESSION['user_role'] ?? '') !== 'learner') && (($_SESSION['user_role'] ?? '') !== 'admin')): ?><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full" href="login.php">Masuk / Daftar</a><?php endif; ?></nav><div class="flex items-center gap-space-sm"><button aria-label="Buka Panel Aksesibilitas" class="flex items-center gap-space-xs px-space-md py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md rounded-full border-b-2 border-secondary hover:bg-secondary-container transition-all cursor-pointer" type="button"><span class="material-symbols-outlined text-lg leading-none">tune</span><span class="hidden md:inline">Aksesibilitas</span></button><div class="flex items-center gap-1 bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md px-space-sm py-space-xs rounded-full border-b-2 border-tertiary-container shadow-sm" title="Total Bintang Belajar"><span class="text-base leading-none"><span class="material-symbols-outlined lnv-ico lnv-fill" aria-hidden="true">star</span></span><span class="font-bold">0</span></div><a aria-label="Profil Siswa" class="flex items-center focus:outline-none focus:ring-2 focus:ring-primary rounded-full transition-transform active:scale-95" data-path="profil-anak" href="profil-belajarku.php"><img alt="Avatar profil" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-fixed" data-learnova-header-avatar src="<?= learnova_header_avatar() ?>"/></a><button aria-controls="learnova-mobile-menu" aria-expanded="false" aria-label="Buka Menu Utama" id="learnova-menu-toggle" class="xl:hidden flex items-center justify-center p-space-xs text-on-surface-variant hover:text-on-surface rounded-DEFAULT focus:outline-none" type="button"><span class="material-symbols-outlined text-2xl">menu</span></button></div></div><div class="bg-surface-container border-t border-outline-variant/30 px-gutter-mobile lg:px-margin py-space-xs flex items-center justify-between gap-space-sm overflow-x-auto"><div class="flex items-center gap-space-xs shrink-0"><span class="material-symbols-outlined text-primary text-base">accessibility_new</span><span class="font-label-sm text-label-sm text-on-surface-variant font-bold hidden sm:inline">Bantuan Membaca:</span></div><div class="flex items-center gap-space-xs"><button aria-label="Perkecil Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A -</button><button aria-label="Perbesar Ukuran Huruf" class="px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" type="button">A +</button><button aria-label="Kontras Nyaman: latar pastel lembut dan teks gelap" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Kontras Nyaman: latar krem/lilac lembut dan teks gelap. Klik untuk mengaktifkan atau menonaktifkan." type="button"><span class="material-symbols-outlined text-sm leading-none">contrast</span><span class="hidden md:inline">Kontras Nyaman</span></button><button aria-label="Baca Nyaring: bacakan teks yang kamu sorot" class="flex items-center gap-1 px-space-sm py-0.5 bg-surface-container-lowest text-on-surface font-label-sm text-label-sm rounded-full border border-outline-variant hover:bg-surface-container-high transition-colors" title="Sorot teks dengan mouse, lalu klik Baca Nyaring. Teks yang dipilih saja akan dibacakan." type="button"><span class="material-symbols-outlined text-sm leading-none">volume_up</span><span class="hidden md:inline">Baca Nyaring</span></button></div><div class="shrink-0 hidden lg:block"><span class="font-label-sm text-label-sm text-secondary">Ruang Tenang Aktif</span></div></div></header><?php learnova_mobile_nav(); ?><main class="w-full pt-20 bg-surface min-h-screen"><div class="flex flex-col w-full">
<section class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<div class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col justify-between gap-space-lg relative overflow-hidden">
<div class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-primary-fixed/40 pointer-events-none"></div>
<div class="flex flex-col gap-space-md relative z-10">
<div class="flex items-center justify-between gap-space-sm">
<span class="font-label-sm text-label-sm text-primary tracking-widest uppercase">Ruang Belajar Pribadi</span>
<span class="px-space-sm py-space-xs bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm rounded-full whitespace-nowrap">Mode Tenang</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface">Profil Belajarku</h1>
</div>
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-lg relative z-10">
<div class="relative shrink-0">
<img alt="Avatar profil" class="w-20 h-20 sm:w-24 sm:h-24 max-w-full rounded-xl object-cover shadow-md bg-primary-fixed" data-alt="Friendly illustrated portrait of a cheerful young child character named Kiki wearing a soft violet hoodie, warm pastel cream background, gentle studio lighting, soft editorial minimalism style, calming and welcoming expression" id="profile-avatar-img" src="<?= $profileAvatar ?>"/>
<div class="absolute -bottom-2 -right-2 w-10 h-10 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
</div>
</div>
<div class="flex flex-col gap-space-sm min-w-0 flex-1">
<div class="flex flex-wrap items-center gap-space-sm">
<h2 class="font-headline-lg text-headline-lg text-on-surface break-words min-w-0" id="profile-display-name"><?= $profileName ?></h2>
<span class="px-space-sm py-space-xs bg-primary-fixed text-on-primary-fixed font-label-md text-label-md rounded-full">Penjelajah Ceria</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">Belajar dengan langkah santai dan penuh rasa ingin tahu.</p>
<div class="flex flex-wrap items-center gap-space-xs pt-space-xs" id="profile-categories-container" aria-label="Kategori belajar pilihan">
<?php if ($profileCategories): foreach ($profileCategories as $cat): ?>
<span class="inline-flex items-center gap-space-xs px-space-md py-space-xs bg-surface-container text-on-surface font-label-md text-label-md rounded-full"><span class="material-symbols-outlined text-primary text-lg" aria-hidden="true"><?= learning_category_icon($cat) ?></span><?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?></span>
<?php endforeach; else: ?>
<span class="font-label-md text-label-md text-on-surface-variant" data-empty-categories>Belum ada kategori pilihan. Pilih melalui tombol Ubah Profil.</span>
<?php endif; ?>
</div>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-md pt-space-sm relative z-10">
<button class="inline-flex items-center justify-center gap-space-xs min-h-[52px] px-space-lg bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-md hover:bg-primary transition-all active:translate-y-0.5 cursor-pointer" id="open-edit-profile-btn" type="button">
<span class="material-symbols-outlined text-xl">edit</span>
<span>Ubah Profil</span>
</button>
<a href="student-logout.php" class="inline-flex items-center justify-center gap-space-xs min-h-[52px] px-space-lg border border-outline-variant text-on-surface-variant font-label-lg text-label-lg rounded-full hover:bg-error-container hover:text-error transition-colors" id="student-logout-button">
<span class="material-symbols-outlined text-xl">logout</span>
<span>Keluar dari Akun</span>
</a>
<span class="font-label-sm text-label-sm text-on-surface-variant max-w-sm">Nama tampilan, avatar, kategori pilihan, preferensi aksesibilitas, dan riwayat latihan disimpan di akunmu untuk melanjutkan belajar.</span>
</div>
</div>
<div class="lg:col-span-5 flex flex-col gap-space-md justify-between">
<div class="bg-tertiary-fixed/60 rounded-xl p-space-lg shadow-sm flex items-center justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-tertiary-fixed-variant">Bintang Belajar</span>
<span class="font-display-lg text-display-lg text-on-tertiary-fixed" data-learner-stars><?= (int)$profileProgress['stars'] ?></span>
<span class="font-body-md text-body-md text-on-tertiary-fixed-variant">Terus kumpulkan bintangmu!</span>
</div>
<div class="w-16 h-16 rounded-full bg-surface-container-lowest/80 text-tertiary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex items-center justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant">Aktivitas Selesai</span>
<span class="font-display-lg text-display-lg text-on-surface" id="profile-completed-count"><?= $completedActivities ?></span>
<span class="font-body-md text-body-md text-on-surface-variant" id="profile-completed-desc"><?= $completedActivities ? $completedActivities . ' latihan tersimpan di akunmu' : 'Belum ada aktivitas yang diselesaikan' ?></span>
</div>
<div class="relative w-20 h-20 flex items-center justify-center shrink-0 text-primary" id="profile-progress-ring-wrap" role="img" aria-label="Progres belajar keseluruhan <?= $progressPercent ?> persen">
<svg aria-hidden="true" class="w-20 h-20 -rotate-90" fill="none" viewbox="0 0 80 80">
<circle cx="40" cy="40" r="32" stroke="currentColor" stroke-opacity="0.15" stroke-width="8"></circle>
<circle cx="40" cy="40" id="profile-progress-ring" r="32" stroke="currentColor" stroke-dasharray="201" stroke-dashoffset="<?= $ringOffset ?>" stroke-linecap="round" stroke-width="8"></circle>
</svg>
<span class="absolute font-label-md text-label-md text-on-surface" id="profile-progress-percent" aria-hidden="true"><?= $progressPercent ?>%</span>
</div>
</div>
<div class="bg-secondary-fixed/70 rounded-xl p-space-lg shadow-sm flex items-center justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-on-secondary-fixed-variant">Hari Belajar</span>
<span class="font-display-lg text-display-lg text-on-secondary-fixed" id="profile-streak-count"><?= $streakDays ?></span>
<span class="font-body-md text-body-md text-on-secondary-fixed-variant" id="profile-streak-desc"><?= $streakDays ? $streakDays . ' hari aktivitas belajar tercatat' : 'Hari belajar akan tercatat setelah kamu mulai beraktivitas' ?></span>
</div>
<div class="w-16 h-16 rounded-full bg-surface-container-lowest/80 text-secondary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
</div>
</div>
</div>
</div>
<div class="grid grid-cols-1 gap-space-lg items-stretch">
<div class="w-full bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest">Semangat Hari Ini</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Setiap langkah kecil itu berarti!</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Perjalanan belajarmu akan tercatat di sini. Mulai dari aktivitas kecil dengan ritme yang paling nyaman untukmu.</p>
</div>
<div class="w-full h-44 rounded-lg overflow-hidden bg-surface-container">
<img alt="Ilustrasi Ruang Belajar" class="w-full h-full object-cover" data-alt="Warm minimalist studio illustration of open storybooks, wooden counting blocks, and soft pastel stars floating gently in a sunlit room, warm cream and soft lavender color palette, calming atmosphere for children" src="assets/images/generated/H.png"/>
</div>
</div>
</div>
</section>
<div aria-labelledby="modal-title" aria-modal="true" class="hidden fixed inset-0 z-50 bg-on-surface/40 backdrop-blur-sm flex items-center justify-center p-gutter-mobile lg:p-margin" id="edit-profile-modal" role="dialog">
<div class="w-full max-w-2xl bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-xl flex flex-col gap-space-lg max-h-[921px] overflow-y-auto">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-widest">Sesuaikan Profil</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface" id="modal-title">Ubah Profil</h3>
</div>
<button aria-label="Tutup" class="w-12 h-12 rounded-full bg-surface-container text-on-surface flex items-center justify-center hover:bg-surface-container-high transition-colors cursor-pointer" id="close-edit-profile-btn" type="button">
<span class="material-symbols-outlined text-2xl">close</span>
</button>
</div>
<div class="flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">Pilih Avatar Ramah</span>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm" id="avatar-selector" role="group" aria-label="Pilihan avatar">
<?php foreach ($avatarChoices as [$key, $src, $alt, $label]): $isActive = ($src === $avatarRaw); ?>
<button aria-pressed="<?= $isActive ? 'true' : 'false' ?>" class="avatar-option p-space-xs rounded-lg <?= $isActive ? 'bg-primary-fixed shadow-sm ring-2 ring-primary' : 'bg-surface-container' ?> flex flex-col items-center gap-space-xs cursor-pointer transition-transform hover:scale-105" data-avatar="<?= $key ?>" data-src="<?= $src ?>" type="button">
<img alt="<?= $alt ?>" class="w-20 h-20 rounded-DEFAULT object-cover" src="<?= $src ?>"/>
<span class="font-label-sm text-label-sm <?= $isActive ? 'text-on-primary-fixed' : 'text-on-surface' ?>"><?= $label ?></span>
</button>
<?php endforeach; ?>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="display-name-input">Nama Tampilan</label>
<input class="w-full min-h-[52px] px-space-md py-space-sm bg-surface-container-low rounded-DEFAULT font-body-lg text-body-lg text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:shadow-md transition-all" id="display-name-input" maxlength="120" placeholder="Masukkan nama panggilanmu" type="text" value="<?= $profileName ?>"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Gunakan nama panggilan yang kamu sukai.</span>
</div>
<div class="flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">Kategori Belajar Pilihan</span>
<div class="flex flex-wrap gap-space-sm" id="modal-category-chips" role="group" aria-label="Kategori belajar pilihan">
<?php foreach (LEARNOVA_LEARNING_CATEGORIES as $cat): $on = in_array($cat, $profileCategories, true); ?>
<button aria-pressed="<?= $on ? 'true' : 'false' ?>" class="cat-chip min-h-[48px] px-space-md py-space-xs rounded-full <?= $on ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface' ?> font-label-md text-label-md inline-flex items-center gap-space-xs cursor-pointer transition-all" data-cat="<?= $cat ?>" data-icon="<?= learning_category_icon($cat) ?>" data-selected="<?= $on ? 'true' : 'false' ?>" type="button">
<span class="material-symbols-outlined text-lg" aria-hidden="true"><?= learning_category_icon($cat) ?></span>
<span><?= $cat ?></span>
</button>
<?php endforeach; ?>
</div>
<?php if (!$hasCategoryColumn): ?><span class="font-label-sm text-label-sm text-error">Kolom kategori belum tersedia di database. Jalankan database/LEARNOVA_DATABASE.sql.</span><?php endif; ?>
</div>
<div class="flex flex-wrap items-center justify-end gap-space-sm pt-space-sm">
<button class="min-h-[52px] px-space-lg bg-surface-container text-on-surface font-label-lg text-label-lg rounded-full hover:bg-surface-container-high transition-colors cursor-pointer" id="cancel-edit-profile-btn" type="button">
          Batal
        </button>
<button class="min-h-[52px] px-space-lg bg-primary-container text-on-primary font-label-lg text-label-lg rounded-full shadow-md hover:bg-primary transition-all active:translate-y-0.5 cursor-pointer" id="save-edit-profile-btn" type="button">
          Simpan Perubahan
        </button>
</div>
</div>
</div>
</div>
<script>
  (function () {
    const profileCsrf = <?= json_encode($_SESSION['student_csrf'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const defaultAvatar = <?= json_encode(LEARNOVA_DEFAULT_AVATAR) ?>;
    const modal = document.getElementById('edit-profile-modal');
    const openBtn = document.getElementById('open-edit-profile-btn');
    const closeBtn = document.getElementById('close-edit-profile-btn');
    const cancelBtn = document.getElementById('cancel-edit-profile-btn');
    const saveBtn = document.getElementById('save-edit-profile-btn');
    const nameInput = document.getElementById('display-name-input');
    const displayNameEl = document.getElementById('profile-display-name');
    const mainAvatarImg = document.getElementById('profile-avatar-img');
    const categoriesContainer = document.getElementById('profile-categories-container');
    const avatarOptions = [...document.querySelectorAll('.avatar-option')];
    const catChips = [...document.querySelectorAll('.cat-chip')];
    const icons = {Membaca: 'menu_book', Berhitung: 'calculate', Menulis: 'edit_note'};

    let saved = {
      display_name: nameInput.value,
      avatar_url: mainAvatarImg.getAttribute('src') || defaultAvatar,
      categories: catChips.filter(c => c.dataset.selected === 'true').map(c => c.dataset.cat)
    };
    let selectedAvatarSrc = saved.avatar_url;
    let lastFocus = null;

    function setStatus(message, isError) {
      let status = document.getElementById('profile-save-status');
      if (!status) {
        status = document.createElement('p');
        status.id = 'profile-save-status';
        document.querySelector('main h1')?.insertAdjacentElement('afterend', status);
      }
      status.setAttribute('role', isError ? 'alert' : 'status');
      status.className = isError ? 'text-error font-label-md text-label-md' : 'font-label-md text-label-md text-primary';
      status.textContent = message;
    }
    function modalError(message) {
      let el = document.getElementById('profile-modal-error');
      if (!el) {
        el = document.createElement('p');
        el.id = 'profile-modal-error';
        el.setAttribute('role', 'alert');
        el.className = 'text-error font-label-md text-label-md';
        saveBtn.parentElement?.insertAdjacentElement('beforebegin', el);
      }
      el.hidden = !message;
      el.textContent = message || '';
    }
    function markAvatar(src) {
      selectedAvatarSrc = src;
      avatarOptions.forEach(function (btn) {
        const active = btn.dataset.src === src;
        btn.setAttribute('aria-pressed', String(active));
        btn.classList.toggle('bg-primary-fixed', active);
        btn.classList.toggle('shadow-sm', active);
        btn.classList.toggle('ring-2', active);
        btn.classList.toggle('ring-primary', active);
        btn.classList.toggle('bg-surface-container', !active);
      });
    }
    function setChip(chip, on) {
      chip.dataset.selected = String(on);
      chip.setAttribute('aria-pressed', String(on));
      chip.classList.toggle('bg-primary-fixed', on);
      chip.classList.toggle('text-on-primary-fixed', on);
      chip.classList.toggle('bg-surface-container', !on);
      chip.classList.toggle('text-on-surface', !on);
    }
    function renderCategories(list) {
      categoriesContainer.replaceChildren();
      if (!list.length) {
        const empty = document.createElement('span');
        empty.className = 'font-label-md text-label-md text-on-surface-variant';
        empty.textContent = 'Belum ada kategori pilihan. Pilih melalui tombol Ubah Profil.';
        categoriesContainer.appendChild(empty);
        return;
      }
      list.forEach(function (cat) {
        const span = document.createElement('span');
        span.className = 'inline-flex items-center gap-space-xs px-space-md py-space-xs bg-surface-container text-on-surface font-label-md text-label-md rounded-full';
        const icon = document.createElement('span');
        icon.className = 'material-symbols-outlined text-primary text-lg';
        icon.setAttribute('aria-hidden', 'true');
        icon.textContent = icons[cat] || 'school';
        span.append(icon, document.createTextNode(cat));
        categoriesContainer.appendChild(span);
      });
    }
    function applySaved(data) {
      saved = {
        display_name: data.display_name,
        avatar_url: data.avatar_url || defaultAvatar,
        categories: Array.isArray(data.categories) ? data.categories : []
      };
      displayNameEl.textContent = saved.display_name;
      nameInput.value = saved.display_name;
      mainAvatarImg.setAttribute('src', saved.avatar_url);
      document.querySelectorAll('[data-learnova-header-avatar]').forEach(img => img.setAttribute('src', saved.avatar_url));
      markAvatar(saved.avatar_url);
      catChips.forEach(chip => setChip(chip, saved.categories.includes(chip.dataset.cat)));
      renderCategories(saved.categories);
      try {
        const state = JSON.parse(localStorage.getItem('learnovaState') || '{}');
        state.name = saved.display_name;
        localStorage.setItem('learnovaState', JSON.stringify(state));
      } catch (_) {}
    }
    function resetModalToSaved() {
      nameInput.value = saved.display_name;
      markAvatar(saved.avatar_url);
      catChips.forEach(chip => setChip(chip, saved.categories.includes(chip.dataset.cat)));
      modalError('');
    }

    async function openModal() {
      lastFocus = document.activeElement;
      resetModalToSaved();
      modal.classList.remove('hidden');
      nameInput.focus();
      try {
        const response = await fetch('api/profile.php', {credentials: 'same-origin', headers: {'Accept': 'application/json'}, cache: 'no-store'});
        const data = await response.json();
        if (response.ok && data.success) { applySaved(data); }
      } catch (_) {  }
    }
    function closeModal() {
      modal.classList.add('hidden');
      resetModalToSaved();
      (lastFocus || openBtn).focus();
    }

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });

    avatarOptions.forEach(function (btn) {
      btn.addEventListener('click', function () { markAvatar(btn.dataset.src); });
    });
    catChips.forEach(function (chip) {
      chip.addEventListener('click', function () { setChip(chip, chip.dataset.selected !== 'true'); });
    });

    saveBtn.addEventListener('click', async function () {
      if (saveBtn.disabled) return;
      const newName = nameInput.value.trim();
      if (!newName) { modalError('Nama tampilan wajib diisi.'); nameInput.focus(); return; }
      const categories = catChips.filter(c => c.dataset.selected === 'true').map(c => c.dataset.cat);
      saveBtn.disabled = true;
      saveBtn.setAttribute('aria-busy', 'true');
      const originalLabel = saveBtn.textContent;
      saveBtn.textContent = 'Menyimpan…';
      modalError('');
      try {
        const response = await fetch('api/profile.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-Token': profileCsrf},
          body: JSON.stringify({display_name: newName, avatar_url: selectedAvatarSrc || saved.avatar_url, categories: categories})
        });
        let result = {};
        try { result = await response.json(); } catch (_) { throw new Error('Server tidak mengirim respons yang valid. Profil belum tersimpan.'); }
        if (!response.ok || !result.success) throw new Error(result.message || 'Profil belum berhasil disimpan.');
        applySaved(result);
        modal.classList.add('hidden');
        (lastFocus || openBtn).focus();
        setStatus('Profil berhasil disimpan ke akunmu.', false);
      } catch (error) {
        modalError((error && error.message) || 'Profil belum berhasil disimpan. Coba lagi.');
      } finally {
        saveBtn.disabled = false;
        saveBtn.removeAttribute('aria-busy');
        saveBtn.textContent = originalLabel;
      }
    });

    markAvatar(saved.avatar_url);
  })();
</script></main><?php learnova_footer('default'); ?><script src="assets/js/learnova.js"></script><script src="assets/js/learnova-account-progress.js"></script><script src="assets/js/learnova-repair.js"></script><script src="assets/js/learnova-final-fixes.js"></script><script src="assets/js/learnova-audit-fixes.js"></script><link rel="stylesheet" href="assets/css/learnova-voice.css"><script src="assets/js/learnova-voice.js"></script><script src="assets/js/learnova-v6-patch.js"></script><script src="assets/js/profile-preferences.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>
