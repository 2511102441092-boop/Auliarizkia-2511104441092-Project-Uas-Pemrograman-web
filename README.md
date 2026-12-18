# BeautyCare Salon – Website Booking dan Manajemen Salon

**Proyek UAS Pemrograman Web**

**Nama:** Aulia Rizki Azizah  
**NIM:** 2511102441092  
**Mata Kuliah:** Pemrograman Web

---

## Deskripsi

BeautyCare Salon merupakan aplikasi website pemesanan layanan salon kecantikan secara online. Website ini dibuat untuk memudahkan pelanggan dalam melihat berbagai layanan salon, melakukan pemesanan, serta melihat riwayat booking.

Website ini juga menyediakan halaman admin untuk mengelola kategori, layanan salon, dan data pemesanan pelanggan.

## Teknologi yang Digunakan

- HTML
- CSS
- PHP Native
- MySQL
- PDO
- XAMPP
- Visual Studio Code

## Fitur Aplikasi

### 1. Fitur Pelanggan

- Registrasi dan login akun pelanggan.
- Melihat daftar layanan salon.
- Melihat informasi layanan dan harga.
- Melakukan booking layanan salon.
- Mengisi nama pelanggan.
- Memilih tanggal dan waktu pemesanan.
- Melihat total biaya booking.
- Melihat riwayat pemesanan.
- Logout akun.

### 2. Fitur Admin

- Login admin.
- Dashboard admin.
- Mengelola kategori layanan.
- Menambah dan mengelola layanan salon.
- Melihat data booking pelanggan.
- Melihat informasi nama dan detail pemesanan.
- Mengelola status booking pelanggan.

## Cara Menjalankan Aplikasi (XAMPP)

1. Instal dan buka aplikasi XAMPP.
2. Aktifkan Apache dan MySQL.
3. Simpan folder proyek ke dalam folder `htdocs`.
4. Buka browser dan akses phpMyAdmin.
5. Buat database dengan nama `db_beautycare`.
6. Import file database SQL proyek jika tersedia.
7. Pastikan konfigurasi database pada `config/koneksi.php` sudah sesuai.
8. Jalankan website melalui browser dengan alamat:

   `http://localhost/Aulia%20Rizki%20Azizah-2511102441092%20project%20uas%20web/`

## Database

**Nama Database:** `db_beautycare`

Database digunakan untuk menyimpan data pengguna, kategori layanan, layanan salon, dan data booking pelanggan.

## Struktur Folder

```text
Aulia Rizki Azizah-2511102441092 project uas web/
│
├── admin/
│   ├── booking.php
│   ├── dashboard.php
│   ├── kategori.php
│   ├── layanan.php
│   ├── tambah_layanan.php
│   └── edit_layanan.php
│
├── assets/
│   └── css/
│       └── style.css
│
├── auth/
│   └── login.php
│
├── config/
│   ├── koneksi.php
│   └── functions.php
│
├── includes/
│
├── pages/
│   ├── booking.php
│   └── riwayat.php
│
└── index.php
```

**Catatan:** Struktur di atas merupakan gambaran file utama proyek. Sesuaikan dengan struktur folder sebenarnya jika terdapat file atau folder tambahan.

## Tujuan Pembuatan

Proyek ini dibuat sebagai penerapan pembelajaran Pemrograman Web, khususnya dalam membangun aplikasi berbasis PHP dan MySQL yang memiliki sistem login, pengelolaan data, serta pemesanan layanan secara online.

---

**Dibuat oleh Aulia Rizki Azizah**  
**Tahun 2026**
