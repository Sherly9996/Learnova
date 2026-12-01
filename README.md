# LEARNOVA

**Learning Beyond Limits**

LEARNOVA adalah platform pembelajaran inklusif untuk anak usia 7–12 tahun yang menyediakan ruang belajar membaca, berhitung, dan menulis dalam pengalaman belajar yang ramah anak.

**Website:** [my-learnova.rf.gd](https://my-learnova.rf.gd/)

## Tentang LEARNOVA

LEARNOVA dirancang untuk mendukung anak dengan kebutuhan belajar yang beragam, termasuk disleksia, diskalkulia, dan disgrafia. Platform ini menghadirkan aktivitas belajar yang terarah dengan antarmuka yang sederhana, tanpa tekanan waktu, serta fitur bantuan aksesibilitas.

## Fitur Utama

**Reading Buddy**  
Ruang belajar membaca berisi cerita yang dapat dibaca atau didengarkan, dilanjutkan dengan kuis pemahaman cerita dan ringkasan hasil sesi.

**Number Explorer**  
Ruang belajar numerasi untuk berlatih penjumlahan dan pengurangan dengan bantuan visual balok dan garis bilangan. Setiap sesi terdiri dari 10 soal dan menampilkan ringkasan hasil latihan.

**Writing Studio**  
Ruang belajar menulis dengan latihan menulis huruf, menulis terpandu, dan menyusun kata. Pengguna dapat memeriksa hasil latihan dan memperoleh umpan balik sebelum melanjutkan.

**Profil & Perjalanan Belajar**  
Siswa dapat mengatur nama, avatar, dan kategori belajar, serta melihat bintang, aktivitas yang telah diselesaikan, dan riwayat belajar.

**Fitur Aksesibilitas**
- A− dan A+ untuk menyesuaikan ukuran teks.
- Kontras Nyaman untuk membantu kenyamanan membaca.
- Jarak teks lebih lega untuk memudahkan membaca.
- Baca Nyaring dan Baca lebih pelan untuk mendengarkan teks.
- Panduan suara berbahasa Indonesia pada halaman utama.

## Panduan Penggunaan Website

1. Buka [website LEARNOVA](https://my-learnova.rf.gd/).
2. Pilih **Masuk / Daftar** untuk masuk atau membuat akun siswa.
3. Setelah masuk, pilih ruang belajar sesuai aktivitas yang ingin dilakukan.
4. Ikuti instruksi pada setiap aktivitas dan selesaikan latihan.
5. Lihat ringkasan hasil sesi untuk mengetahui hasil latihan.
6. Gunakan fitur aksesibilitas jika diperlukan selama belajar.

## Menjalankan Secara Lokal

**Kebutuhan:** PHP 8.1+ dengan ekstensi PDO MySQL, MySQL/MariaDB (misalnya XAMPP), dan browser modern.

1. Salin folder proyek ke `htdocs` (XAMPP) atau jalankan `php -S localhost:8000` dari folder proyek.
2. Import `database/LEARNOVA_DATABASE.sql` melalui phpMyAdmin.
3. Sesuaikan `config/database.php` jika user atau password MySQL berbeda (default `root` tanpa password).
4. Buka `http://localhost/learnova/` atau `http://localhost:8000/`.
5. Untuk akses admin, buat akun admin pertama melalui `admin/create-admin.php`, lalu hapus file tersebut setelah selesai.

## Teknologi yang Digunakan

- **PHP** — logika backend dan pengelolaan halaman website.
- **MySQL** — penyimpanan data pengguna dan progres belajar.
- **PDO MySQL** — koneksi backend PHP ke database.
- **HTML** — struktur konten halaman.
- **CSS** — tampilan dan layout antarmuka.
- **JavaScript** — interaksi dan perilaku dinamis di browser.
- **Web Speech API** — dukungan fitur suara melalui browser.

## Gambaran Struktur Kode

```text
learnova/
├── *.php
├── admin/
├── api/
├── assets/
├── config/
├── database/
└── includes/
```

**File PHP di root**  
Halaman utama dan halaman fitur yang menampilkan antarmuka serta menghubungkan pengguna dengan fungsi aplikasi.

**`admin/`**  
Halaman administrasi untuk mengelola aktivitas dan soal latihan.

**`api/`**  
Endpoint yang digunakan untuk pertukaran data aplikasi, seperti profil, progres, kuis, sesi aktivitas, dan cerita.

**`assets/`**  
Aset antarmuka, termasuk CSS, JavaScript, gambar, dan elemen pendukung tampilan.

**`config/`**  
Konfigurasi aplikasi, termasuk pengaturan koneksi database.

**`database/`**  
File skema dan data awal yang digunakan untuk membangun struktur penyimpanan aplikasi.

**`includes/`**  
Komponen dan fungsi bersama yang digunakan pada beberapa halaman, seperti navigasi, footer, autentikasi, dan pengelolaan progres.

## Catatan Penggunaan

- Gunakan browser modern seperti Google Chrome atau Microsoft Edge untuk pengalaman terbaik.
- Fitur suara bergantung pada dukungan browser dan ketersediaan suara Bahasa Indonesia pada perangkat.
- LEARNOVA merupakan platform pendukung pembelajaran dan bukan pengganti asesmen atau pendampingan profesional.
