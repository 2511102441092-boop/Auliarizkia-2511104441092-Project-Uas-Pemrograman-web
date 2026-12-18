# BeautyCare Salon

Sistem informasi dan booking salon berbasis web untuk proyek individu mata kuliah Pemrograman Web Dasar.

## Identitas
- Nama: Aulia Rizki Azizah
- NIM: 2511102441092
- Program Studi: Teknik Informatika
- Teknologi: HTML5, CSS3 Native, PHP Native, MySQL (PDO)

## Fitur
- Register, login, logout dan pembagian role admin/pelanggan.
- Pengelolaan kategori dan layanan (CRUD).
- Pencarian layanan dan booking.
- Upload foto layanan dengan validasi MIME dan ukuran maksimal 2 MB.
- Riwayat booking pelanggan dan pengubahan status oleh admin.
- Prepared Statements, password_hash/password_verify, session, htmlspecialchars, dan token CSRF.

## Instalasi di XAMPP
1. Salin folder `beautycare` ke `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu Import, lalu impor file `database.sql`.
5. Buka `http://localhost/beautycare/setup_admin.php`.
6. Buat akun admin dengan email dan password milik sendiri (minimal 8 karakter).
7. Setelah admin berhasil dibuat, hapus file `setup_admin.php` dari folder proyek.
8. Buka `http://localhost/beautycare/`.
9. Daftar sebagai pelanggan melalui menu Daftar. Login admin menggunakan akun yang dibuat pada langkah 6.

## Akun demo
Akun admin dibuat sendiri melalui `setup_admin.php`. Tidak ada password admin bawaan. Akun pelanggan dapat dibuat melalui halaman Register.

## Struktur utama
- `assets/css/style.css`: desain responsif.
- `assets/uploads/`: penyimpanan gambar layanan.
- `config/`: koneksi database dan fungsi keamanan.
- `auth/`: register, login, logout.
- `pages/`: katalog layanan, booking, riwayat.
- `admin/`: dashboard dan pengelolaan data.
- `database.sql`: skema dan data awal.

## Catatan
- Pastikan ekstensi PDO MySQL aktif pada PHP XAMPP.
- Folder `assets/uploads` harus dapat ditulisi oleh PHP.
- Jam booking yang diterima adalah 09.00 sampai 17.30 dengan interval 30 menit.
- Proyek ini merupakan fondasi tugas praktikum. Sebelum digunakan secara publik, tambahkan pengaturan kapasitas slot, verifikasi pembayaran, kebijakan privasi, dan konfigurasi HTTPS.
