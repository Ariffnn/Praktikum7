# Praktikum7
# Aplikasi Manajemen Daftar Menu — Rumah Makan Arif

Repositori ini berisi kode sumber aplikasi web CRUD dasar untuk mengelola daftar menu makanan dan minuman pada **Rumah Makan Arif**. Aplikasi dibangun menggunakan **PHP** dan **MySQL** dengan ekstensi **PDO (*PHP Data Objects*)** sebagai implementasi materi koneksi database, pembacaan data, pencarian, serta penambahan data secara aman.

---

## Struktur Folder & Penjelasan File

```text
Praktikum7/
├── includes/
│   └── helper.php          # Fungsi bantuan untuk mengamankan output HTML (anti-XSS)
├── detail.php              # Halaman untuk menampilkan informasi lengkap satu menu berdasarkan ID
├── index.php               # Halaman utama berisi tabel daftar menu dan fitur pencarian
├── koneksi.php             # Konfigurasi koneksi database MySQL menggunakan PDO
├── README.md               # Dokumentasi proyek dan panduan menjalankan aplikasi
├── rumah_makan_arif.sql    # File SQL untuk membuat database, tabel, dan data awal menu
└── tambah.php              # Halaman formulir untuk menambahkan data menu baru ke database
```

---

## Struktur Database

Aplikasi ini menggunakan database bernama **`rumah_makan_arif`** (charset `utf8mb4`) dengan satu tabel utama bernama **`menu`**:

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, `AUTO_INCREMENT` (pengenal unik tiap menu) |
| `nama_menu` | `VARCHAR(150)` | Nama makanan atau minuman (`NOT NULL`) |
| `kategori` | `VARCHAR(100)` | Kategori menu, seperti Makanan Berat, Makanan Berkuah, atau Minuman (`NOT NULL`) |
| `harga` | `INT UNSIGNED` | Harga per porsi dalam Rupiah (`NOT NULL`) |
| `stok` | `INT UNSIGNED` | Jumlah porsi yang tersedia, nilai bawaan `0` (`NOT NULL`) |

---

## Fitur Utama & Mekanisme Keamanan

1. **Koneksi Database dengan PDO (`koneksi.php`)**
   * Menggunakan blok `try ... catch` untuk menangkap `PDOException` dan mencatat detail error di log server (`error_log`) tanpa membocorkan informasi sensitif database ke pengguna.
   * Mengaktifkan `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`, `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`, serta menonaktifkan emulasi prepare (`PDO::ATTR_EMULATE_PREPARES => false`).

2. **Menampilkan & Mencari Data (`index.php`)**
   * Mengambil seluruh daftar menu yang diurutkan berdasarkan abjad menggunakan `fetchAll()` dan menampilkannya ke dalam tabel HTML.
   * Mendukung pencarian berdasarkan kata kunci nama menu maupun kategori menggunakan klausa `LIKE` dan *Prepared Statement* (`prepare` & `execute`) agar terhindar dari celah *SQL Injection*.

3. **Menambah Data dengan Validasi & Pola PRG (`tambah.php`)**
   * Menerapkan alur **ambil input → validasi sisi server → proses `INSERT` → redirect**.
   * Menggunakan pola **PRG (*Post-Redirect-Get*)** melalui `header('Location: index.php?sukses=1')` setelah proses simpan berhasil agar data tidak masuk dua kali saat halaman di-*refresh* (`F5`).

4. **Halaman Detail Menu (`detail.php`)**
   * Memvalidasi parameter `id` dari URL menggunakan `filter_input(..., FILTER_VALIDATE_INT)`.
   * Mengambil satu baris data menggunakan metode `fetch()` serta menangani kondisi apabila ID menu tidak ditemukan di database (`$menu === false`).

5. **Perlindungan Output dari XSS (`includes/helper.php`)**
   * Setiap data teks yang berasal dari database maupun input pengguna dibungkus dengan fungsi `e()` (`htmlspecialchars` dengan `ENT_QUOTES` dan `UTF-8`) sebelum dicetak ke halaman HTML.

---

## Cara Menjalankan di Lokal (XAMPP)

1. Simpan seluruh isi repositori ini ke dalam folder `C:\xampp\htdocs\Praktikum7\`.
2. Buka **XAMPP Control Panel**, lalu jalankan modul **Apache** dan **MySQL**.
3. Buka **SQLyog** atau **phpMyAdmin** (`http://localhost/phpmyadmin`), lalu jalankan/import file **`rumah_makan_arif.sql`** untuk membentuk database `rumah_makan_arif`, tabel `menu`, beserta data awalnya.
4. Buka browser dan akses alamat:
   ```text
   http://localhost/Praktikum7/index.php
   ```
