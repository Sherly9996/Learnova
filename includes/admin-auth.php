<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function require_admin(): void {
    if (($_SESSION['user_role'] ?? '') !== 'admin' || empty($_SESSION['user_id'])) {
        header('Location: ../login.php'); exit;
    }
    $_SESSION['admin_id'] = (int)$_SESSION['user_id'];
    $_SESSION['admin_name'] = (string)($_SESSION['user_name'] ?? 'Admin');
}
function h(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.'); } }
