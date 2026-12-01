<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/student-auth.php';
require_student();
require_once __DIR__.'/../includes/learning-progress.php';
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['saved'=>false,'error'=>'method_not_allowed']);exit;}
$d=json_decode(file_get_contents('php://input'),true)??[];
ensure_learning_attempt_user_column($pdo);
ensure_learning_attempt_stars_column($pdo);
ensure_learner_activity_progress_table($pdo);
$activity=(int)($d['activity_id']??0);
$categorySlug=(string)($d['activity_slug']??'');
if($activity<=0 && $categorySlug!==''){
    $find=$pdo->prepare('SELECT id FROM activities WHERE slug=? LIMIT 1');
    $find->execute([$categorySlug]);$activity=(int)$find->fetchColumn();
}
if($activity<=0){http_response_code(422);echo json_encode(['saved'=>false,'error'=>'invalid_activity']);exit;}
$total=max(0,(int)($d['total_questions']??0));
$correct=max(0,min($total,(int)($d['correct_count']??0)));
$score=$total>0?round(($correct/$total)*100,2):0.0;
$starsAwarded=array_key_exists('stars_awarded',$d)?max(0,min(30,(int)$d['stars_awarded'])):2;
$pageSlug=basename((string)($d['activity_page']??''));
$catalog=learner_activity_catalog();
if(!isset($catalog[$pageSlug])){
    $referer=(string)($_SERVER['HTTP_REFERER']??'');
    $candidate=basename((string)(parse_url($referer,PHP_URL_PATH)?:''));
    $pageSlug=isset($catalog[$candidate])?$candidate:'';
}
try{
    $pdo->beginTransaction();
    $st=$pdo->prepare('INSERT INTO learning_attempts(user_id,learner_name,activity_id,total_questions,correct_count,score,stars_awarded) VALUES(?,?,?,?,?,?,?)');
    $st->execute([(int)$_SESSION['learner_id'],(string)($_SESSION['learner_name']??''),$activity,$total,$correct,$score,$starsAwarded]);
    $activityCategoryQ=$pdo->prepare('SELECT category FROM activities WHERE id=? LIMIT 1');
    $activityCategoryQ->execute([$activity]);
    $activityCategory=(string)$activityCategoryQ->fetchColumn();
    $progressSlug=isset($catalog[$pageSlug])?$pageSlug:$categorySlug;
    if($progressSlug!=='' && in_array($activityCategory,['reading-buddy','number-explorer','writing-studio'],true)){
        $up=$pdo->prepare("INSERT INTO learner_activity_progress(user_id,activity_slug,category,progress_percent,completed_count,last_completed_at)
            VALUES(?,?,?,100,1,CURRENT_TIMESTAMP)
            ON DUPLICATE KEY UPDATE progress_percent=100,completed_count=completed_count+1,last_completed_at=CURRENT_TIMESTAMP,updated_at=CURRENT_TIMESTAMP");
        $up->execute([(int)$_SESSION['learner_id'],$progressSlug,$activityCategory]);
    }
    $pdo->commit();
    echo json_encode(['saved'=>true]);
}catch(Throwable $e){
    if($pdo->inTransaction())$pdo->rollBack();
    http_response_code(500);echo json_encode(['saved'=>false,'error'=>'save_failed']);
}
