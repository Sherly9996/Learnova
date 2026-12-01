<?php
declare(strict_types=1);
require_once __DIR__ . '/student-auth.php';
require_once __DIR__ . '/../config/database.php';

function ensure_learning_attempt_user_column(PDO $pdo): void {
    $check = $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'learning_attempts' AND COLUMN_NAME = 'user_id'");
    if ((int)$check->fetchColumn() === 0) {
        $pdo->exec('ALTER TABLE learning_attempts ADD COLUMN user_id INT UNSIGNED NULL AFTER id, ADD INDEX idx_attempt_user (user_id)');
    }
}
function ensure_learning_attempt_stars_column(PDO $pdo): void {
    $check = $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'learning_attempts' AND COLUMN_NAME = 'stars_awarded'");
    if ((int)$check->fetchColumn() === 0) {
        $pdo->exec('ALTER TABLE learning_attempts ADD COLUMN stars_awarded SMALLINT UNSIGNED NULL AFTER score');
    }
}
function ensure_learner_activity_progress_table(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS learner_activity_progress (
        user_id INT UNSIGNED NOT NULL,
        activity_slug VARCHAR(100) NOT NULL,
        category ENUM('reading-buddy','number-explorer','writing-studio') NOT NULL,
        started_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        progress_percent TINYINT UNSIGNED NOT NULL DEFAULT 10,
        completed_count INT UNSIGNED NOT NULL DEFAULT 0,
        last_completed_at TIMESTAMP NULL DEFAULT NULL,
        PRIMARY KEY (user_id, activity_slug),
        INDEX idx_learner_activity_category (user_id, category),
        INDEX idx_learner_activity_updated (user_id, updated_at),
        CONSTRAINT fk_learner_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");
    $columns = [
        'progress_percent' => "ALTER TABLE learner_activity_progress ADD COLUMN progress_percent TINYINT UNSIGNED NOT NULL DEFAULT 10",
        'completed_count' => "ALTER TABLE learner_activity_progress ADD COLUMN completed_count INT UNSIGNED NOT NULL DEFAULT 0",
        'last_completed_at' => "ALTER TABLE learner_activity_progress ADD COLUMN last_completed_at TIMESTAMP NULL DEFAULT NULL"
    ];
    foreach ($columns as $column => $sql) {
        $q = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='learner_activity_progress' AND COLUMN_NAME=?");
        $q->execute([$column]);
        if ((int)$q->fetchColumn() === 0) $pdo->exec($sql);
    }
}
function learner_activity_catalog(): array {
    return [
        'reading-buddy'=>['name'=>'Reading Buddy','category'=>'reading-buddy','url'=>'reading-buddy-pengenalan.php'],
        'number-explorer'=>['name'=>'Number Explorer','category'=>'number-explorer','url'=>'number-explorer-pengenalan.php'],
        'writing-studio'=>['name'=>'Writing Studio','category'=>'writing-studio','url'=>'writing-studio-ayo-menulis.php'],
        'reading-buddy-pengenalan.php'=>['name'=>'Reading Buddy: Pengenalan','category'=>'reading-buddy'],
        'reading-buddy-baca-cerita.php'=>['name'=>'Reading Buddy: Petualangan Kiki & Kupu-Kupu','category'=>'reading-buddy'],
        'reading-buddy-yuk-ingat-ceritanya.php'=>['name'=>'Reading Buddy: Yuk Ingat Ceritanya','category'=>'reading-buddy'],
        'hasil-reading-buddy.php'=>['name'=>'Hasil Reading Buddy','category'=>'reading-buddy'],
        'number-explorer-pengenalan.php'=>['name'=>'Number Explorer: Pengenalan','category'=>'number-explorer'],
        'number-explorer-ayo-belajar-penjumlahan.php'=>['name'=>'Number Explorer: Penjumlahan','category'=>'number-explorer'],
        'number-explorer-belajar-pengurangan.php'=>['name'=>'Number Explorer: Pengurangan','category'=>'number-explorer'],
        'hasil-number-explorer.php'=>['name'=>'Hasil Number Explorer','category'=>'number-explorer'],
        'writing-studio-ayo-menulis.php'=>['name'=>'Writing Studio: Ayo Menulis','category'=>'writing-studio'],
        'writing-studio-susun-kata-bola.php'=>['name'=>'Writing Studio: Menyusun Kata BOLA','category'=>'writing-studio'],
        'writing-studio-menulis-terpandu.php'=>['name'=>'Writing Studio: Menulis Terpandu','category'=>'writing-studio'],
        'writing-studio-latihan-menulis-huruf.php'=>['name'=>'Writing Studio: Latihan Huruf','category'=>'writing-studio'],
        'hasil-writing-studio.php'=>['name'=>'Hasil Writing Studio','category'=>'writing-studio']
    ];
}
function learner_progress(PDO $pdo, int $learnerId): array {
    date_default_timezone_set('Asia/Jakarta');
    ensure_learning_attempt_user_column($pdo);
    ensure_learning_attempt_stars_column($pdo);
    ensure_learner_activity_progress_table($pdo);

    $q = $pdo->prepare("SELECT a.category, COUNT(la.id) AS attempts,
        COALESCE(SUM(COALESCE(la.stars_awarded,la.correct_count)),0) AS stars,
        COALESCE(SUM(la.total_questions),0) AS questions
        FROM learning_attempts la JOIN activities a ON a.id=la.activity_id
        WHERE la.user_id=? GROUP BY a.category");
    $q->execute([$learnerId]);
    $by = [
        'reading-buddy'=>['attempts'=>0,'stars'=>0,'questions'=>0,'started'=>0],
        'number-explorer'=>['attempts'=>0,'stars'=>0,'questions'=>0,'started'=>0],
        'writing-studio'=>['attempts'=>0,'stars'=>0,'questions'=>0,'started'=>0]
    ];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $key=$row['category'];
        if (isset($by[$key])) $by[$key]=['attempts'=>(int)$row['attempts'],'stars'=>(int)$row['stars'],'questions'=>(int)$row['questions'],'started'=>0];
    }

    $progressQ=$pdo->prepare('SELECT activity_slug,category,started_at,updated_at,progress_percent,completed_count,last_completed_at FROM learner_activity_progress WHERE user_id=? ORDER BY updated_at DESC');
    $progressQ->execute([$learnerId]);
    $catalog=learner_activity_catalog();
    
    try{
        foreach($pdo->query('SELECT slug,name,category FROM activities')->fetchAll(PDO::FETCH_ASSOC) as $act){
            $catalog['latihan.php?activity='.$act['slug']]=['name'=>'Latihan: '.$act['name'],'category'=>$act['category']];
        }
    }catch(Throwable $e){}
    $activityProgress=[]; $recentStarted=[];
    foreach($progressQ->fetchAll(PDO::FETCH_ASSOC) as $row){
        $slug=(string)$row['activity_slug']; $category=(string)$row['category'];
        if(isset($by[$category])) $by[$category]['started']++;
        $percent=max(0,min(100,(int)$row['progress_percent']));
        $activityProgress[$slug]=[
            'activity_slug'=>$slug,'category'=>$category,'progress_percent'=>$percent,
            'completed_count'=>(int)$row['completed_count'],'started_at'=>$row['started_at'],
            'updated_at'=>$row['updated_at'],'last_completed_at'=>$row['last_completed_at']
        ];
        $meta=$catalog[$slug]??['name'=>ucwords(str_replace(['-','.php'],[' ',''],$slug)),'category'=>$category];
        $recentStarted[]=[
            'activity_slug'=>$slug,'name'=>$meta['name'],'category'=>$category,
            'url'=>(string)($meta['url']??$slug),'progress_percent'=>$percent,'completed_count'=>(int)$row['completed_count'],
            'updated_at'=>$row['updated_at'],'started_at'=>$row['started_at']
        ];
    }

    $datesQ=$pdo->prepare('SELECT DISTINCT DATE(created_at) AS day FROM learning_attempts WHERE user_id=? ORDER BY day DESC');
    $datesQ->execute([$learnerId]); $dates=array_column($datesQ->fetchAll(PDO::FETCH_ASSOC),'day');
    $streak=0; $expected=new DateTimeImmutable('today');
    foreach($dates as $day){
        $d=new DateTimeImmutable((string)$day);
        if($d->format('Y-m-d')===$expected->format('Y-m-d')){$streak++;$expected=$expected->modify('-1 day');}
        elseif($streak===0 && $d->format('Y-m-d')===$expected->modify('-1 day')->format('Y-m-d')){$streak++;$expected=$d->modify('-1 day');}
        else break;
    }

    $totalAttempts=array_sum(array_column($by,'attempts'));
    $totalStars=array_sum(array_column($by,'stars'));
    $targets=['reading-buddy'=>8,'number-explorer'=>8,'writing-studio'=>5];
    $totalProgress=0;
    foreach($targets as $cat=>$target)$totalProgress+=min(100,(int)round($by[$cat]['attempts']/$target*100));
    $totalProgress=(int)round($totalProgress/3);

    $recentQ=$pdo->prepare('SELECT a.name,a.category,la.correct_count,la.total_questions,la.created_at,la.stars_awarded FROM learning_attempts la JOIN activities a ON a.id=la.activity_id WHERE la.user_id=? ORDER BY la.created_at DESC LIMIT 10');
    $recentQ->execute([$learnerId]); $recent=$recentQ->fetchAll(PDO::FETCH_ASSOC);
    foreach($recent as &$item){$item['correct_count']=(int)$item['correct_count'];$item['total_questions']=(int)$item['total_questions'];$item['stars_awarded']=(int)($item['stars_awarded']??$item['correct_count']);}unset($item);

    return ['stars'=>$totalStars,'activities'=>$totalAttempts,'streak'=>$streak,'progress'=>$totalProgress,
        'studios'=>$by,'recent'=>$recent,'recent_started'=>array_slice($recentStarted,0,5),
        'activity_progress'=>$activityProgress];
}
