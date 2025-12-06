<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
    <div id="wrapper">

        <!-- Sidebar -->
        <?php $this->load->view('partials/sidebar.php') ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content" data-url="<?= base_url('pengguna') ?>">

                <!-- Topbar -->
                <?php $this->load->view('partials/topbar.php') ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="clearfix mb-3">
                        <div class="float-left">
                            <h1 class="h3 text-gray-800 m-0"><?= $title ?></h1>
                        </div>
                        <div class="float-right">
                            <a href="<?= base_url('pengguna/export') ?>" class="btn btn-danger btn-sm">
                                <i class="fa fa-file-pdf"></i>&nbsp;Export
                            </a>
                            <a href="<?= base_url('pengguna/tambah') ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus"></i>&nbsp;Tambah
                            </a>
                        </div>
                    </div>

                    <hr>

                    <!-- Flash Message -->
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

                    <!-- Data Table -->
                    <div class="card shadow">
                        <div class="card-header">
                            <strong>Daftar Admin</strong>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Kode</th>
                                            <th>Nama</th>
                                            <th>Bidang</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($all_pengguna as $pengguna): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $pengguna->kode ?></td>
                                                <td><?= $pengguna->nama ?></td>
                                                <td><?= $pengguna->bidang ?></td>
                                                <td><?= $pengguna->username ?></td>
                                                <td><?= $pengguna->password ?></td>
                                                <td>
                                                    <a href="<?= base_url('pengguna/ubah/' . $pengguna->id) ?>" class="btn btn-success btn-sm" title="Edit">
                                                        <i class="fa fa-pen"></i>
                                                    </a>
                                                    <a href="<?= base_url('pengguna/hapus/' . $pengguna->id) ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah anda yakin?')">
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
                    <!-- End of Table -->

                </div>
                <!-- End of Container Fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php $this->load->view('partials/footer.php') ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Wrapper -->

    <!-- JavaScript Includes -->
    <?php $this->load->view('partials/js.php') ?>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>

</body>
</html>
