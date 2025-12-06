<ul class="navbar-nav sidebar sidebar-light accordion shadow-sm" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center py-4" href="<?= base_url('beranda') ?>">
        <img src="<?= base_url('assets/img/sip.png') ?>" style="height: 2rem; margin-right: 10px;">
        <div class="sidebar-brand-text font-weight-bold text-dark">SIPTAKER</div>
    </a>

    <hr class="sidebar-divider">

    <li class="nav-item <?= $aktif == 'dashboard' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-tachometer-alt text-secondary"></i>
            <span class="text-dark">Dashboard</span>
        </a>
    </li>

    <?php if ($this->session->login['role'] == 'admin'): ?>
        <div class="sidebar-heading">Pengaturan</div>

        <li class="nav-item <?= $aktif == 'petugas' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('petugas') ?>">
                <i class="fas fa-users text-secondary"></i>
                <span class="text-dark">Data Pegawai</span>
            </a>
        </li>

        <li class="nav-item <?= $aktif == 'pengguna' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('pengguna') ?>">
                <i class="fas fa-user-shield text-secondary"></i>
                <span class="text-dark">Data Admin</span>
            </a>
        </li>

        <li class="nav-item <?= $aktif == 'toko' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('toko') ?>">
                <i class="fas fa-building text-secondary"></i>
                <span class="text-dark">Profil</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Persuratan</div>

    <li class="nav-item <?= $aktif == 'penerimaan' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('penerimaan') ?>">
            <i class="fas fa-envelope-open-text text-secondary"></i>
            
            <?php if ($this->session->login['role'] == 'petugas'): ?>
                <span class="text-dark">Surat Masuk Disposisi</span>
            <?php else: ?>
                <span class="text-dark">Surat Masuk</span>
            <?php endif; ?>

        </a>
    </li>

    <li class="nav-item <?= $aktif == 'pengeluaran' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('pengeluaran') ?>">
            <i class="fas fa-paper-plane text-secondary"></i>
            <span class="text-dark">Surat Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Laporan</div>

    <li class="nav-item <?= $aktif == 'customer' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('customer') ?>">
            <i class="fas fa-folder text-secondary"></i>
            <span class="text-dark">Laporan Surat Masuk</span>
        </a>
    </li>

    <li class="nav-item <?= $aktif == 'supplier' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('supplier') ?>">
            <i class="fas fa-folder-open text-secondary"></i>
            <span class="text-dark">Laporan Surat Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0 bg-light" id="sidebarToggle"></button>
    </div>
</ul>

<style>
    /* Sidebar fixed overlay dengan padding untuk konten utama */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 250px;
        overflow-y: auto;
        background-color: #ffffff;
        border-right: 1px solid #d1d3e2;
        transition: all 0.3s ease-in-out;
        z-index: 1030;
        /* Hide scrollbar */
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none;  /* IE 10+ */
    }

    .sidebar::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
    }

    /* Konten utama dengan padding kiri sesuai lebar sidebar */
    #content-wrapper {
        margin-left: 250px;
        width: calc(100% - 250px);
        transition: all 0.3s ease-in-out;
    }

    /* Style sidebar nav links */
    .sidebar .nav-link {
        padding: 0.75rem 1rem;
        border-left: 4px solid transparent;
        transition: all 0.3s ease-in-out;
        color: #343a40;
    }

    .sidebar .nav-link:hover {
        background-color: #f1f3f9;
        border-left: 4px solid #4e73df;
        color: #4e73df;
    }

    .sidebar .nav-item.active > .nav-link {
        background-color: #e3ebff;
        border-left: 4px solid #4e73df;
        font-weight: 600;
        color: #4e73df;
    }

    .sidebar .nav-link i {
        transition: color 0.3s ease;
    }

    .sidebar .nav-link:hover i,
    .sidebar .nav-item.active > .nav-link i {
        color: #4e73df !important;
    }

    /* Sidebar heading */
    .sidebar-heading {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        padding-left: 1rem;
        padding-top: 0.75rem;
        text-transform: uppercase;
    }

    /* Sidebar divider */
    .sidebar-divider {
        border-top: 1.5px solid #dee2e6;
        margin: 0.75rem 1rem;
    }

    /* Responsive untuk layar kecil */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.toggled {
            transform: translateX(0);
        }
        
        #content-wrapper {
            margin-left: 0;
            width: 100%;
        }
    }
</style>