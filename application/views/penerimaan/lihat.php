<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php $this->load->view('partials/sidebar.php') ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('penerimaan') ?>">
                <!-- Topbar -->
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h1 class="h3 text-gray-800"><?= $title ?></h1>
                        <div>
                            <a href="<?= base_url('penerimaan/tambah') ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus"></i> Tambah
                            </a>
                        </div>
                    </div>
                    <hr>

                    <?php if ($this->session->flashdata('success')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php elseif ($this->session->flashdata('error')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif ?>

                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <strong>Daftar Surat Masuk</strong>
                        </div>
                        <div class="card-body">
                            <!-- HAPUS .table-responsive AGAR SCROLL DATATABLES BEKERJA DENGAN BAIK -->
                            <table class="table table-striped table-bordered table-hover nowrap" id="dataTable" width="100%" cellspacing="0">
                                <thead class="table-light">
                                    <tr class="text-center align-middle">
                                        <th>No</th>
                                        <th>Petugas</th>
                                        <th>Nomor Surat</th>
                                        <th class="text-nowrap">Tanggal Dibuat</th>
                                        <th>Kategori</th>
                                        <th>Lampiran</th>
                                        <th>Sifat</th>
                                        <th>Perihal</th>
                                        <th>Persetujuan</th>
                                        <th>Revisi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($semua_surat as $surat): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($surat->nama_petugas) ?></td>
                                            <td><?= htmlspecialchars($surat->no_surat) ?></td>
                                            <td class="text-nowrap" title="<?= $surat->tgl_surat ?>">
                                                <?= date('d-m-Y', strtotime($surat->tgl_surat)) ?>
                                            </td>
                                            <td><?= htmlspecialchars($surat->kategori) ?></td>
                                            <td><?= htmlspecialchars($surat->jml_lampiran) ?></td>
                                            <td><?= htmlspecialchars($surat->sifat) ?></td>
                                            <td class="text-nowrap" title="<?= $surat->perihal ?>">
                                                <?= character_limiter($surat->perihal, 30) ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge 
                                                    <?= $surat->status_persetujuan == 'Disetujui' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                    <?= $surat->status_persetujuan ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge 
                                                    <?= $surat->status_revisi == 'Revisi' ? 'bg-error' : 'bg-warning text-dark' ?>">
                                                    <?= $surat->status_revisi ?>
                                                </span>
                                            </td>
                                            <td class="text-center text-nowrap">
                                                <a href="<?= base_url('penerimaan/detail/' . $surat->id_surat) ?>" 
                                                   class="btn btn-sm btn-success" title="Lihat Detail">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('penerimaan/hapus/' . $surat->id_surat) ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus surat ini?')" 
                                                   title="Hapus Surat">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <?php $this->load->view('partials/footer.php') ?>
        </div>
    </div>

    <!-- JS -->
    <?php $this->load->view('partials/js.php') ?>
    <script src="<?= base_url('sb-admin/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

    <!-- Inisialisasi DataTables dengan scrollX -->
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                scrollX: true
            });
        });
    </script>
</body>

</html>
