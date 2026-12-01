<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/student-auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function quiz_json(array $payload, int $status = 200): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['learner_id']) || ($_SESSION['user_role'] ?? 'learner') !== 'learner') {
    quiz_json(['ok' => false, 'saved' => false, 'error' => 'unauthenticated', 'message' => 'Sesi belajar berakhir. Masuk lagi agar hasil dapat disimpan.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') quiz_json(['ok' => false, 'error' => 'method_not_allowed'], 405);
if (empty($_SESSION['student_csrf']) || !hash_equals($_SESSION['student_csrf'], (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) {
    quiz_json(['ok' => false, 'saved' => false, 'error' => 'csrf', 'message' => 'Token keamanan tidak valid. Muat ulang halaman.'], 419);
}

require_once __DIR__ . '/../includes/learning-progress.php';

$data = json_decode((string)file_get_contents('php://input'), true) ?: [];
$action = (string)($data['action'] ?? '');
$activityId = (int)($data['activity_id'] ?? 0);
$learnerId = (int)$_SESSION['learner_id'];

$st = $pdo->prepare('SELECT id, slug, name, category FROM activities WHERE id = ? AND is_active = 1 LIMIT 1');
$st->execute([$activityId]);
$activity = $st->fetch(PDO::FETCH_ASSOC);
if (!$activity) quiz_json(['ok' => false, 'saved' => false, 'error' => 'invalid_activity', 'message' => 'Aktivitas tidak ditemukan atau tidak aktif.'], 422);

$runKey = 'a' . $activity['id'];
if (!isset($_SESSION['quiz_runs']) || !is_array($_SESSION['quiz_runs'])) $_SESSION['quiz_runs'] = [];

function quiz_norm(string $value): string { return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $value) ?? $value)); }

function quiz_options(array $q): array {
    if (($q['question_type'] ?? '') === 'true_false') return ['A' => 'Benar', 'B' => 'Salah'];
    $opts = json_decode((string)($q['options_json'] ?? ''), true);
    return is_array($opts) ? $opts : [];
}

function quiz_is_correct(array $q, string $answer): bool {
    $correct = quiz_norm((string)$q['correct_answer']);
    if (quiz_norm($answer) === $correct) return true;
    $opts = quiz_options($q);
    return isset($opts[$answer]) && quiz_norm((string)$opts[$answer]) === $correct;
}

function quiz_correct_label(array $q): string {
    $opts = quiz_options($q);
    $key = (string)$q['correct_answer'];
    return isset($opts[$key]) ? $key . '. ' . $opts[$key] : $key;
}

switch ($action) {
    case 'start':
        $_SESSION['quiz_runs'][$runKey] = ['answers' => [], 'saved' => null, 'started_at' => time()];
        quiz_json(['ok' => true]);

    case 'check':
        $questionId = (int)($data['question_id'] ?? 0);
        $answer = trim((string)($data['answer'] ?? ''));
        if ($answer === '' || mb_strlen($answer) > 500) quiz_json(['ok' => false, 'error' => 'empty_answer', 'message' => 'Pilih atau tulis jawaban terlebih dahulu.'], 422);
        $q = $pdo->prepare('SELECT id, question_type, options_json, correct_answer, explanation, points FROM questions WHERE id = ? AND activity_id = ? AND is_active = 1 LIMIT 1');
        $q->execute([$questionId, (int)$activity['id']]);
        $question = $q->fetch(PDO::FETCH_ASSOC);
        if (!$question) quiz_json(['ok' => false, 'error' => 'invalid_question'], 422);
        if (!isset($_SESSION['quiz_runs'][$runKey])) $_SESSION['quiz_runs'][$runKey] = ['answers' => [], 'saved' => null, 'started_at' => time()];
        $run = &$_SESSION['quiz_runs'][$runKey];
        if (!empty($run['saved'])) quiz_json(['ok' => false, 'error' => 'already_saved', 'message' => 'Latihan ini sudah tersimpan. Mulai ulang untuk mencoba lagi.'], 409);
        
        if (!isset($run['answers'][(string)$questionId])) {
            $run['answers'][(string)$questionId] = ['answer' => $answer, 'correct' => quiz_is_correct($question, $answer)];
        }
        $stored = $run['answers'][(string)$questionId];
        quiz_json([
            'ok' => true,
            'question_id' => $questionId,
            'answer' => $stored['answer'],
            'correct' => $stored['correct'],
            'explanation' => (string)($question['explanation'] ?? ''),
            'correct_answer_label' => $stored['correct'] ? '' : quiz_correct_label($question),
            'points' => (int)($question['points'] ?? 10),
        ]);

    case 'finish':
        $run = $_SESSION['quiz_runs'][$runKey] ?? null;
        if (!$run) quiz_json(['ok' => false, 'saved' => false, 'error' => 'no_run', 'message' => 'Sesi latihan tidak ditemukan. Muat ulang halaman dan coba lagi.'], 409);
        if (!empty($run['saved'])) quiz_json(['ok' => true, 'saved' => true, 'duplicate' => true] + $run['saved']); 
        $qs = $pdo->prepare('SELECT id, points FROM questions WHERE activity_id = ? AND is_active = 1');
        $qs->execute([(int)$activity['id']]);
        $all = $qs->fetchAll(PDO::FETCH_ASSOC);
        $total = count($all); $correct = 0; $score = 0; $maxScore = 0; $missing = 0;
        foreach ($all as $row) {
            $points = (int)($row['points'] ?? 10); $maxScore += $points;
            $ans = $run['answers'][(string)$row['id']] ?? null;
            if ($ans === null) { $missing++; continue; }
            if ($ans['correct']) { $correct++; $score += $points; }
        }
        if ($total === 0) quiz_json(['ok' => false, 'saved' => false, 'error' => 'no_questions'], 422);
        if ($missing > 0) quiz_json(['ok' => false, 'saved' => false, 'error' => 'incomplete', 'missing' => $missing, 'message' => "Masih ada {$missing} soal yang belum dijawab."], 422);
        $percent = round($correct / $total * 100, 2);
        $progressSlug = 'latihan.php?activity=' . $activity['slug'];
        try {
            ensure_learning_attempt_user_column($pdo);
            ensure_learning_attempt_stars_column($pdo);
            ensure_learner_activity_progress_table($pdo);
            $pdo->beginTransaction();
            $ins = $pdo->prepare('INSERT INTO learning_attempts(user_id,learner_name,activity_id,total_questions,correct_count,score,stars_awarded) VALUES(?,?,?,?,?,?,?)');
            $ins->execute([$learnerId, (string)($_SESSION['learner_name'] ?? ''), (int)$activity['id'], $total, $correct, $percent, $correct]);
            $attemptId = (int)$pdo->lastInsertId();
            $up = $pdo->prepare("INSERT INTO learner_activity_progress(user_id,activity_slug,category,progress_percent,completed_count,last_completed_at)
                VALUES(?,?,?,100,1,CURRENT_TIMESTAMP)
                ON DUPLICATE KEY UPDATE progress_percent=100,completed_count=completed_count+1,last_completed_at=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP");
            $up->execute([$learnerId, $progressSlug, (string)$activity['category']]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            quiz_json(['ok' => false, 'saved' => false, 'error' => 'save_failed', 'message' => 'Hasil belum tersimpan karena server sedang bermasalah. Coba simpan lagi.'], 500);
        }
        $result = ['attempt_id' => $attemptId, 'total_questions' => $total, 'correct_count' => $correct, 'score' => $score, 'max_score' => $maxScore, 'percent' => $percent, 'activity_slug' => $progressSlug];
        $_SESSION['quiz_runs'][$runKey]['saved'] = $result;
        quiz_json(['ok' => true, 'saved' => true] + $result);

    default:
        quiz_json(['ok' => false, 'error' => 'invalid_action'], 422);
}
