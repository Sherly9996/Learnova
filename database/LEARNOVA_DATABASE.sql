CREATE DATABASE IF NOT EXISTS learnova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE learnova;
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  display_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  avatar_url VARCHAR(2048) NULL,
  accessibility_preferences JSON NULL,
  role ENUM('learner','admin') NOT NULL DEFAULT 'learner',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role (role),
  INDEX idx_users_active (is_active)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS activities (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(80) NOT NULL UNIQUE, name VARCHAR(140) NOT NULL, category ENUM('reading-buddy','number-explorer','writing-studio') NOT NULL, description TEXT NULL, age_range VARCHAR(50) NULL, is_active TINYINT(1) NOT NULL DEFAULT 1, sort_order INT NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS questions (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, activity_id INT UNSIGNED NOT NULL, question_text TEXT NOT NULL, question_type ENUM('multiple_choice','true_false','short_answer') NOT NULL DEFAULT 'multiple_choice', options_json JSON NULL, correct_answer TEXT NOT NULL, explanation TEXT NULL, difficulty ENUM('easy','medium','hard') NOT NULL DEFAULT 'easy', points SMALLINT UNSIGNED NOT NULL DEFAULT 10, is_active TINYINT(1) NOT NULL DEFAULT 1, sort_order INT NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, CONSTRAINT fk_questions_activity FOREIGN KEY(activity_id) REFERENCES activities(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS learning_attempts (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, learner_name VARCHAR(120) NULL, activity_id INT UNSIGNED NOT NULL, total_questions SMALLINT UNSIGNED NOT NULL, correct_count SMALLINT UNSIGNED NOT NULL, score DECIMAL(5,2) NOT NULL, stars_awarded SMALLINT UNSIGNED NULL, duration_seconds INT UNSIGNED NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_attempt_user (user_id), CONSTRAINT fk_attempt_activity FOREIGN KEY(activity_id) REFERENCES activities(id) ON DELETE CASCADE) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stories (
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
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS learner_activity_progress (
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
  CONSTRAINT fk_learner_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
INSERT IGNORE INTO activities(slug,name,category,description,age_range,sort_order) VALUES
('reading-buddy','Reading Buddy','reading-buddy','Membaca cerita dengan latihan pemahaman yang ramah audio dan visual.','7–9 Tahun',1),
('number-explorer','Number Explorer','number-explorer','Belajar angka melalui visualisasi dan soal matematika bertahap.','6–8 Tahun',2),
('writing-studio','Writing Studio','writing-studio','Latihan menyusun kata dan menulis dengan langkah santai.','8–11 Tahun',3);
INSERT IGNORE INTO stories(slug,title,story_text,alt_text,cover_image,questions_json,is_active,sort_order) VALUES
('kiki-dan-kupu-kupu','Kiki dan Kupu-Kupu','Pagi itu, Kiki berjalan di taman bersama Ibu. Ia melihat kupu-kupu berwarna jingga hinggap di bunga kuning. Kiki mengamati dari jauh agar kupu-kupu tidak terbang.','Anak mengamati kupu-kupu di taman','assets/images/generated/AZ.png','[["Apa yang dilihat Kiki di taman?",["Kupu-kupu jingga","Seekor ikan","Burung biru"],0,"Kiki melihat kupu-kupu berwarna jingga."],["Di mana kupu-kupu hinggap?",["Di atas batu","Di bunga kuning","Di dalam rumah"],1,"Kupu-kupu hinggap di bunga kuning."],["Mengapa Kiki mengamati dari jauh?",["Agar kupu-kupu tidak terbang","Agar cepat pulang","Karena ia sedang tidur"],0,"Kiki menjaga jarak supaya kupu-kupu tetap hinggap."],["Kapan Kiki pergi ke taman?",["Malam hari","Pagi hari","Saat hujan deras"],1,"Cerita dimulai pada pagi hari."]]',1,1),
('bimo-membantu-di-dapur','Bimo Membantu di Dapur','Bimo membantu Ayah menyiapkan sarapan. Ia mencuci tomat, lalu meletakkannya di mangkuk. Setelah itu, Bimo membawa sendok ke meja makan.','Anak membantu menyiapkan sarapan di dapur','assets/images/generated/BA.png','[["Siapa yang dibantu Bimo?",["Kakak","Ayah","Temannya"],1,"Bimo membantu Ayah menyiapkan sarapan."],["Apa yang dicuci Bimo?",["Tomat","Sepatu","Buku"],0,"Bimo mencuci tomat sebelum meletakkannya di mangkuk."],["Apa yang dilakukan Bimo setelah meletakkan tomat?",["Pergi bermain","Membawa sendok ke meja","Menyiram tanaman"],1,"Setelah tomat masuk mangkuk, Bimo membawa sendok ke meja."],["Kegiatan Bimo menunjukkan sikap apa?",["Suka membantu","Mudah menyerah","Tidak peduli"],0,"Bimo menunjukkan sikap suka membantu keluarga."]]',1,2),
('payung-merah-sari','Payung Merah Sari','Saat pulang sekolah, langit menjadi gelap dan hujan turun. Sari membuka payung merah yang dibawanya. Ia berjalan pelan melewati genangan air agar sepatunya tidak basah.','Anak memakai payung merah saat hujan','assets/images/generated/BB.png','[["Apa warna payung Sari?",["Biru","Merah","Hijau"],1,"Sari membawa payung merah."],["Mengapa Sari membuka payung?",["Karena hujan turun","Karena matahari terik","Karena ingin bermain bola"],0,"Sari membuka payung untuk melindungi diri dari hujan."],["Bagaimana Sari berjalan melewati genangan?",["Berlari cepat","Melompat ke jalan","Berjalan pelan"],2,"Sari berjalan pelan agar sepatunya tidak basah."],["Apa yang mungkin terjadi jika Sari tidak memakai payung?",["Ia bisa kehujanan","Langit menjadi cerah","Hujan berhenti"],0,"Tanpa payung, Sari mungkin akan kehujanan."]]',1,3),
('taman-kecil-raka','Taman Kecil Raka','Raka menanam tiga biji bunga di pot. Setiap pagi, ia menyiram tanah dengan sedikit air. Beberapa hari kemudian, tunas hijau mulai tumbuh dan Raka merasa senang.','Anak menyiram pot bunga yang mulai tumbuh','assets/images/generated/BC.png','[["Apa yang ditanam Raka?",["Biji bunga","Biji jagung","Pohon besar"],0,"Raka menanam tiga biji bunga di pot."],["Kapan Raka menyiram tanaman?",["Setiap pagi","Setiap tengah malam","Hanya hari Minggu"],0,"Raka menyiram tanah setiap pagi."],["Apa yang muncul beberapa hari kemudian?",["Buah merah","Tunas hijau","Batu kecil"],1,"Tunas hijau mulai tumbuh beberapa hari kemudian."],["Mengapa Raka merasa senang?",["Potnya pecah","Tunas mulai tumbuh","Ia berhenti menyiram"],1,"Raka senang melihat tanamannya mulai tumbuh."]]',1,4),
('luna-dan-buku-cerita','Luna dan Buku Cerita','Luna meminjam buku cerita tentang laut dari perpustakaan. Di rumah, ia membaca tentang penyu yang berenang menuju pantai. Setelah selesai, Luna mengembalikan buku ke tas agar tidak rusak.','Anak membaca buku cerita tentang laut','assets/images/generated/BD.png','[["Dari mana Luna meminjam buku?",["Dari perpustakaan","Dari pasar","Dari taman"],0,"Luna meminjam buku dari perpustakaan."],["Buku itu bercerita tentang apa?",["Kendaraan","Laut dan penyu","Kue cokelat"],1,"Buku itu menceritakan laut dan penyu."],["Ke mana penyu berenang?",["Menuju pantai","Menuju gunung","Menuju sekolah"],0,"Penyu berenang menuju pantai."],["Mengapa Luna menyimpan buku dengan hati-hati?",["Agar buku tidak rusak","Agar bukunya hilang","Agar tidak perlu membaca"],0,"Luna menjaga buku agar tidak rusak."]]',1,5),
('piko-mencari-sarang','Piko Mencari Sarang','Piko adalah burung kecil yang tinggal di pohon mangga. Sore hari, angin bertiup kencang dan Piko terbang kembali ke sarangnya. Ia beristirahat di sana sampai angin menjadi tenang.','Burung kecil kembali ke sarang di pohon','assets/images/generated/BE.png','[["Di pohon apa Piko tinggal?",["Pohon kelapa","Pohon mangga","Pohon pinus"],1,"Piko tinggal di pohon mangga."],["Kapan angin bertiup kencang?",["Sore hari","Pagi sekali","Tengah malam"],0,"Angin bertiup kencang pada sore hari."],["Ke mana Piko terbang saat angin kencang?",["Ke sungai","Ke sarangnya","Ke kelas"],1,"Piko kembali ke sarangnya untuk berlindung."],["Apa yang dilakukan Piko sampai angin tenang?",["Beristirahat","Mencari ikan","Membangun rumah baru"],0,"Piko beristirahat di sarang sampai angin tenang."]]',1,6),
('bekal-nisa','Bekal Nisa','Nisa membawa bekal roti dan pisang ke sekolah. Saat istirahat, ia melihat temannya, Dodi, lupa membawa makanan. Nisa membagi satu pisangnya kepada Dodi, lalu mereka makan bersama.','Dua anak berbagi bekal saat istirahat','assets/images/generated/BF.png','[["Apa bekal yang dibawa Nisa?",["Roti dan pisang","Nasi dan sup","Susu dan biskuit"],0,"Nisa membawa roti dan pisang."],["Siapa yang lupa membawa makanan?",["Nisa","Dodi","Guru"],1,"Dodi lupa membawa makanan."],["Apa yang dibagikan Nisa?",["Satu pisang","Satu buku","Satu botol air"],0,"Nisa membagikan satu pisangnya kepada Dodi."],["Sikap Nisa dalam cerita adalah ...",["Pemarah","Suka berbagi","Tidak sabar"],1,"Nisa menunjukkan sikap suka berbagi."]]',1,7),
('kereta-mainan-edo','Kereta Mainan Edo','Edo merakit kereta mainan dari balok warna-warni. Ia memasang empat roda, lalu menghubungkan gerbong kecil di belakang lokomotif. Setelah selesai, Edo mendorong kereta itu di lantai.','Anak merakit kereta mainan dari balok','assets/images/generated/BG.png','[["Dari apa Edo merakit kereta?",["Balok warna-warni","Kertas basah","Daun kering"],0,"Edo merakit kereta dari balok warna-warni."],["Berapa roda yang dipasang Edo?",["Dua roda","Empat roda","Enam roda"],1,"Edo memasang empat roda."],["Apa yang Edo hubungkan di belakang lokomotif?",["Gerbong kecil","Layangan","Kapal"],0,"Edo menghubungkan gerbong kecil di belakang lokomotif."],["Apa yang dilakukan Edo setelah selesai merakit?",["Mendorong kereta di lantai","Menyimpan balok di luar","Mengecat dinding"],0,"Setelah selesai, Edo mendorong kereta mainannya di lantai."]]',1,8);

INSERT INTO questions(activity_id,question_text,question_type,options_json,correct_answer,explanation,difficulty,points,is_active,sort_order)
SELECT a.id,'Siapa nama tokoh utama dalam cerita Petualangan Membaca Bersama Kiki?','multiple_choice',JSON_OBJECT('A','Kiki','B','Beni','C','Lala','D','Rani'),'A','Tokoh utama dalam cerita ini adalah Kiki.','easy',10,1,1 FROM activities a WHERE a.slug='reading-buddy' AND NOT EXISTS(SELECT 1 FROM questions q WHERE q.activity_id=a.id);
INSERT INTO questions(activity_id,question_text,question_type,options_json,correct_answer,explanation,difficulty,points,is_active,sort_order)
SELECT a.id,'Kiki melihat kupu-kupu berwarna apa?','multiple_choice',JSON_OBJECT('A','Biru','B','Jingga','C','Ungu','D','Merah'),'B','Dalam cerita, kupu-kupu berwarna jingga hinggap di bunga kuning.','easy',10,1,2 FROM activities a WHERE a.slug='reading-buddy' AND NOT EXISTS(SELECT 1 FROM questions q WHERE q.activity_id=a.id AND q.sort_order=2);
INSERT INTO questions(activity_id,question_type,question_text,options_json,correct_answer,explanation,difficulty,points,is_active,sort_order)
SELECT a.id,'multiple_choice','Berapa hasil penjumlahan 3 + 2?',JSON_OBJECT('A','4','B','5','C','6','D','7'),'B','Tiga ditambah dua sama dengan lima.','easy',10,1,1 FROM activities a WHERE a.slug='number-explorer' AND NOT EXISTS(SELECT 1 FROM questions q WHERE q.activity_id=a.id);
INSERT INTO questions(activity_id,question_type,question_text,options_json,correct_answer,explanation,difficulty,points,is_active,sort_order)
SELECT a.id,'multiple_choice','Ada 4 balok, lalu ditambah 1 balok. Berapa jumlah balok sekarang?',JSON_OBJECT('A','4','B','5','C','6','D','3'),'B','Empat ditambah satu menjadi lima.','easy',10,1,2 FROM activities a WHERE a.slug='number-explorer' AND NOT EXISTS(SELECT 1 FROM questions q WHERE q.activity_id=a.id AND q.sort_order=2);
INSERT INTO questions(activity_id,question_type,question_text,options_json,correct_answer,explanation,difficulty,points,is_active,sort_order)
SELECT a.id,'multiple_choice','Suku kata manakah yang dapat melengkapi kata BA _ ?',JSON_OBJECT('A','JU','B','TI','C','KO','D','LA'),'A','BA + JU membentuk kata BAJU.','easy',10,1,1 FROM activities a WHERE a.slug='writing-studio' AND NOT EXISTS(SELECT 1 FROM questions q WHERE q.activity_id=a.id);
INSERT INTO questions(activity_id,question_type,question_text,options_json,correct_answer,explanation,difficulty,points,is_active,sort_order)
SELECT a.id,'multiple_choice','Susunan huruf yang benar untuk membentuk kata BOLA adalah…',JSON_OBJECT('A','B-A-L-O','B','O-B-A-L','C','B-O-L-A','D','L-A-B-O'),'C','Urutan huruf B-O-L-A membentuk kata BOLA.','easy',10,1,2 FROM activities a WHERE a.slug='writing-studio' AND NOT EXISTS(SELECT 1 FROM questions q WHERE q.activity_id=a.id AND q.sort_order=2);


-- LEARNOVA V8.2 merged schema patch: learner category and accessibility settings
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'learning_categories');
SET @q := IF(@c = 0, 'ALTER TABLE users ADD COLUMN learning_categories JSON NULL', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'accessibility_preferences');
SET @q := IF(@c = 0, 'ALTER TABLE users ADD COLUMN accessibility_preferences JSON NULL', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;


-- Ensure learner progress has all required fields for older installations.
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='learning_attempts' AND COLUMN_NAME='stars_awarded');
SET @q := IF(@c=0, 'ALTER TABLE learning_attempts ADD COLUMN stars_awarded SMALLINT UNSIGNED NULL AFTER score', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='learning_attempts' AND COLUMN_NAME='user_id');
SET @q := IF(@c=0, 'ALTER TABLE learning_attempts ADD COLUMN user_id INT UNSIGNED NULL AFTER id, ADD INDEX idx_attempt_user (user_id)', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Add missing columns to an older learner_activity_progress table, if present.
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='learner_activity_progress' AND COLUMN_NAME='progress_percent');
SET @q := IF(@c=0, 'ALTER TABLE learner_activity_progress ADD COLUMN progress_percent TINYINT UNSIGNED NOT NULL DEFAULT 10', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='learner_activity_progress' AND COLUMN_NAME='completed_count');
SET @q := IF(@c=0, 'ALTER TABLE learner_activity_progress ADD COLUMN completed_count INT UNSIGNED NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='learner_activity_progress' AND COLUMN_NAME='last_completed_at');
SET @q := IF(@c=0, 'ALTER TABLE learner_activity_progress ADD COLUMN last_completed_at TIMESTAMP NULL DEFAULT NULL', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;
