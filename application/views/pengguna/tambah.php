<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('partials/head.php') ?>
    <style>
        .card-header-blue {
            background-color: #007bff; /* Bootstrap Primary */
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php $this->load->view('partials/sidebar.php') ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('pengguna') ?>">
                <!-- Topbar -->
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h1 class="h3 text-gray-800"><?= $title ?></h1>
                        <a href="<?= base_url('pengguna') ?>" class="btn btn-secondary btn-sm">
                            <i class="fa fa-reply"></i>&nbsp;Kembali
                        </a>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-10">
                            <div class="card shadow">
                                <!-- HANYA BAGIAN INI YANG BIRU -->
                                <div class="card-header card-header-blue">
                                    Isi Form Di Bawah Ini!
                                </div>

                                <div class="card-body">
                                    <form action="<?= base_url('pengguna/proses_tambah') ?>" id="form-tambah" method="POST">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="kode"><strong>Kode Pengguna</strong></label>
                                                <input type="text" name="kode" class="form-control" 
                                                    placeholder="Masukkan Kode Pengguna" required
                                                    value="Admin - <?= mt_rand(10, 99) ?>" maxlength="8" readonly>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="nama"><strong>Nama Pengguna</strong></label>
                                                <input type="text" name="nama" class="form-control" 
                                                    placeholder="Masukkan Nama Pengguna" required>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="bidang"><strong>Bidang</strong></label>
                                                <input type="text" name="bidang" class="form-control"
                                                    value="Sekertariat" readonly>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="username"><strong>Username</strong></label>
                                                <input type="text" name="username" class="form-control" 
                                                    placeholder="Masukkan Username" required>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="password"><strong>Password</strong></label>
                                                <input type="text" name="password" class="form-control" 
                                                    placeholder="Masukkan Password" required>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-save"></i>&nbsp;Simpan
                                            </button>
                                            <button type="reset" class="btn btn-danger">
                                                <i class="fa fa-times"></i>&nbsp;Batal
                                            </button>
                                        </div>
                                    </form>
                                </div> <!-- card-body -->
                            </div> <!-- card -->
                        </div> <!-- col -->
                    </div> <!-- row -->
                </div> <!-- container-fluid -->
            </div> <!-- content -->

            <!-- Footer -->
            <?php $this->load->view('partials/footer.php') ?>
        </div> <!-- content-wrapper -->
    </div> <!-- wrapper -->

    <?php $this->load->view('partials/js.php') ?>

    <script>
        $(document).ready(function () {
            let kode = $('input[name="kode"]').val().split(' - ')[1];
            let username = 'PGN' + kode;
            $('input[name="username"]').val(username);
        });
    </script>
</body>
</html>
