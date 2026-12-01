<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require __DIR__ . '/config/database.php';
$error = '';
$registered = isset($_GET['registered']) && $_GET['registered'] === '1';
$allowed = ['reading-buddy-pengenalan.php', 'reading-buddy-baca-cerita.php', 'reading-buddy-yuk-ingat-ceritanya.php', 'hasil-reading-buddy.php', 'number-explorer-pengenalan.php', 'number-explorer-ayo-belajar-penjumlahan.php', 'number-explorer-belajar-pengurangan.php', 'hasil-number-explorer.php', 'writing-studio-ayo-menulis.php', 'writing-studio-susun-kata-bola.php', 'writing-studio-menulis-terpandu.php', 'writing-studio-latihan-menulis-huruf.php', 'hasil-writing-studio.php', 'profil-belajarku.php', 'perjalanan-belajarku.php'];
$next = basename((string)($_GET['next'] ?? $_POST['next'] ?? 'reading-buddy-pengenalan.php'));
if (!in_array($next, $allowed, true)) $next = 'reading-buddy-pengenalan.php';
if (empty($_SESSION['student_csrf'])) $_SESSION['student_csrf'] = bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['student_csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.'); }
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id, email, password_hash, display_name, role FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$email]); $account = $stmt->fetch();
    if ($account && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        unset($_SESSION['learner_avatar']); 
        $_SESSION['user_id'] = (int)$account['id'];
        $_SESSION['user_role'] = $account['role'];
        $_SESSION['user_name'] = $account['display_name'];
        if ($account['role'] === 'admin') {
            $_SESSION['admin_id'] = (int)$account['id'];
            $_SESSION['admin_name'] = $account['display_name'];
            header('Location: admin/dashboard.php'); exit;
        }
        $_SESSION['learner_id'] = (int)$account['id'];
        $_SESSION['learner_name'] = $account['display_name'];
        header('Location: ' . $next); exit;
    }
    $error = 'Email atau password tidak sesuai.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk — LEARNOVA</title><link rel="stylesheet" href="assets/css/global.css"><link rel="stylesheet" href="assets/css/pages/student-auth.css"></head><body class="student-auth-body"><main class="student-auth-card"><a href="index.php" class="student-auth-logo"><img src="assets/images/logo/logo%20learnova.png" alt="LEARNOVA"></a><p class="student-auth-kicker">RUANG BELAJAR PERSONAL</p><h1>Masuk ke LEARNOVA</h1><p class="student-auth-copy">Masuk untuk melanjutkan aktivitas belajar dan menyimpan perjalananmu.</p><?php if($registered): ?><div role="status" style="margin:0 0 18px;padding:12px 14px;border:1px solid #b9d2c1;border-radius:12px;background:#edf7ef;color:#345c4b;font-weight:600">Akun berhasil dibuat. Silakan masuk menggunakan email dan password yang baru kamu daftarkan.</div><?php endif; ?><?php if($error): ?><div class="student-auth-error" role="alert"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif; ?><form method="post" class="student-auth-form"><input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['student_csrf'],ENT_QUOTES,'UTF-8')?>"><input type="hidden" name="next" value="<?=htmlspecialchars($next,ENT_QUOTES,'UTF-8')?>"><label>Email<input type="email" name="email" required autocomplete="email" maxlength="190" placeholder="nama@email.com"></label><label>Password<span class="password-field"><input id="login-password" type="password" name="password" required autocomplete="current-password"><button class="password-toggle" type="button" data-target="login-password" aria-label="Tampilkan password" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></span></label><button type="submit">Masuk dan Mulai Belajar</button></form><p class="student-auth-foot">Belum memiliki akun? <a href="register.php?next=<?=rawurlencode($next)?>">Buat akun</a></p><p class="student-auth-foot"><a href="index.php">Kembali ke Beranda</a></p></main><script>
document.querySelectorAll('.password-toggle').forEach(function(button){
  button.addEventListener('click', function(){
    var input = document.getElementById(button.dataset.target);
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.setAttribute('aria-pressed', show ? 'true' : 'false');
    button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    button.classList.toggle('is-visible', show);
  });
});
</script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>
