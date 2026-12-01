<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/student-auth.php';
require_student();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/profile-schema.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

ensure_profile_columns($pdo);
$defaults=['friendlyFont'=>false,'warmBackground'=>false,'lineGuide'=>false,'readAloud'=>true];
function clean_profile_preferences($input,$defaults){
    $out=$defaults;
    if(is_array($input)){
        foreach(array_keys($defaults) as $key)if(array_key_exists($key,$input))$out[$key]=(bool)$input[$key];
    }
    return $out;
}
function valid_avatar_path(string $path): bool { return preg_match('#^assets/images/generated/[A-Z]{1,2}\.png$#',$path)===1; }

$select=$pdo->prepare('SELECT display_name,avatar_url,accessibility_preferences,learning_categories FROM users WHERE id=? AND is_active=1 AND role="learner" LIMIT 1');

if($_SERVER['REQUEST_METHOD']==='GET'){
    $select->execute([(int)$_SESSION['learner_id']]);$row=$select->fetch(PDO::FETCH_ASSOC);
    if(!$row){http_response_code(404);echo json_encode(['success'=>false,'message'=>'Profil tidak ditemukan.']);exit;}
    $prefs=json_decode((string)($row['accessibility_preferences']??''),true);
    $avatar=(string)($row['avatar_url']??'');
    $_SESSION['learner_avatar']=$avatar;
    echo json_encode([
        'success'=>true,
        'display_name'=>$row['display_name'],
        'avatar_url'=>valid_avatar_path($avatar)?$avatar:'',
        'categories'=>clean_learning_categories($row['learning_categories']??null),
        'preferences'=>clean_profile_preferences($prefs,$defaults),
        'csrf_token'=>$_SESSION['student_csrf']??''
    ],JSON_UNESCAPED_UNICODE);exit;
}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['success'=>false,'message'=>'Method tidak didukung.']);exit;}
if(empty($_SESSION['student_csrf'])||!hash_equals($_SESSION['student_csrf'],(string)($_SERVER['HTTP_X_CSRF_TOKEN']??''))){
    http_response_code(419);echo json_encode(['success'=>false,'message'=>'Token keamanan tidak valid. Muat ulang halaman.']);exit;
}
$data=json_decode(file_get_contents('php://input'),true)?:[];
$select->execute([(int)$_SESSION['learner_id']]);$current=$select->fetch(PDO::FETCH_ASSOC);
if(!$current){http_response_code(404);echo json_encode(['success'=>false,'message'=>'Profil tidak ditemukan.']);exit;}

$name=trim((string)($data['display_name']??$current['display_name']));
$currentAvatar=(string)($current['avatar_url']??'');
$avatar=trim((string)(array_key_exists('avatar_url',$data)?$data['avatar_url']:(valid_avatar_path($currentAvatar)?$currentAvatar:'')));
if($name===''||mb_strlen($name)>120){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Nama wajib diisi dan maksimal 120 karakter.']);exit;}
if($avatar!==''&&!valid_avatar_path($avatar)){
    http_response_code(422);echo json_encode(['success'=>false,'message'=>'Avatar harus menggunakan file lokal LEARNOVA.']);exit;
}
if(array_key_exists('categories',$data)&&!is_array($data['categories'])){
    http_response_code(422);echo json_encode(['success'=>false,'message'=>'Format kategori belajar tidak valid.']);exit;
}
$categories=array_key_exists('categories',$data)?clean_learning_categories($data['categories']):clean_learning_categories($current['learning_categories']??null);
$oldPrefs=json_decode((string)($current['accessibility_preferences']??''),true);
$prefs=clean_profile_preferences(array_key_exists('preferences',$data)?$data['preferences']:$oldPrefs,$defaults);
try{
    $save=$pdo->prepare('UPDATE users SET display_name=?,avatar_url=?,accessibility_preferences=?,learning_categories=? WHERE id=? AND role="learner" AND is_active=1');
    $save->execute([$name,$avatar!==''?$avatar:null,json_encode($prefs,JSON_UNESCAPED_UNICODE),json_encode($categories,JSON_UNESCAPED_UNICODE),(int)$_SESSION['learner_id']]);
    
    $select->execute([(int)$_SESSION['learner_id']]);$saved=$select->fetch(PDO::FETCH_ASSOC)?:[];
    $savedName=(string)($saved['display_name']??$name);
    $savedAvatar=(string)($saved['avatar_url']??'');
    $_SESSION['learner_name']=$savedName;$_SESSION['user_name']=$savedName;$_SESSION['learner_avatar']=$savedAvatar;
    echo json_encode([
        'success'=>true,
        'display_name'=>$savedName,
        'avatar_url'=>valid_avatar_path($savedAvatar)?$savedAvatar:'',
        'categories'=>clean_learning_categories($saved['learning_categories']??null),
        'preferences'=>clean_profile_preferences(json_decode((string)($saved['accessibility_preferences']??''),true),$defaults)
    ],JSON_UNESCAPED_UNICODE);
}catch(Throwable $e){http_response_code(500);echo json_encode(['success'=>false,'message'=>'Profil belum berhasil disimpan.']);}
