# NYANKO CLUB - FORUM WEB APP

**Nama Website:** Nyanko

**Tentang Website:**  
Sebuah forum komunitas kecil tempat pengguna dapat membuat postingan dan saling berkomentar (mirip Reddit). Proyek ini dikembangkan untuk memenuhi tugas mata kuliah **Secure Programming (COMP6695001)** dengan fokus utama pada penerapan prinsip-prinsip keamanan aplikasi web.

---

## 📁 Directory Map

```text
forum/
├── actions/                     # Proses back-end murni / form handlers
│   ├── handle_create_post.php
│   ├── handle_delete_post.php
│   ├── handle_add_comment.php
│   └── handle_delete_comment.php
│   └── ... (tambahin kalo semisalnya butuh)
│
├── assets/                      # Asset statis frontend
│   ├── css/
│   │   └── style.css            # Styling utama seluruh halaman forum
│   ├── js/
│   │   └── main.js              # Script JavaScript pendukung (kalau butuh)
│   └── images/                  # Gambar logo, default avatar, ilustrasi
│
├── config/
│   └── db.php                   # Koneksi database menggunakan PDO
│
├── includes/                    # Modul bantuan dan komponen reusable (biar kagak ngetik dua kali)
│   ├── auth.php                 # Cek status login, session, dan role
│   ├── csrf.php                 # Generate dan validasi token CSRF
│   ├── function.php             # Fungsi utilitas: sanitasi XSS, redirect
│   ├── header.php               # Template bagian atas & navigasi bar
│   ├── footer.php               # Template bagian bawah halaman
│   └── components/
│       ├── post.php             # Komponen kartu postingan (template post)
│       └── comment.php          # Komponen kartu komentar (template comment)
│
├── uploads/                     # Folder penyimpanan berkas yang diunggah
│   ├── avatars/                 # Foto profil pengguna
│   ├── posts/                   # Gambar lampiran postingan
│   └── .htaccess                # Aturan keamanan: cegah eksekusi script PHP
│
├── index.php                    # Halaman utama / feed daftar postingan
├── view_post.php                # Halaman detail postingan & komentar
├── create_post.php              # Halaman form membuat postingan baru
├── login.php                    # Halaman form login pengguna
├── register.php                 # Halaman form pendaftaran akun baru
├── logout.php                   # Proses logout & penghapusan sesi
└── profile.php                  # Halaman melihat profil & unggah avatar

.greentext {
    color: #789922; /* Classic 4chan green */
}

// Check lines starting with '>' and wrap in greentext class
$formatted_content = preg_replace('/(^|<br\s*\/?>)>(.+)/i', '$1<span class="greentext">>$2</span>',$content);