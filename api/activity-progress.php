<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/student-auth.php';
require_student();
require_once __DIR__ . '/../includes/learning-progress.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['saved'=>false,'error'=>'method_not_allowed']); exit; }
$data=json_decode(file_get_contents('php://input'),true)?:[];
$slug=basename((string)($data['activity_slug']??''));
$catalog=learner_activity_catalog();
if(!isset($catalog[$slug])){http_response_code(422);echo json_encode(['saved'=>false,'error'=>'invalid_activity']);exit;}
try{
    ensure_learner_activity_progress_table($pdo);
    $stmt=$pdo->prepare("INSERT INTO learner_activity_progress(user_id,activity_slug,category,progress_percent)
        VALUES(?,?,?,10) ON DUPLICATE KEY UPDATE
        progress_percent=GREATEST(progress_percent,10),updated_at=CURRENT_TIMESTAMP");
    $stmt->execute([(int)$_SESSION['learner_id'],$slug,$catalog[$slug]['category']]);
    echo json_encode(['saved'=>true]);
}catch(Throwable $e){http_response_code(500);echo json_encode(['saved'=>false,'error'=>'save_failed']);}
