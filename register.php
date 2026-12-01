<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require __DIR__ . '/config/database.php';
$error = '';
$allowed = ['reading-buddy-pengenalan.php', 'reading-buddy-baca-cerita.php', 'reading-buddy-yuk-ingat-ceritanya.php', 'hasil-reading-buddy.php', 'number-explorer-pengenalan.php', 'number-explorer-ayo-belajar-penjumlahan.php', 'number-explorer-belajar-pengurangan.php', 'hasil-number-explorer.php', 'writing-studio-ayo-menulis.php', 'writing-studio-susun-kata-bola.php', 'writing-studio-menulis-terpandu.php', 'writing-studio-latihan-menulis-huruf.php', 'hasil-writing-studio.php', 'profil-belajarku.php', 'perjalanan-belajarku.php'];
$next = basename((string)($_GET['next'] ?? $_POST['next'] ?? 'reading-buddy-pengenalan.php'));
if (!in_array($next, $allowed, true)) $next = 'reading-buddy-pengenalan.php';
if (empty($_SESSION['student_csrf'])) $_SESSION['student_csrf'] = bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['student_csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.'); }
    $name = trim((string)($_POST['display_name'] ?? '')); $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? ''); $confirm = (string)($_POST['confirm_password'] ?? '');
    if ($name === '' || mb_strlen($name) > 120) $error = 'Nama harus diisi dan maksimal 120 karakter.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $error = 'Masukkan alamat email yang valid.';
    elseif (strlen($password) < 8) $error = 'Password minimal 8 karakter.';
    elseif ($password !== $confirm) $error = 'Konfirmasi password tidak sama.';
    else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users(display_name,email,password_hash,role,is_active) VALUES(?,?,?,'learner',1)");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            
            unset($_SESSION['user_id'], $_SESSION['user_role'], $_SESSION['user_name'],
                  $_SESSION['learner_id'], $_SESSION['learner_name'], $_SESSION['learner_avatar'],
                  $_SESSION['admin_id'], $_SESSION['admin_name']);
            session_regenerate_id(true);
            header('Location: login.php?registered=1&next='.rawurlencode($next)); exit;
        } catch (PDOException $e) { $error = $e->getCode()==='23000' ? 'Email sudah terdaftar.' : 'Akun belum dapat dibuat. Periksa database dan coba lagi.'; }
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Buat Akun — LEARNOVA</title><link rel="stylesheet" href="assets/css/global.css"><link rel="stylesheet" href="assets/css/pages/student-auth.css"></head><body class="student-auth-body"><main class="student-auth-card"><a href="index.php" class="student-auth-logo"><img src="assets/images/logo/logo%20learnova.png" alt="LEARNOVA"></a><p class="student-auth-kicker">RUANG BELAJAR PERSONAL</p><h1>Buat akun LEARNOVA</h1><p class="student-auth-copy">Buat akun untuk menyimpan progres dan kembali ke aktivitas belajarmu.</p><?php if($error): ?><div class="student-auth-error" role="alert"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif; ?><form method="post" class="student-auth-form"><input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['student_csrf'],ENT_QUOTES,'UTF-8')?>"><input type="hidden" name="next" value="<?=htmlspecialchars($next,ENT_QUOTES,'UTF-8')?>"><label>Nama tampilan<input name="display_name" required maxlength="120" autocomplete="name"></label><label>Email<input type="email" name="email" required maxlength="190" autocomplete="email" placeholder="nama@email.com"></label><label>Password<span class="password-field"><input id="register-password" type="password" name="password" required minlength="8" autocomplete="new-password"><button class="password-toggle" type="button" data-target="register-password" aria-label="Tampilkan password" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></span></label><label>Ulangi password<span class="password-field"><input id="register-confirm-password" type="password" name="confirm_password" required minlength="8" autocomplete="new-password"><button class="password-toggle" type="button" data-target="register-confirm-password" aria-label="Tampilkan password" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></span></label><button type="submit">Buat Akun</button></form><p class="student-auth-foot">Sudah punya akun? <a href="login.php?next=<?=rawurlencode($next)?>">Masuk</a></p></main><script>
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
