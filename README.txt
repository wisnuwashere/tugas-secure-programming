========================================================================
                      NYANKO CLUB - FORUM WEB APP
========================================================================

Nama Website:
  Nyanko

Tentang Website:
  Sebuah forum komunitas kecil tempat pengguna dapat membuat postingan dan 
  saling berkomentar (mirip Reddit). Proyek ini dikembangkan untuk memenuhi 
  tugas mata kuliah Secure Programming (COMP6695001) dengan fokus utama pada 
  penerapan prinsip-prinsip keamanan aplikasi web.

------------------------------------------------------------------------
DIRECTORY MAP
------------------------------------------------------------------------

forum/
├── actions/                     (Proses back-end murni / form handlers)
│   ├── handle_create_post.php
│   ├── handle_delete_post.php
│   ├── handle_add_comment.php
│   └── handle_delete_comment.php
|   |-... (tambahin kalo semisalnya butuh)
│
├── assets/                      (Asset statis frontend)
│   ├── css/
│   │   └── style.css            (Styling utama seluruh halaman forum)
│   ├── js/
│   │   └── main.js              (Script JavaScript pendukung) (kalau butuh)
│   └── images/                  (Gambar logo, default avatar, ilustrasi)
│
├── config/
│   └── db.php                   (Koneksi database menggunakan PDO)
│
├── includes/                    (Modul bantuan dan komponen reusable) (biar kagak ngetik dua kali)
│   ├── auth.php                 (Cek status login, session, dan role)
│   ├── csrf.php                 (Generate dan validasi token CSRF)
│   ├── function.php             (Fungsi utilitas: sanitasi XSS, redirect)
│   ├── header.php               (Template bagian atas & navigasi bar)
│   ├── footer.php               (Template bagian bawah halaman)
│   └── components/
│       ├── post.php             (Komponen kartu postingan) (template post)
│       └── comment.php          (Komponen kartu komentar) (template comment)
│
├── uploads/                     (Folder penyimpanan berkas yang diunggah)
│   ├── avatars/                 (Foto profil pengguna)
│   ├── posts/                   (Gambar lampiran postingan)
│   └── .htaccess                (Aturan keamanan: cegah eksekusi script PHP)
│
├── index.php                    (Halaman utama / feed daftar postingan)
├── view_post.php                (Halaman detail postingan & komentar)
├── create_post.php              (Halaman form membuat postingan baru)
├── login.php                    (Halaman form login pengguna)
├── register.php                 (Halaman form pendaftaran akun baru)
├── logout.php                   (Proses logout & penghapusan sesi)
└── profile.php                  (Halaman melihat profil & unggah avatar)

------------------------------------------------------------------------
FITUR UTAMA
------------------------------------------------------------------------

- Autentikasi Pengguna:
  * Registrasi akun dengan validasi password ketat di sisi server.
  * Login berbasis verifikasi password hash dan manajemen sesi.
  * Logout aman yang menghancurkan data sesi.

- Postingan & Diskusi:
  * Tamu (guest) dapat melihat postingan dan membaca komentar.
  * Pengguna terdaftar dapat membuat postingan baru (teks & lampiran gambar).
  * Pengguna dapat menghapus postingan milik sendiri (Anti-IDOR).

- Sistem Komentar:
  * Pengguna terdaftar dapat memberikan komentar pada postingan.
  * Pemilik komentar atau admin dapat menghapus komentar.

- Profil Pengguna:
  * Menampilkan informasi akun dan riwayat aktivitas post.
  * Fitur unggah foto avatar profil dengan validasi berkas yang aman.

------------------------------------------------------------------------
 YANG DI PAKAI
------------------------------------------------------------------------

- Server & Database : Apache, MySQL / MariaDB (XAMPP)
- Back-End          : PHP Native (PDO)
- Front-End         : HTML5, CSS3, JavaScript Native

------------------------------------------------------------------------
PENGAMANAN YANG DITERAPKAN (SECURE PROGRAMMING)
------------------------------------------------------------------------

1. Pencegahan SQL Injection:
   - Menggunakan PDO Prepared Statements dengan parameter binding pada
     seluruh query ke database (`PDO::ATTR_EMULATE_PREPARES => false`).

2. Pencegahan Cross-Site Scripting (XSS):
   - Menerapkan output encoding konsisten menggunakan `htmlspecialchars()`
     dengan flag `ENT_QUOTES` pada seluruh data input pengguna yang ditampilkan.

3. Perlindungan Cross-Site Request Forgery (CSRF):
   - Menggunakan token anti-CSRF unik berbasis `random_bytes(32)` pada setiap
     form state-changing (POST) dan diverifikasi dengan `hash_equals()`.

4. Manajemen Password & Sesi yang Aman:
   - Password di-hash menggunakan algoritma modern (`password_hash` BCRYPT).
   - Session ID di-regenerate saat login untuk mencegah Session Fixation.
   - Konfigurasi cookie sesi dengan flag `HttpOnly` dan `SameSite=Strict`.

5. Kontrol Akses & Pencegahan IDOR (Insecure Direct Object Reference):
   - Validasi kepemilikan resource di sisi server sebelum melakukan aksi edit
     atau delete (memastikan `user_id` pemilik cocok dengan `$_SESSION['user_id']`).
   - Pengecekan role admin secara terisolasi pada fitur-fitur moderasi.

6. Keamanan Unggah Berkas (Secure File Upload):
   - Validasi MIME type berbasis konten file asli menggunakan `finfo_file`.
   - Pembatasan whitelist ekstensi file gambar (.jpg, .jpeg, .png, .gif, .webp).
   - Pengacakan nama file (randomized filename) untuk mencegah directory traversal.
   - Penempatan file `.htaccess` di folder uploads untuk menonaktifkan eksekusi script.


private note:

css:
.greentext {
    color: #789922; /* Classic 4chan green */
}

php:
// Check lines starting with '>' and wrap in greentext class
$formatted_content = preg_replace('/(^|<br\s*\/?>)&gt;(.+)/i', '$1<span class="greentext">&gt;$2</span>', $content);