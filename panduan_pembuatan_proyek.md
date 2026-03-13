# Panduan Lengkap Pembuatan Proyek Inventory (Laravel 12)

Berikut adalah panduan lengkap mem-build atau membuat ulang proyek Inventaris Barang ini menggunakan Laravel 12 dari awal (scratch) hingga selesai. Proyek ini mengadopsi fungsionalitas dan logika dari aplikasi PHP Native lama dengan menggunakan template **Mazer Admin Dashboard**.

---

## Tahap 1: Inisialisasi Proyek Laravel 12

1. Buka terminal/command prompt.
2. Buat proyek Laravel 12 baru:
   ```bash
   composer create-project laravel/laravel laravel_app
   ```
3. Masuk ke direktori proyek yang baru dibuat:
   ```bash
   cd laravel_app
   ```
4. Hubungkan database, buka file `.env` dan atur koneksinya (sesuaikan dengan lokal Anda):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ukk26_barang
   DB_USERNAME=root
   DB_PASSWORD=
   ```

---

## Tahap 2: Manajemen Aset (CSS, JS, & Template Mazer)

Untuk menduplikasi tampilan UI sepenuhnya dari aplikasi lama, salin folder aset dari aplikasi lama (`template`, `font`, `js`) ke dalam folder `public/` di Laravel.
Pastikan bentuk struktur folder dalam `public/` Anda menjadi seperti ini:
```text
laravel_app/
└── public/
    ├── template/       <-- aset dari dashboard Mazer
    ├── font/           <-- font tambahan jika ada
    ├── js/             <-- script JS native bawaan aplikasi lama
    └── index.php
```

---

## Tahap 3: Pembuatan Konfigurasi Auth Custom

Secara default laravel 12 memiliki model `User`. Berdasarkan struktur aplikasi lama, *login menggunakan username dan hapus email*.
1. Edit file migration di `database/migrations/xxxx_create_users_table.php`, hapus `$table->string('email');` dan tambahkan `$table->string('username')->unique();`
   ```php
   Schema::create('users', function (Blueprint $table) {
       $table->id();
       $table->string('name');
       $table->string('username')->unique(); // Tambahkan ini
       $table->string('password');
       $table->rememberToken();
       $table->timestamps();
   });
   ```
2. Edit file `app/Models/User.php`. Ubah `$fillable` agar menerima `username`.
   ```php
   protected $fillable = [
       'name',
       'username',
       'password',
   ];
   ```

---

## Tahap 4: Migrasi Database & Seeding Database

Kita akan membuat tabel yang strukturnya sesuai dengan `database.sql` lama.

1. Buka terminal, buat database bernama `ukk26_barang` di phpMyAdmin (atau MySQL CLI).
2. Jalankan pembuatan controller dan model (disertai migration untuk ke depannya bisa di-setup jika mau, tapi saat ini kita gunakan database yang ada menggunakan import SQL atau seeder khusus).
3. Anda bisa menggunakan file `database.sql` lama dengan cara import langsung di phpMyAdmin Anda, **ATAU** menjalankan DatabaseSeeder yang mem-populate data.
4. Karena instruksi untuk menduplikasi database.sql ke sistem Laravel: buat seeder yang berisi dummy data:
   ```bash
   php artisan make:seeder DatabaseSeeder
   ```
5. Buka `database/seeders/DatabaseSeeder.php` dan buatlah default Admin:
   ```php
   use App\Models\User;
   use Illuminate\Support\Facades\Hash;
   
   public function run(): void
   {
       User::create([
           'name' => 'Administrator',
           'username' => 'admin',
           'password' => Hash::make('admin') // Di file lama mungkin memakai md5, Laravel menyarankan Bcrypt.
       ]);
   }
   ```
   Lakukan `$ php artisan migrate --seed` jika tabel belum ada (perlu migration schema terlebih dahulu). *Catatan: Jika mengimpor langsung dari `database.sql` lama, cukup buat koneksi di tahapan Eloquent.*

---

## Tahap 5: Pembuatan Model Custom Sesuai Nama Lama

Sesuai permintaan (`tbl_kategori`, `tbl_kelas`, dsb dan *primary key* khusus), maka kita buat model kustom. Buat file model di terminal 1-per-1:

```bash
php artisan make:model Kategori
php artisan make:model Kelas
php artisan make:model Barang
php artisan make:model Siswa
php artisan make:model Peminjaman
php artisan make:model Pengembalian
```

Lalu konfigurasikan *setiap Model* agar mendeteksi nama tabel bahasa Indonesia, contoh pada `app/Models/Siswa.php`:
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'tbl_siswa';
    protected $primaryKey = 'nis';
    public $incrementing = false; // Karena NIS berupa string char, bukan auto-increment angka.
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['nis', 'nama', 'id_kelas'];

    public function kelas() {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}
```

Ulangi untuk Model yang lain. Sesuaikan Primary Key:
- Kategori (`tbl_kategori`) -> `id_kategori`
- Kelas (`tbl_kelas`) -> `id_kelas`
- Barang (`tbl_barang`) -> `id_barang`
- Peminjaman (`tbl_peminjaman`) -> `id_pinjam`
- Pengembalian (`tbl_pengembalian`) -> `id_kembali`

---

## Tahap 6: Pembuatan Controller dan Routing

Buat controller untuk menangani logika web (CRUD dan Dashboard):
```bash
php artisan make:controller AuthController
php artisan make:controller DashboardController
php artisan make:controller KategoriController --resource
php artisan make:controller KelasController --resource
php artisan make:controller BarangController --resource
php artisan make:controller SiswaController --resource
php artisan make:controller PeminjamanController --resource
php artisan make:controller PengembalianController --resource
```

### Konfigurasi Routes (`routes/web.php`)
Buka *routes/web.php*, atur rute aplikasi:

```php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, DashboardController, KategoriController, KelasController, BarangController, SiswaController, PeminjamanController, PengembalianController};

// Jalur Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Jalur Autentikasi Admin
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Routing CRUD Modules:
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'id']);
    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'id']);
    Route::resource('barang', BarangController::class)->parameters(['barang' => 'id']);
    Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'nis']);
    Route::resource('peminjaman', PeminjamanController::class)->parameters(['peminjaman' => 'id']);
    Route::resource('pengembalian', PengembalianController::class)->parameters(['pengembalian' => 'id'])->except(['create', 'store', 'edit', 'update']);
    
    // Rute Custom untuk tombol 'Kembali' di tabel peminjaman
    Route::post('peminjaman/{id}/kembali', [PeminjamanController::class, 'kembalikanBarang'])->name('peminjaman.kembali');
});
```

---

## Tahap 7: Pembuatan View Tampilan Menggunakan Balde & Mazer

Setiap tampilan diletakkan di `resources/views/`. 

1. **Pembuatan Layout Utama (`resources/views/layouts/main.blade.php`)**
   Salin *template shell* dari HTML Mazer. Buat `@yield('content')`, panggil sidebar `resources/views/layouts/sidebar.blade.php`.
2. **Pembuatan Layout Sidebar (`resources/views/layouts/sidebar.blade.php`)**
   Memuat list navigasi menu ke berbagai Routes.
3. **Login (`resources/views/auth/login.blade.php`)**
   Form login berpusat di layar.
4. **Pembuatan View CRUD (`resources/views/nama_entitas/index.blade.php`) dsb**
   Contoh direktori:
   `kategori/index.blade.php`
   `kategori/create.blade.php`
   `kategori/edit.blade.php`
   *Di setiap halaman ini, bungkus `<table>` dengan `Class CSS` bawaan Mazer Admin.* DataTables dan Plugin PDF jsPDF dipanggil menggunakan tag `@push('scripts')`.

*(Untuk melihat sumber seluruh kodenya, silakan cek langsung di dalam folder proyek ini yang telah selesai dibuat. Berikut dilampirkan bentuk spesifik beberapa file krusial):*

---

## Lampiran Kode Utama Pembentuk Antarmuka (UI)

## Tahap 8: Uji Coba (Running)

1. Jalankan server lokal PHP:
   ```bash
   php artisan serve
   ```
2. Buka `http://127.0.0.1:8000/` di browser.
3. Login menggunakan (contoh) kredensial `admin` / `admin`.

**Selesai!** Proyek siap dilanjutkan pengembangannya, dan fitur `Export PDF` serta `DataTables` sudah aktif sepenuhnya tanpa error.

### 1. Layout Utama (resources/views/layouts/main.blade.php)
``html
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'UKK Peminjaman')</title>
  <link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/@fortawesome/fontawesome-free/css/all.min.css') }}" />
  
  @stack('styles')
  
  <link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/app.css') }}" />
  <link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/app-dark.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>

<body>
  <div class="app">
    @include('layouts.sidebar')
    <div id="main">
      <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
          <i class="bi bi-justify fs-3"></i>
        </a>
      </header>

      @yield('topbar')

      <div class="page-heading">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
      </div>

      <div class="page-content">
          @yield('content')
      </div>

      <footer>
        <div class="footer clearfix mb-0 text-muted">
          <div class="float-start">
            <p>&copy; UKK Peminjaman Alat</p>
          </div>
        </div>
      </footer>
    </div>
  </div>

  <script src="{{ asset('template/dist/assets/static/js/components/dark.js') }}"></script>
  <script src="{{ asset('template/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('template/dist/assets/compiled/js/app.js') }}"></script>
  
  @stack('scripts')
</body>
</html>

``
### 2. Layout Sidebar (resources/views/layouts/sidebar.blade.php)
``html
<div id="sidebar">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="text-center w-100 m-0">UKK Peminjaman</h1>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">

                <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub {{ request()->routeIs('kategori.*') || request()->routeIs('barang.*') || request()->routeIs('siswa.*') || request()->routeIs('kelas.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="fas fa-database"></i>
                        <span>Master Data</span>
                    </a>

                    <ul class="submenu {{ request()->routeIs('kategori.*') || request()->routeIs('barang.*') || request()->routeIs('siswa.*') || request()->routeIs('kelas.*') ? 'active' : '' }}">
                        <li class="submenu-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <a href="{{ route('kategori.index') }}" class="submenu-link"><i class="fas fa-tags"></i> Kelola Kategori</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                            <a href="{{ route('barang.index') }}" class="submenu-link"><i class="fas fa-boxes"></i> Kelola Barang</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                            <a href="{{ route('siswa.index') }}" class="submenu-link"><i class="fas fa-user-graduate"></i> Kelola Siswa</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                            <a href="{{ route('kelas.index') }}" class="submenu-link"><i class="fas fa-chalkboard"></i> Kelola Kelas</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    <a href="{{ route('peminjaman.index') }}" class="sidebar-link">
                        <i class="fas fa-hand-holding"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                    <a href="{{ route('pengembalian.index') }}" class="sidebar-link">
                        <i class="fas fa-undo"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Mengatur rotasi chevron saat diklik
        document.querySelectorAll('.sidebar-item.has-sub > .sidebar-link').forEach(link => {
            link.addEventListener('click', () => {
                setTimeout(() => {
                    const submenu = link.nextElementSibling;
                    if (submenu && submenu.classList.contains('submenu-open')) {
                        link.parentElement.classList.add('submenu-active');
                    } else {
                        link.parentElement.classList.remove('submenu-active');
                    }
                }, 50);
            });
        });

        // Memastikan chevron tetap berputar jika menu sedang aktif
        document.querySelectorAll('.sidebar-item.has-sub').forEach(item => {
            const submenu = item.querySelector('.submenu');
            if (submenu && (submenu.classList.contains('submenu-open') || submenu.classList.contains('active'))) {
                item.classList.add('submenu-active');
            }
        });
    });
</script>

``
### 3. Modul Peminjaman - Index (resources/views/peminjaman/index.blade.php)
``html
@extends('layouts.main')
@section('title', 'Data Peminjaman')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-hand-holding"></i> Data Peminjaman</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/simple-datatables/style.css') }}" />
<link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/table-datatable.css') }}" />
@endpush

@section('content')
<section class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title"><i class="fas fa-list"></i> Daftar Peminjaman</h5>
                <div>
                    <button id="btnExportPDF" class="btn btn-danger btn-sm me-2">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </button>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle"></i> Tambah Peminjaman
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                
                <div class="mb-3 d-flex flex-wrap align-items-center gap-2">
                    <label for="filterStatus" class="form-label mb-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-filter text-primary me-2"></i> Filter:
                    </label>
                    <select class="form-select" id="filterStatus" style="width: auto; min-width: 150px; border-radius: 8px; border-color: #cbd5e1; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                        <option value="">Semua Status</option>
                        <option value="DIPINJAM">Dipinjam</option>
                        <option value="KEMBALI">Dikembalikan</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="table1">
                        <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> No</th>
                            <th><i class="fas fa-user"></i> Siswa</th>
                            <th><i class="fas fa-tools"></i> Barang</th>
                            <th><i class="fas fa-calendar-alt"></i> Tgl Pinjam</th>
                            <th><i class="fas fa-calendar-check"></i> Tgl Kembali</th>
                            <th><i class="fas fa-info-circle"></i> Status</th>
                            <th><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($peminjamans as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $p->siswa->nama ?? '-' }}</td>
                                <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                                <td>{{ date('d-m-Y', strtotime($p->tanggal_pinjam)) }}</td>
                                <td>{{ date('d-m-Y', strtotime($p->tanggal_kembali)) }}</td>
                                <td>
                                    <span class="badge {{ $p->status_pinjam == 'DIPINJAM' ? 'bg-warning' : 'bg-success' }}">
                                        {{ $p->status_pinjam }}
                                    </span>
                                </td>
                                <td>
                                    @if($p->status_pinjam == 'DIPINJAM')
                                    <form action="{{ route('peminjaman.kembali', $p->id_pinjam) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin barang ini sudah dikembalikan?')">
                                        @csrf
                                        <button class="btn btn-success btn-sm"><i class="fas fa-check"></i> Kembali</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('peminjaman.destroy', $p->id_pinjam) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.plugin.autotable.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('js/datatable-setup.js') }}"></script>
<script>
    if(typeof initMyDataTable !== 'undefined') {
        initMyDataTable({
            tableId: "table1",
            pdfBtnId: "btnExportPDF",
            pdfTitle: "Data Peminjaman",
            pdfFilename: "data-peminjaman.pdf",
            filterId: "filterStatus",
            filterColIndex: 5
        });
    }
</script>
@endpush

``
### 4. Modul Pengembalian - Index (resources/views/pengembalian/index.blade.php)
``html
@extends('layouts.main')
@section('title', 'Data Pengembalian')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-undo"></i> Data Pengembalian</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/simple-datatables/style.css') }}" />
<link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/table-datatable.css') }}" />
@endpush

@section('content')
<section class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title"><i class="fas fa-list"></i> Riwayat Pengembalian</h5>
                <div>
                    <button id="btnExportPDF" class="btn btn-danger btn-sm me-2">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </button>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="table1">
                        <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> No</th>
                            <th><i class="fas fa-id-card"></i> ID Kembali</th>
                            <th><i class="fas fa-user"></i> Siswa</th>
                            <th><i class="fas fa-tools"></i> Barang</th>
                            <th><i class="fas fa-calendar-check"></i> Tgl Dikembalikan</th>
                            <th><i class="fas fa-info-circle"></i> Kondisi</th>
                            <th><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($pengembalians as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>R{{ str_pad($p->id_kembali, 3, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>{{ $p->peminjaman->siswa->nama ?? '-' }}</td>
                                <td>{{ $p->peminjaman->barang->nama_barang ?? '-' }}</td>
                                <td>{{ date('d-m-Y', strtotime($p->tanggal_dikembalikan)) }}</td>
                                <td>{{ $p->kondisi ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('pengembalian.destroy', $p->id_kembali) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus riwayat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.plugin.autotable.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('js/datatable-setup.js') }}"></script>
<script>
    if(typeof initMyDataTable !== 'undefined') {
        initMyDataTable({
            tableId: "table1",
            pdfBtnId: "btnExportPDF",
            pdfTitle: "Data Pengembalian",
            pdfFilename: "data-pengembalian.pdf"
        });
    }
</script>
@endpush

``

### 5. Halaman Login (resources/views/auth/login.blade.php)
``html
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Peminjaman Alat</title>

    <link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/app.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/app-dark.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/auth.css') }}" />

</head>

<body>
    <script src="{{ asset('template/dist/assets/static/js/initTheme.js') }}"></script>
    <div id="auth">
        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    <h1 class="auth-title">Log in.</h1>
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="text" name="username" class="form-control form-control-xl" placeholder="Username" value="{{ old('username') }}" required />
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" name="password" class="form-control form-control-xl" placeholder="Password" required />
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-3">
                            Log in
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right"></div>
            </div>
        </div>
    </div>
</body>

</html>

``
### 6. Dashboard Admin (resources/views/dashboard.blade.php)
``html
@extends('layouts.main')

@section('title', 'Dashboard - UKK Peminjaman')

@push('styles')
<style>
    .timeline { position: relative; padding: 20px 0; }
    .timeline-item { display: flex; position: relative; }
    .timeline-item::before { content: ''; position: absolute; left: 11px; top: 30px; width: 2px; height: calc(100% + 20px); background-color: #e0e0e0; }
    .timeline-item:last-child::before { display: none; }
    .timeline-point { min-width: 24px; width: 24px; height: 24px; border-radius: 50%; margin-right: 20px; position: relative; z-index: 1; border: 3px solid white; box-shadow: 0 0 0 2px #e0e0e0; }
    .timeline-content { flex: 1; padding-top: 2px; }
</style>
<link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/simple-datatables/style.css') }}" />
<link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/table-datatable.css') }}" />
@endpush

@section('content')
<div class="topbar">
    <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>

<section class="row mt-3">
    <div class="col-12 col-lg-12">
        <div class="row">
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon purple mb-2">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Siswa</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalSiswa }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2">
                                    <i class="fas fa-tools"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Barang</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalBarang }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon orange mb-2">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Peminjaman</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalPeminjaman }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i class="fas fa-hand-holding"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Sedang Dipinjam</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalDipinjam ?? 0 }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Sudah Dikembalikan</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalDikembalikan }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon pink mb-2">
                                    <i class="fas fa-chalkboard"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Kelas</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalKelas ?? 0 }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                <!-- CHART PLACEHOLDER (You can copy JS chart script below if needed) -->
                 <div class="card h-100 mb-0 d-flex">
                 	<div class="card-header">
                 		<h5><i class="fas fa-chart-bar"></i> Info Chart Stats</h5>
                 	</div>
                 	<div class="card-body d-flex flex-column flex-grow-1 align-items-center justify-content-center text-muted">
                 		(Grafik Dinamis di Integrasikan di Blade Section)
                 	</div>
                 </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-timeline"></i> Riwayat Aktivitas</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @foreach ($recentTransactions as $item)
                                <div class="timeline-item mb-4">
                                    <div class="timeline-point bg-{{ ($item->status_pinjam === 'DIPINJAM') ? 'warning' : 'success' }}"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">
                                            {{ $item->status_pinjam === 'DIPINJAM' ? 'Peminjaman' : 'Pengembalian' }} - <strong>{{ $item->siswa->nama ?? 'N/A' }}</strong>
                                        </h6>
                                        <p class="text-muted mb-1">
                                            <small><i class="fas fa-box"></i> {{ $item->barang->nama_barang ?? 'N/A' }}</small>
                                        </p>
                                        <p class="text-muted mb-0">
                                            <small><i class="fas fa-clock"></i> {{ date('d/m/Y H:i', strtotime($item->tanggal_pinjam)) }}</small>
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-transparent">
                        <h5 class="card-title"><i class="fas fa-history"></i> Peminjaman Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <button id="dummyPdfBtn" class="d-none"></button>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="table1">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-hashtag"></i> No</th>
                                        <th><i class="fas fa-id-card"></i> ID Pinjam</th>
                                        <th><i class="fas fa-user"></i> Siswa</th>
                                        <th><i class="fas fa-tools"></i> Barang</th>
                                        <th><i class="fas fa-info-circle"></i> Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentTransactions as $index => $transaction)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><a href="{{ route('peminjaman.index') }}">PMJ{{ str_pad($transaction->id_pinjam, 3, '0', STR_PAD_LEFT) }}</a></td>
                                            <td>{{ $transaction->siswa->nama ?? 'N/A' }}</td>
                                            <td>{{ $transaction->barang->nama_barang ?? 'N/A' }}</td>
                                            <td>
                                                @if($transaction->status_pinjam == 'DIPINJAM')
                                                    <span class="badge bg-warning"><i class="fas fa-clock"></i> DIPINJAM</span>
                                                @else
                                                    <span class="badge bg-success"><i class="fas fa-check"></i> KEMBALI</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center">Belum ada transaksi</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.plugin.autotable.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('js/datatable-setup.js') }}"></script>
<script>
    if(typeof initMyDataTable !== 'undefined') {
        initMyDataTable({
            tableId: "table1",
            pdfBtnId: "dummyPdfBtn",
            pdfTitle: "Peminjaman Terbaru",
            pdfFilename: "peminjaman-terbaru.pdf"
        });
    }
</script>
@endpush

``

### 7. Partials Navbar (resources/views/layouts/navbar.blade.php)
``html
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="nav-link btn btn-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</nav>

``
### 8. Peminjaman - Form Tambah (resources/views/peminjaman/create.blade.php)
``html
@extends('layouts.main')
@section('title', 'Tambah Peminjaman')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-hand-holding"></i> Data Peminjaman</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>
@endsection

@section('content')
<section class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="fas fa-plus-circle"></i> Tambah Peminjaman</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="nis" class="form-label">Siswa</label>
                            <select name="nis" id="nis" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($siswas as $s)
                                    <option value="{{ $s->nis }}">{{ $s->nis }} - {{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="id_barang" class="form-label">Barang</label>
                            <select name="id_barang" id="id_barang" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id_barang }}">
                                        {{ $b->kode_barang }} - {{ $b->nama_barang }} (Tersedia: {{ $b->jum_tersedia }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hanya barang yang stoknya tersedia yang bisa dipinjam.</small>
                        </div>
                        <div class="form-group mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control" id="tanggal_pinjam" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control" id="tanggal_kembali" required>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

``
### 9. Peminjaman - Form Edit (resources/views/peminjaman/edit.blade.php)
``html
@extends('layouts.main')
@section('title', 'Edit Peminjaman')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-hand-holding"></i> Data Peminjaman</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>
@endsection

@section('content')
<section class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="fas fa-edit"></i> Edit Peminjaman</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('peminjaman.update', $peminjaman->id_pinjam) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="nis" class="form-label">Siswa</label>
                            <select name="nis" id="nis" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($siswas as $s)
                                    <option value="{{ $s->nis }}" {{ $peminjaman->nis == $s->nis ? 'selected' : '' }}>
                                        {{ $s->nis }} - {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="id_barang" class="form-label">Barang</label>
                            <select name="id_barang" id="id_barang" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id_barang }}" {{ $peminjaman->id_barang == $b->id_barang ? 'selected' : '' }}>
                                        {{ $b->kode_barang }} - {{ $b->nama_barang }} (Tersedia: {{ $b->jum_tersedia }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Perhatian: Mengubah barang akan mengembalikan stok barang lama dan mengurangi stok barang baru.</small>
                        </div>
                        <div class="form-group mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control" id="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control" id="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" required>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

``

### 10. Modul Umum - Form Tambah Contoh Kelas (resources/views/kelas/create.blade.php)
``html
@extends('layouts.main')
@section('title', 'Tambah Kelas')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-chalkboard"></i> Data Kelas</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>
@endsection

@section('content')
<section class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="fas fa-plus-circle"></i> Tambah Kelas</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('kelas.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="nama_kelas" class="form-label">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" id="nama_kelas" required>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('kelas.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

``
### 11. Modul Umum - Form Edit Contoh Kelas (resources/views/kelas/edit.blade.php)
``html
@extends('layouts.main')
@section('title', 'Edit Kelas')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-chalkboard"></i> Data Kelas</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>
@endsection

@section('content')
<section class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="fas fa-edit"></i> Edit Kelas</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('kelas.update', $kelas->id_kelas) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-4">
                            <label for="nama_kelas" class="form-label">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" id="nama_kelas" value="{{ $kelas->nama_kelas }}" required>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('kelas.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

``
