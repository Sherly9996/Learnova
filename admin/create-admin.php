<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php';
if ((int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn() > 0) {
    http_response_code(403); exit('Admin sudah dibuat. Hapus file create-admin.php dari server.');
}
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['setup_csrf'])) $_SESSION['setup_csrf']=bin2hex(random_bytes(32));
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['setup_csrf'], (string)($_POST['csrf']??''))) { http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.'); }
    $name=trim((string)($_POST['display_name']??'Administrator'));
    $email=strtolower(trim((string)($_POST['email']??'')));
    $password=(string)($_POST['password']??''); $confirm=(string)($_POST['confirm_password']??'');
    if ($name==='' || mb_strlen($name)>120) $error='Nama wajib diisi dan maksimal 120 karakter.';
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL) || mb_strlen($email)>190) $error='Email tidak valid.';
    elseif (strlen($password)<12) $error='Password admin minimal 12 karakter.';
    elseif ($password!==$confirm) $error='Konfirmasi password tidak sama.';
    else {
        try {
            $st=$pdo->prepare("INSERT INTO users(display_name,email,password_hash,role,is_active) VALUES(?,?,?,'admin',1)");
            $st->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            header('Location: ../login.php?created=1'); exit;
        } catch (PDOException $e) { $error=$e->getCode()==='23000'?'Email sudah digunakan.':'Akun admin belum dapat dibuat.'; }
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Buat Admin LEARNOVA</title><link rel="stylesheet" href="../assets/css/global.css"><link rel="stylesheet" href="../assets/css/admin/admin.css"><link rel="stylesheet" href="../assets/css/admin/setup.css"></head><body class="admin-body"><main class="admin-main"><section class="admin-card admin-login"><h1>Buat Admin Pertama</h1><p>Setup hanya tersedia sebelum akun admin dibuat.</p><?php if($error):?><div class="admin-alert"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif;?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['setup_csrf'],ENT_QUOTES,'UTF-8')?>"><label>Nama tampilan<input name="display_name" maxlength="120" required></label><label>Email<input type="email" name="email" required maxlength="190" autocomplete="email"></label><label>Password (min. 12 karakter)<input type="password" name="password" required minlength="12" autocomplete="new-password"></label><label>Konfirmasi password<input type="password" name="confirm_password" required minlength="12" autocomplete="new-password"></label><button class="admin-btn" type="submit">Buat akun admin</button></form><p class="admin-muted">Setelah berhasil, hapus file admin/create-admin.php.</p></section></main></body></html>
