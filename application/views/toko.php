<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('partials/head.php') ?>
    <style>
        .form-section label {
            font-weight: 600;
        }

        .form-section textarea,
        .form-section input {
            border-radius: 0.5rem;
        }

        .form-section .btn {
            min-width: 110px;
        }

        .form-section .card-header {
            font-size: 1rem;
            font-weight: 600;
            background-color: #4e73df;
            color: white;
            border-bottom: 1px solid #e3e6f0;
        }

        .btn-group .btn {
            margin-right: 0.4rem;
        }

        .btn-group .btn:last-child {
            margin-right: 0;
        }

        .form-section hr {
            margin: 1.5rem 0;
        }

        .form-section .card {
            border: 1px solid #e3e6f0;
            border-radius: 0.75rem;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <?php $this->load->view('partials/sidebar.php') ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('kasir') ?>">
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid form-section">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h1 class="h3 text-gray-800"><?= $title ?></h1>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-sm btn-secondary">
                            <i class="fa fa-reply"></i> Kembali
                        </a>
                    </div>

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

                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card shadow">
                                <div class="card-header">
                                    <i class="fa fa-id-card mr-2"></i>Form Identitas Sistem
                                </div>
                                <div class="card-body">
                                    <form action="<?= base_url('toko/proses_ubah') ?>" method="POST" id="form-tambah">
                                        <div class="form-group">
                                            <label for="nama_toko">Nama Sistem</label>
                                            <input type="text" name="nama_toko" id="nama_toko" value="<?= $toko->nama_toko ?>" class="form-control" placeholder="Masukan Nama Sistem" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="nama_pemilik">Instansi</label>
                                            <input type="text" name="nama_pemilik" id="nama_pemilik" value="<?= $toko->nama_pemilik ?>" class="form-control" placeholder="Masukan Nama Penanggung Jawab" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="no_telepon">Nomor Telepon Instansi</label>
                                            <input type="number" name="no_telepon" id="no_telepon" value="<?= $toko->no_telepon ?>" class="form-control" placeholder="Masukan No Telepon" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="alamat">Alamat Instansi</label>
                                            <textarea name="alamat" id="alamat" rows="3" class="form-control" placeholder="Masukan Alamat" readonly><?= $toko->alamat ?></textarea>
                                        </div>

                                        <hr>

                                        <div class="form-group text-right">
                                            <div class="btn-group" role="group">
                                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                                                <button type="button" class="btn btn-success" id="ubah"><i class="fa fa-pen"></i> Ubah</button>
                                                <button type="reset" class="btn btn-danger"><i class="fa fa-times"></i> Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $this->load->view('partials/footer.php') ?>
            </div>
        </div>
    </div>

    <?php $this->load->view('partials/js.php') ?>
    <script>
        $(document).ready(function () {
            $('#ubah').on('click', function () {
                $('#nama_toko, #nama_pemilik, #no_telepon, #alamat').prop('readonly', false).addClass('border-primary');
            });

            $('button[type="reset"]').on('click', function () {
                $('#nama_toko, #nama_pemilik, #no_telepon, #alamat').prop('readonly', true).removeClass('border-primary');
            });
        });
    </script>
</body>

</html>
