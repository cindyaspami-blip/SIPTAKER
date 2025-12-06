<!DOCTYPE html>
<html lang="id">

<head>
    <?php $this->load->view('partials/head.php') ?>
    <style>
        body {
            background-color: #f8f9fc;
        }

        .form-control[readonly] {
            background-color: #f9f9f9;
        }

        footer {
            background-color: #ffffff;
            border-top: 1px solid #dee2e6;
            padding: 1rem;
        }

        .card-header {
            font-size: 1rem;
            font-weight: 600;
        }

        .text-muted {
            font-size: 0.925rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #4e73df;
            margin-bottom: 1rem;
        }

        .card {
            border-radius: 0.75rem;
        }

        .card .card-body p {
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <?php 
        // Load sidebar dengan menambahkan parameter role
        $this->load->view('partials/sidebar.php', ['role' => $this->session->login['role']]) 
        ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('kasir') ?>">
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid">
                    <!-- Judul Halaman -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 text-gray-800"><?= $title ?? 'Beranda Sistem Informasi Surat' ?></h1>
                    </div>

                    <!-- Flash Message -->
                    <?php if ($this->session->flashdata('success')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php elseif ($this->session->flashdata('error')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <!-- Statistik -->
                    <div class="row">
                        <?php
                        // Check user role
                        $isPetugas = ($this->session->login['role'] == 'petugas');
                        
                        $cards = [
                            ['title' => 'Total Pengguna (Admin)', 'value' => $jumlah_pengguna, 'color' => 'primary', 'icon' => 'fa-users'],
                            ['title' => 'Total Petugas Operasional', 'value' => $jumlah_petugas, 'color' => 'success', 'icon' => 'fa-user-cog'],
                            ['title' => $isPetugas ? 'Surat Masuk Disposisi' : 'Jumlah Surat Masuk', 'value' => $jumlah_penerimaan, 'color' => 'info', 'icon' => 'fa-envelope-open-text'],
                            ['title' => 'Jumlah Surat Keluar', 'value' => $jumlah_pengeluaran, 'color' => 'warning', 'icon' => 'fa-paper-plane'],
                            ['title' => $isPetugas ? 'Laporan Disposisi' : 'Laporan Surat Masuk', 'value' => $jumlah_penerimaan, 'color' => 'danger', 'icon' => 'fa-file-alt'],
                            ['title' => 'Laporan Surat Keluar', 'value' => $jumlah_supplier, 'color' => 'secondary', 'icon' => 'fa-file-export'],
                        ];
                        foreach ($cards as $card) :
                        ?>
                            <div class="col-xl-4 col-md-6 mb-4">
                                <div class="card border-left-<?= $card['color'] ?> shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="mr-3">
                                                <i class="fas <?= $card['icon'] ?> fa-2x text-gray-300"></i>
                                            </div>
                                            <div>
                                                <div class="text-xs font-weight-bold text-<?= $card['color'] ?> text-uppercase mb-1"><?= $card['title'] ?></div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $card['value'] ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Informasi Instansi & Pengguna -->
                    <div class="row">
                        <!-- Profil Instansi -->
                        <div class="col-lg-6 mb-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-info text-white">
                                    <i class="fas fa-landmark mr-2"></i> Profil Instansi Pemerintah
                                </div>
                                <div class="card-body">
                                    <p><strong>Nama Sistem:</strong></p>
                                    <p class="text-muted"><?= $toko->nama_toko ?></p>
                                    <p><strong>Instansi:</strong></p>
                                    <p class="text-muted"><?= $toko->nama_pemilik ?></p>
                                    <p><strong>Telepon Instansi:</strong></p>
                                    <p class="text-muted"><?= $toko->no_telepon ?></p>
                                    <p><strong>Alamat Kantor:</strong></p>
                                    <p class="text-muted mb-0"><?= $toko->alamat ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Pengguna Login -->
                        <div class="col-lg-6 mb-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-secondary text-white">
                                    <i class="fas fa-user-shield mr-2"></i> Informasi Pengguna Sistem
                                </div>
                                <div class="card-body">
                                    <p><strong>Nama:</strong></p>
                                    <p class="text-muted"><?= $this->session->login['nama'] ?></p>
                                    <p><strong>Username:</strong></p>
                                    <p class="text-muted"><?= $this->session->login['username'] ?></p>
                                    <p><strong>Peran :</strong></p>
                                    <p class="text-muted"><?= $this->session->login['role'] ?></p>
                                    <p><strong>Waktu Login:</strong></p>
                                    <p class="text-muted mb-0"><?= $this->session->login['jam_masuk'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <?php $this->load->view('partials/footer.php') ?>
            </div>
        </div>
    </div>

    <?php $this->load->view('partials/js.php') ?>
    <script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>
</body>

</html>