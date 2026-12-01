<?php
require_once __DIR__ . '/includes/student-auth.php';
require_student();
if (empty($_SESSION['student_csrf'])) $_SESSION['student_csrf'] = bin2hex(random_bytes(32));
require_once __DIR__ . '/config/database.php';
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['activity'] ?? 'reading-buddy'));
$st = $pdo->prepare('SELECT id, slug, name, description, category FROM activities WHERE slug=? AND is_active=1');
$st->execute([$slug]);
$activity = $st->fetch();
if (!$activity) { http_response_code(404); exit('Aktivitas tidak ditemukan atau tidak aktif.'); }

$st = $pdo->prepare('SELECT id, question_text, question_type, options_json, points FROM questions WHERE activity_id=? AND is_active=1 ORDER BY sort_order, id');
$st->execute([$activity['id']]);
$questions = $st->fetchAll();
foreach ($questions as &$q) {
    $q['id'] = (int)$q['id'];
    $q['points'] = (int)($q['points'] ?? 10);
    $q['options'] = json_decode($q['options_json'] ?? '{}', true) ?: [];
    unset($q['options_json']);
}
unset($q);
$introPages = ['reading-buddy' => 'reading-buddy-pengenalan.php', 'number-explorer' => 'number-explorer-pengenalan.php', 'writing-studio' => 'writing-studio-ayo-menulis.php'];
$backHref = $introPages[$activity['category']] ?? 'jelajahi-aktivitas.php';
$h = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="<?= $h($_SESSION['student_csrf']) ?>"><title>Latihan <?= $h($activity['name']) ?> · LEARNOVA</title><link rel="stylesheet" href="assets/css/global.css"><link rel="stylesheet" href="assets/css/pages/latihan.css"></head><body data-page="latihan"><main class="quiz-shell"><a href="<?= $h($backHref) ?>" class="quiz-back">← Kembali ke aktivitas</a><header class="quiz-heading"><span class="quiz-kicker">LATIHAN INTERAKTIF</span><h1><?= $h($activity['name']) ?></h1><p><?= $h($activity['description'] ?? '') ?></p></header><?php if (!$questions): ?><section class="quiz-card"><h2>Belum ada soal tersedia</h2><p>Admin belum mempublikasikan soal untuk aktivitas ini.</p></section><?php else: ?><section class="quiz-card" id="quiz" data-activity-id="<?= (int)$activity['id'] ?>" data-back-href="<?= $h($backHref) ?>"><div class="quiz-progress"><span id="quiz-progress-label">Soal 1 dari <?= count($questions) ?></span><div role="progressbar" aria-label="Kemajuan latihan" aria-valuemin="0" aria-valuemax="<?= count($questions) ?>" aria-valuenow="0" id="quiz-progressbar"><span id="quiz-progress-bar"></span></div></div><ol class="quiz-steps" id="quiz-steps" aria-label="Urutan soal"></ol><form id="quiz-form" novalidate><h2 id="question-text" tabindex="-1"></h2><fieldset class="quiz-fieldset"><legend class="quiz-sr">Pilihan jawaban</legend><div id="answer-options"></div></fieldset><label class="short-answer" id="short-answer-wrap" hidden>Jawaban<input id="short-answer" type="text" autocomplete="off" maxlength="500"></label><button class="quiz-primary" id="submit-answer" type="submit">Periksa Jawaban</button></form><div id="feedback" role="status" aria-live="polite"></div><p class="quiz-hint" id="quiz-nav-hint">Jawaban yang sudah diperiksa tersimpan dan tidak bisa diubah. Kamu tetap boleh kembali untuk meninjau soal sebelumnya.</p><div class="quiz-nav"><button class="quiz-secondary" id="prev-question" type="button" hidden>← Soal Sebelumnya</button><button class="quiz-primary" id="next-question" type="button" hidden>Soal Berikutnya →</button></div><div class="quiz-save" id="quiz-save" hidden><p id="quiz-save-message" role="status" aria-live="polite"></p><button class="quiz-primary" id="quiz-retry-save" type="button" hidden>Coba simpan lagi</button></div><section id="quiz-result" hidden tabindex="-1"><h2>Latihan selesai &amp; tersimpan!</h2><p id="score-text"></p><div class="quiz-nav"><button class="quiz-primary" id="quiz-restart" type="button">Ulangi latihan</button><a class="quiz-secondary" href="<?= $h($backHref) ?>">Kembali ke aktivitas</a></div></section></section><?php endif; ?></main><script>window.LEARNOVA_QUESTIONS=<?= json_encode($questions, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;</script><script src="assets/js/quiz.js"></script><script src="assets/js/learnova-v6-patch.js"></script><link rel="stylesheet" href="assets/css/learnova-v6-patch.css"></body></html>
