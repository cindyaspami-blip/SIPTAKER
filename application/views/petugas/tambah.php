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
            <div id="content" data-url="<?= base_url('petugas') ?>">

                <!-- Topbar -->
                <?php $this->load->view('partials/topbar.php') ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 text-gray-800"><?= $title ?></h1>
                        <a href="<?= base_url('petugas') ?>" class="btn btn-sm btn-secondary">
                            <i class="fa fa-reply"></i>&nbsp;Kembali
                        </a>
                    </div>

                    <!-- Card Form -->
                    <div class="row justify-content-center">
                        <div class="col-md-10">
                            <div class="card shadow mb-4">
                                <div class="card-header bg-primary text-white font-weight-bold">
                                    Isi Form Di Bawah Ini
                                </div>
                                <div class="card-body">
                                    <form action="<?= base_url('petugas/proses_tambah') ?>" method="POST" id="form-tambah">

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="kode"><strong>Kode</strong></label>
                                                <input type="text" name="kode" class="form-control" 
                                                       value="PEGAWAI - <?= mt_rand(10, 99) ?>" 
                                                       readonly required maxlength="8"
                                                       placeholder="Masukkan Kode Petugas" autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="nama"><strong>Nama</strong></label>
                                                <input type="text" name="nama" class="form-control" 
                                                       required placeholder="Masukkan Nama Petugas" autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="bagian"><strong>Bagian</strong></label>
                                                <input type="text" name="bagian" class="form-control" 
                                                       required placeholder="Masukkan Nama Bagian" autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="jabatan"><strong>Jabatan</strong></label>
                                                <input type="text" name="jabatan" class="form-control" 
                                                       required placeholder="Masukkan Jabatan" autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="username"><strong>Username</strong></label>
                                                <input type="text" name="username" class="form-control" 
                                                       readonly required placeholder="Masukkan Username" autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="password"><strong>Password</strong></label>
                                                <input type="text" name="password" class="form-control" 
                                                       required placeholder="Masukkan Password" autocomplete="off">
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="form-group d-flex justify-content-end gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-save"></i>&nbsp;Simpan
                                            </button>
                                            <button type="reset" class="btn btn-danger">
                                                <i class="fa fa-times"></i>&nbsp;Batal
                                            </button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php $this->load->view('partials/footer.php') ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php $this->load->view('partials/js.php') ?>

    <!-- Script to auto-generate username -->
    <script>
        $(document).ready(function () {
            const kode = $('input[name="kode"]').val().split(' - ');
            const username = 'PTGS' + kode[1];
            $('input[name="username"]').val(username);
        });
    </script>

</body>
</html>
