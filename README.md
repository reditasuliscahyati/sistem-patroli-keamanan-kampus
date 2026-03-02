# Sistem Patroli Keamanan Kampus Universitas Nurul Jadid

Aplikasi web untuk mengelola sistem patroli keamanan di Universitas Nurul Jadid.

## Fitur Utama

✅ **Manajemen Petugas Keamanan**

- Tambah, ubah, dan hapus data petugas
- Pencatatan shift kerja (Pagi, Siang, Malam)

✅ **Manajemen Lokasi Patroli**

- Daftar lengkap area/lokasi patroli di kampus
- Kelola data lokasi dengan mudah

✅ **Pencatatan Data Patroli**

- Catat setiap kegiatan patroli dengan detail
- Status kondisi lokasi (Aman, Waspada, Bermasalah)
- Tracking waktu dan petugas yang bertugas

✅ **Pelaporan Kejadian**

- Lapor setiap kejadian yang ditemukan
- Dokumentasi tindakan yang diambil
- Riwayat lengkap setiap insiden

✅ **Dashboard Statistik**

- Ringkasan data keseluruhan sistem
- Aktivitas patroli terbaru
- Visualisasi jumlah data

## Struktur Database

### Tabel petugas_keamanan

```
- id_petugas (INT, Primary Key)
- nama_petugas (VARCHAR 100)
- shift (VARCHAR 20)
```

### Tabel lokasi_patroli

```
- id_lokasi (INT, Primary Key)
- nama_lokasi (VARCHAR 100, UNIQUE)
```

### Tabel patroli

```
- id_patroli (INT, Primary Key)
- id_petugas (INT, Foreign Key)
- id_lokasi (INT, Foreign Key)
- tanggal (DATE)
- jam (TIME)
- kondisi (ENUM: 'Aman', 'Waspada', 'Bermasalah')
```

### Tabel kejadian

```
- id_kejadian (INT, Primary Key)
- id_patroli (INT, Foreign Key)
- keterangan (TEXT)
- tindakan (VARCHAR 100)
```

## Instalasi

### 1. Persiapan Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru dengan nama `sistem_patroli_kampus`
3. Masuk ke database tersebut
4. Klik tab "Import" dan unggah file `database/schema.sql`
5. Atau copy-paste kode SQL dari file tersebut

### 2. Konfigurasi Database

Edit file `config/database.php` sesuai dengan konfigurasi server Anda:

```php
define('DB_HOST', 'localhost');     // Host database
define('DB_USER', 'root');          // Username database
define('DB_PASS', '');              // Password database (kosong jika tidak ada)
define('DB_NAME', 'sistem_patroli_kampus');
```

### 3. Jalankan Aplikasi

1. Pastikan XAMPP/WAMP sudah berjalan
2. Buka browser dan akses: `http://localhost/Sistem-patroli-keamanan-kampus/`
3. Aplikasi akan otomatis redirect ke dashboard

## Navigasi Aplikasi

### Menu Utama

- **Dashboard** - Halaman beranda dengan statistik
- **Petugas Keamanan** - CRUD data petugas
- **Lokasi Patroli** - CRUD data lokasi
- **Data Patroli** - CRUD data aktivitas patroli
- **Kejadian** - CRUD data laporan kejadian

## Panduan Penggunaan

### Menambah Petugas Keamanan

1. Klik menu "Petugas Keamanan"
2. Isi form dengan nama petugas dan pilih shift
3. Klik tombol "Tambah Petugas"

### Mencatat Data Patroli

1. Klik menu "Data Patroli"
2. Pilih petugas yang bertugas
3. Pilih lokasi yang dipatroli
4. Isi tanggal dan jam patroli
5. Atur status kondisi lokasi
6. Klik tombol "Tambah Data Patroli"

### Melaporkan Kejadian

1. Klik menu "Kejadian"
2. Pilih data patroli terkait
3. Isi detail keterangan kejadian
4. Isi tindakan yang diambil
5. Klik tombol "Lapor Kejadian"

## Fitur Edit dan Hapus

Setiap halaman CRUD memiliki tombol:

- **Edit** - Mengubah data yang ada
- **Hapus** - Menghapus data (dengan konfirmasi)

## Teknologi yang Digunakan

- **Backend**: PHP 7.x
- **Database**: MySQL
- **Frontend**: HTML5, CSS3
- **Server**: Apache (XAMPP/WAMP)

## Spesifikasi Sistem

**Persyaratan Minimum:**

- PHP >= 5.6
- MySQL >= 5.6
- Server Web (Apache)
- Browser Modern (Chrome, Firefox, Edge)

## Catatan Keamanan

⚠️ **PENTING**: Aplikasi ini menggunakan `real_escape_string()` untuk keamanan dasar. Untuk production, disarankan:

- Menggunakan Prepared Statements
- Implementasi authentication/login
- Menggunakan HTTPS
- Validasi input yang lebih ketat
- Enkripsi password

## Lisensi

Aplikasi ini dibuat untuk kebutuhan internal Universitas Nurul Jadid.

## Kontak & Support

Untuk pertanyaan atau laporan bug, silakan hubungi tim IT Universitas Nurul Jadid.

---

**Versi**: 1.0  
**Tanggal**: 2025  
**Developer**: IT Development Team
