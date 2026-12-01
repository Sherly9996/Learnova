<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/student-auth.php';
require_student();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS stories (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        slug VARCHAR(100) NOT NULL UNIQUE,
        title VARCHAR(180) NOT NULL,
        story_text TEXT NOT NULL,
        alt_text VARCHAR(255) NULL,
        cover_image VARCHAR(255) NOT NULL DEFAULT 'assets/images/generated/AZ.png',
        questions_json JSON NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        sort_order INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    $seed=require __DIR__ . '/../includes/stories-seed.php';
    $ins=$pdo->prepare('INSERT IGNORE INTO stories(slug,title,story_text,alt_text,cover_image,questions_json,is_active,sort_order) VALUES(?,?,?,?,?,?,1,?)');
    foreach($seed as $item){
        $ins->execute([$item['slug'],$item['title'],$item['story_text'],$item['alt_text'],$item['cover_image'],json_encode($item['questions'],JSON_UNESCAPED_UNICODE),$item['sort_order']]);
    }
    $q=$pdo->query('SELECT slug,title,story_text,alt_text,cover_image,questions_json FROM stories WHERE is_active=1 ORDER BY sort_order,id');
    $rows=$q->fetchAll(PDO::FETCH_ASSOC);
    foreach($rows as &$row){
        $row['questions']=json_decode((string)($row['questions_json']??'[]'),true)?:[];
        $row['text']=(string)($row['story_text']??'');
        unset($row['questions_json'],$row['story_text']);
        if(!preg_match('#^assets/images/generated/[A-Z]{1,2}\.png$#',(string)$row['cover_image']))$row['cover_image']='assets/images/generated/AZ.png';
        $row['alt']=$row['alt_text']??$row['title'];
        unset($row['alt_text']);
    }unset($row);
    echo json_encode(['ok'=>true,'stories'=>$rows],JSON_UNESCAPED_UNICODE);
}catch(Throwable $e){
    http_response_code(500);echo json_encode(['ok'=>false,'message'=>'Cerita belum dapat dimuat dari database.']);
}
