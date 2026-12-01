<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function require_student(): void {
    if (($_SESSION['user_role'] ?? '') === 'admin' || !empty($_SESSION['admin_id'])) {
        header('Location: admin/dashboard.php'); exit;
    }
    if (empty($_SESSION['learner_id']) || ($_SESSION['user_role'] ?? 'learner') !== 'learner') {
        $next = basename((string)($_SERVER['PHP_SELF'] ?? 'reading-buddy-pengenalan.php'));
        $allowed = ['reading-buddy-pengenalan.php','reading-buddy-baca-cerita.php','reading-buddy-yuk-ingat-ceritanya.php','hasil-reading-buddy.php','number-explorer-pengenalan.php','number-explorer-ayo-belajar-penjumlahan.php','number-explorer-belajar-pengurangan.php','hasil-number-explorer.php','writing-studio-ayo-menulis.php','writing-studio-susun-kata-bola.php','writing-studio-menulis-terpandu.php','writing-studio-latihan-menulis-huruf.php','hasil-writing-studio.php','profil-belajarku.php','perjalanan-belajarku.php'];
        if (!in_array($next,$allowed,true)) $next='reading-buddy-pengenalan.php';
        header('Location: login.php?next='.rawurlencode($next)); exit;
    }
}
