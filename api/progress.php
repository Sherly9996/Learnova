<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/student-auth.php';
require_student();
require_once __DIR__ . '/../includes/learning-progress.php';
header('Content-Type: application/json; charset=utf-8');
try {
    echo json_encode(['ok'=>true,'user_id'=>(int)$_SESSION['learner_id'],'name'=>$_SESSION['learner_name']??'Sahabat Learnova',
        'progress'=>learner_progress($pdo,(int)$_SESSION['learner_id'])],JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);echo json_encode(['ok'=>false,'message'=>'Progres belum dapat dimuat.']);
}
