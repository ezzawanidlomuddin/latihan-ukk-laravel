# Panduan Migrasi PHP Native ke Laravel 12

Terima kasih karena telah memilih Laravel 12 untuk sistem inventaris sekolah ini. Panduan ini menjelaskan langkah demi langkah apa saja yang telah dilakukan untuk memigrasikan project PHP lama ke dalam struktur Laravel 12 yang terstruktur secara rapi, modern, dan menggunakan praktik terbaik (best practices).

## 1. Instalasi & Setup Dasar
Proyek dibuat menggunakan perintah dasar Laravel:
```bash
composer create-project laravel/laravel laravel_app
```
Asset template yang digunakan pada PHP Native lama (berbasis AdminLTE v3) langsung disalin ke folder `public/` agar layout dan styling tidak berubah sama sekali, yakni folder `plugins` dan `dist`.

## 2. Autentikasi Mengubah "Email" Menjadi "Username"
Karena pada project PHP lama autentikasi menggunakan username, kami memodifikasi tabel `users` bawaan Laravel dengan membuat file migrasi menghapus parameter email menjadi parameter `username`.
Kemudian, kami mengubah `app/Models/User.php` dengan menjadikan `$fillable = ['name', 'username', 'password']`.
Terakhir, `AuthController` merubah filter untuk memeriksa `username` dan `password`.

## 3. Database dan Migrasi Berdasarkan Tabel Lama (Indonesian Naming)
Database tidak dirubah dan struktur tabel tetap mengusung skema lama: `tbl_kategori`, `tbl_kelas`, `tbl_barang`, `tbl_siswa`, `tbl_peminjaman`, dan `tbl_pengembalian`.
Kami menulis seluruh migration secara ekstensif menggunakan kunci utama spesifik seperti `id_kategori`, `id_kelas`, dan `nis`.

### Masalah Penamaan Model (Eloquent Handling)
Secara bawaan (default), Laravel Eloquent akan mencari tabel dengan nama jamak berbahasa inggris (cth: `Kategori` dicari di tabel `kategoris`). Untuk menanganinya setiap Model dikustomisasi:
```php
protected $table = 'tbl_barang';
protected $primaryKey = 'id_barang';
```
Untuk entitas "Siswa" yang mana primary key-nya bukan integer Auto-Increment tapi berupa `VARCHAR(7)` ("NIS"), kami menambahkan di `Siswa` Model:
```php
protected $keyType = 'string';
public $incrementing = false;
```

## 4. Pola Controller (Resource) dengan Validasi Ketat
Kami mengubah seluruh file dari PHP Native yang berpencar ke dalam satu arsitektur MVC (Model-View-Controller) yang solid. Model berfungsi mengatur kueri database (termasuk relasi `hasMany` / `belongsTo`). Controller memuat semua logika seperti insert, edit, delete. 

Pola routing yang mendaftarkan seluruh rute sekaligus menggunakan `Route::resource()` di `routes/web.php`.
Beberapa validasi (misal mencegah penghapusan jika data terkait ada di tabel peminjaman) yang pada PHP lama ditulis pakai query native dipindahkan seluruhnya ke dalam eloquent functions (seperti: `$barang->peminjaman()->count() > 0`).

## 5. UI & View Layer (Blade Templating)
Seluruh HTML yang awalnya menyertakan baris instruksi fungsional (seperti query DB dan perulangan `while`) dipisah total. Views murni berisi UI dan menggunakan ekstensi `.blade.php`.
Komponen-komponen repetitif (Sidebar dan Navbar) dipisah menjadi `@include` untuk menghindari redundansi kode.

# Cara Menjalankan Project Laravel Ini 🚀
1. Buka Terminal pada folder proyek (`laravel_app`).
2. Buat koneksi basis data MySQL: Pastikan database bernama `ukk26_barang` telah dibuat.
3. Eksekusi Migrasi & Seeding Awal (yang sudah kami includekan dummy datanya langsung didalam project agar tidak perlu import SQL file manual):
```bash
php artisan migrate:fresh --seed
```
4. Jalankan lokal server:
```bash
php artisan serve
```
5. Buka `http://127.0.0.1:8000` di Browser.

**Kredensial Login Default:**
- **Username:** `admin`
- **Password:** `admin123`
