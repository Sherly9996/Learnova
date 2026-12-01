<?php

declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

const LEARNOVA_DEFAULT_AVATAR = 'assets/images/generated/AY.png';

function learnova_e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }

function learnova_valid_avatar(?string $path): bool {
    return is_string($path) && preg_match('#^assets/images/generated/[A-Z]{1,2}\.png$#', $path) === 1;
}

function learnova_is_learner(): bool {
    return !empty($_SESSION['learner_id']) && (($_SESSION['user_role'] ?? 'learner') === 'learner') && empty($_SESSION['admin_id']);
}

function learnova_is_signed_in(): bool {
    return !empty($_SESSION['learner_id']) || !empty($_SESSION['admin_id'])
        || in_array(($_SESSION['user_role'] ?? ''), ['learner', 'admin'], true);
}


function learnova_fetch_avatar_from_db(int $learnerId): ?string {
    try {
        if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
            $pdo = $GLOBALS['pdo'];
        } else {
            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $db   = getenv('DB_NAME') ?: 'learnova';
            $user = getenv('DB_USER') ?: 'root';
            $pass = getenv('DB_PASS') ?: '';
            $pdo = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 2,
            ]);
        }
        $stmt = $pdo->prepare('SELECT avatar_url FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$learnerId]);
        $value = $stmt->fetchColumn();
        return $value === false ? '' : (string)($value ?? '');
    } catch (Throwable $e) {
        return null; 
    }
}


function learnova_header_avatar(): string {
    if (!learnova_is_learner()) return learnova_e(LEARNOVA_DEFAULT_AVATAR);
    if (!array_key_exists('learner_avatar', $_SESSION) || $_SESSION['learner_avatar'] === null) {
        $fetched = learnova_fetch_avatar_from_db((int)$_SESSION['learner_id']);
        if ($fetched !== null) $_SESSION['learner_avatar'] = $fetched;
    }
    $avatar = (string)($_SESSION['learner_avatar'] ?? '');
    return learnova_e(learnova_valid_avatar($avatar) ? $avatar : LEARNOVA_DEFAULT_AVATAR);
}


function learnova_mobile_nav(): void {
    $links = [
        ['beranda', 'index.php', 'home', 'Beranda'],
        ['jelajahi-belajar', 'jelajahi-aktivitas.php', 'explore', 'Jelajahi Belajar'],
        ['perjalanan-belajar', 'perjalanan-belajarku.php', 'route', 'Perjalanan Belajar'],
        ['panduan', 'panduan-belajar.php', 'menu_book', 'Panduan'],
        ['tentang', 'tentang-learnova.php', 'info', 'Tentang'],
        ['profil-anak', 'profil-belajarku.php', 'account_circle', 'Profil Belajarku'],
    ];
    ?>
<div class="learnova-drawer-backdrop" data-learnova-menu-close hidden></div>
<nav aria-label="Menu utama" class="learnova-drawer" id="learnova-mobile-menu" hidden>
<div class="learnova-drawer-head">
<span class="learnova-drawer-title">Menu</span>
<button aria-label="Tutup Menu Utama" class="learnova-drawer-close" data-learnova-menu-close type="button"><span aria-hidden="true" class="material-symbols-outlined">close</span></button>
</div>
<?php foreach ($links as [$path, $href, $icon, $label]): ?>
<a data-path="<?= learnova_e($path) ?>" href="<?= learnova_e($href) ?>"><span aria-hidden="true" class="material-symbols-outlined"><?= learnova_e($icon) ?></span><span><?= learnova_e($label) ?></span></a>
<?php endforeach; ?>
<div class="learnova-drawer-sep" role="presentation"></div>
<?php if (learnova_is_signed_in()): ?>
<a href="student-logout.php"><span aria-hidden="true" class="material-symbols-outlined">logout</span><span>Keluar dari Akun</span></a>
<?php else: ?>
<a href="login.php"><span aria-hidden="true" class="material-symbols-outlined">login</span><span>Masuk / Daftar</span></a>
<?php endif; ?>
</nav>
<?php
}


function learnova_footer(string $variant = 'default'): void {
    $themes = [
        'default' => ['footer' => 'bg-surface-container-low text-on-surface border-t border-outline-variant/30', 'muted' => 'text-on-surface-variant', 'head' => 'text-on-surface', 'link' => 'text-on-surface-variant hover:text-primary', 'accent' => 'text-primary', 'box' => 'bg-surface-container rounded-DEFAULT', 'boxhead' => 'text-on-surface', 'rule' => 'border-t border-outline-variant/30', 'copy' => 'text-on-surface-variant', 'logo' => 'learnova-brand-logo h-11 w-auto max-w-[190px] object-contain'],
        'dark' => ['footer' => 'bg-[#0b0817] text-white border-t-2 border-primary/50', 'muted' => 'text-on-surface-variant', 'head' => 'text-primary font-bold', 'link' => 'text-white hover:text-primary underline-offset-4 hover:underline', 'accent' => 'text-primary', 'box' => 'bg-surface-container rounded-lg border-2 border-secondary', 'boxhead' => 'text-white', 'rule' => 'border-t border-outline-variant/40', 'copy' => 'text-primary font-bold', 'logo' => 'h-8 w-auto object-contain brightness-125 contrast-125'],
        'contrast' => ['footer' => 'bg-surface-container-low text-on-surface border-t-2 border-[#ffd043]/40', 'muted' => 'text-[#d1c5ae]', 'head' => 'text-white font-bold', 'link' => 'text-[#d1c5ae] hover:text-[#ffd043]', 'accent' => 'text-[#ffd043]', 'box' => 'bg-surface-container rounded-DEFAULT border-2 border-[#ffd043]/40', 'boxhead' => 'text-white', 'rule' => 'border-t-2 border-[#ffd043]/20', 'copy' => 'text-[#ffd043] font-bold', 'logo' => 'h-8 w-auto object-contain brightness-125'],
    ];
    $t = $themes[$variant] ?? $themes['default'];
    $links = [
        ['beranda', 'index.php', 'Beranda'], ['profil-anak', 'profil-belajarku.php', 'Profil Belajar'],
        ['reading-buddy', 'reading-buddy-pengenalan.php', 'Reading Buddy'], ['number-explorer', 'number-explorer-pengenalan.php', 'Number Explorer'],
        ['writing-studio', 'writing-studio-ayo-menulis.php', 'Writing Studio'], ['perjalanan-belajar', 'perjalanan-belajarku.php', 'Perjalanan Belajar'],
        ['panduan', 'panduan-belajar.php', 'Panduan Guru &amp; Ortu'], ['tentang', 'tentang-learnova.php', 'Tentang Kami'],
    ];
    ?>
<footer class="w-full <?= $t['footer'] ?> py-space-xl learnova-site-footer" data-footer-variant="<?= learnova_e($variant) ?>"><div class="w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin flex flex-col gap-space-lg"><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-space-lg"><div class="lg:col-span-5 flex flex-col gap-space-sm"><div class="flex items-center gap-space-xs"><img alt="LEARNOVA Logo" class="<?= $t['logo'] ?>" src="assets/images/logo/logo%20learnova.png"/></div><p class="font-body-md text-body-md <?= $t['muted'] ?> max-w-md">Learning Beyond Limits — Platform pembelajaran inklusif dan ramah untuk anak dengan disleksia, diskalkulia, dan disgrafia.</p><div class="flex items-center gap-space-xs mt-space-xs"><span class="material-symbols-outlined <?= $t['accent'] ?> text-xl" aria-hidden="true">verified_user</span><span class="font-label-sm text-label-sm <?= $t['muted'] ?>">Dirancang mengacu pada pedoman aksesibilitas WCAG, dengan font ramah disleksia dan visual tenang bebas stimulasi berlebih.</span></div></div><div class="lg:col-span-4 flex flex-col gap-space-xs"><h4 class="font-headline-sm text-headline-sm <?= $t['head'] ?>">Navigasi Belajar</h4><div class="grid grid-cols-2 gap-space-xs"><?php foreach ($links as [$path, $href, $label]): ?><a class="font-body-md text-body-md <?= $t['link'] ?> transition-colors" data-path="<?= $path ?>" href="<?= $href ?>"><?= $label ?></a><?php endforeach; ?></div></div><div class="lg:col-span-3 flex flex-col gap-space-xs"><h4 class="font-headline-sm text-headline-sm <?= $t['head'] ?>">Ruang Pendamping</h4><p class="font-body-md text-body-md <?= $t['muted'] ?>">Dukungan hangat untuk orang tua &amp; pendidik dalam memandu potensi unik setiap anak.</p><a class="p-space-sm <?= $t['box'] ?> flex flex-col gap-space-xs hover:opacity-90 transition-opacity" href="panduan-orang-tua-guru.php"><span class="font-label-md text-label-md <?= $t['boxhead'] ?> font-bold">Butuh panduan khusus?</span><span class="font-label-sm text-label-sm <?= $t['muted'] ?>">Pelajari strategi pembelajaran multisensori kami.</span></a></div></div><div class="pt-space-md <?= $t['rule'] ?> flex flex-col md:flex-row items-center justify-between gap-space-sm text-center md:text-left"><p class="font-label-sm text-label-sm <?= $t['muted'] ?> max-w-2xl"><strong>Catatan:</strong> LEARNOVA merupakan platform pembelajaran pendamping dan bukan alat diagnosis atau pengganti konsultasi profesional.</p><p class="font-label-sm text-label-sm <?= $t['copy'] ?> shrink-0">© <?= date('Y') ?> LEARNOVA. Hak Cipta Dilindungi.</p></div></div></footer>
<?php
}
