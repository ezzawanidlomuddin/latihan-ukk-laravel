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
