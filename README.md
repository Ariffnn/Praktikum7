# Rumah Makan Arif — Manajemen Daftar Menu

Aplikasi web sederhana untuk mengelola daftar menu makanan dan minuman menggunakan **PHP** dan **MySQL (PDO)**.

## Fitur Utama
* **Daftar & Pencarian Menu (`index.php`)** — Menampilkan seluruh menu dari database serta pencarian berdasarkan nama menu atau kategori.
* **Tambah Menu (`tambah.php`)** — Form tambah menu baru lengkap dengan validasi input dan *redirect* otomatis (PRG) agar data tidak ganda saat halaman di-*refresh*.
* **Detail Menu (`detail.php`)** — Menampilkan rincian lengkap dari satu menu yang dipilih.
* **Keamanan Dasar (`koneksi.php` & `includes/helper.php`)** — Menggunakan *Prepared Statement* PDO untuk mencegah *SQL Injection* dan `htmlspecialchars()` untuk mencegah XSS.

## Struktur File
```text
Praktikum7/
├── includes/
│   └── helper.php        # Fungsi bantu untuk mengamankan output HTML
├── koneksi.php           # Koneksi database MySQL dengan PDO
├── index.php             # Halaman utama daftar & pencarian menu
├── tambah.php            # Halaman form tambah menu baru
├── detail.php            # Halaman detail satu menu
└── rumah_makan_arif.sql  # File database, tabel, dan data awal menu
```

## Cara Menjalankan
1. Simpan folder proyek ini ke dalam `C:\xampp\htdocs\Praktikum7\`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Import file `rumah_makan_arif.sql` menggunakan SQLyog atau phpMyAdmin.
4. Buka browser dan akses `http://localhost/Praktikum7/index.php`.
