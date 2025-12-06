<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('partials/head.php') ?>
    <style>
        .form-section-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: #4e73df;
        }
    </style>
</head>

<body id="page-top" class="bg-light">
    <div id="wrapper">
        <?php $this->load->view('partials/sidebar.php') ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('penerimaan') ?>">
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid pb-4">
                    <div class="clearfix mb-3">
                        <h1 class="h4 text-primary float-left"><?= $title ?></h1>
                        <a href="<?= base_url('penerimaan') ?>" class="btn btn-outline-secondary btn-sm float-right">
                            <i class="fa fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white font-weight-bold">
                            <i class="fa fa-envelope mr-2"></i> Tambah Surat Masuk
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('penerimaan/proses_tambah_surat') ?>" method="POST" id="form-tambah" enctype="multipart/form-data">

                                <!-- Pembuat Surat -->
                                <div class="form-section-title">Pembuat Surat</div>
                                <div class="form-row">
                                    <div class="form-group col-md-2">
                                        <label>Kode Pegawai</label>
                                        <input type="text" name="kode_petugas" value="<?= $this->session->login['kode'] ?>" readonly class="form-control">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label>Nama Pegawai</label>
                                        <input type="text" name="nama_petugas" value="<?= $this->session->login['nama'] ?>" readonly class="form-control">
                                    </div>
                                </div>

                                <!-- Penerima Surat -->
                                <div class="form-section-title">Penerima Surat</div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="kepada">Kepada</label>
                                        <input type="text" name="kepada" id="kepada" class="form-control" placeholder="Masukkan Nama Penerima/Instansi">
                                    </div>
                                   
                                </div>

                                <!-- Informasi Umum -->
                                <div class="form-section-title">Informasi Umum</div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="no-surat">Nomor Surat</label>
                                        <input type="text" name="no_surat" id="no-surat" class="form-control" placeholder="Masukkan Nomor Surat">
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="kategori">Kategori Surat</label>
                                        <select name="kategori" id="kategori" class="form-control">
                                            <option value="">~ Pilih Kategori Surat ~</option>
                                            <option value="Edaran">Edaran</option>
                                            <option value="Tugas">Tugas</option>
                                            <option value="Perintah">Perintah</option>
                                            <option value="Undangan">Undangan</option>
                                            <option value="Permohonan">Permohonan</option>
                                            <option value="Perjalanan Dinas">Perjalanan Dinas</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="sifat">Sifat</label>
                                        <select name="sifat" id="sifat" class="form-control">
                                            <option value="">~ Pilih Sifat ~</option>
                                            <option value="Rahasia">Rahasia</option>
                                            <option value="Umum">Umum</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label for="tggl_surat">Tanggal Surat</label>
                                        <input type="text" name="tggl_surat" value="<?= date('d-m-Y') ?>" readonly class="form-control">
                                    </div>

                                    <div class="form-group col-md-10">
                                        <label for="perihal">Perihal</label>
                                        <input type="text" name="perihal" id="perihal" class="form-control" placeholder="Masukkan Perihal">
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label for="lokasi_tujuan">Lokasi Tujuan</label>
                                        <input type="text" name="lokasi_tujuan" id="lokasi_tujuan" class="form-control" placeholder="Masukkan Lokasi">
                                    </div>
                                </div>

                                <!-- Informasi Tambahan -->
                                <div class="form-section-title">Informasi Tambahan</div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="fileUpload">Unggah File</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="fileUpload" name="file_dokumen[]" multiple>
                                            <label class="custom-file-label" for="fileUpload">Pilih file</label>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="lampiran">Lampiran</label>
                                        <input type="text" name="Lampiran" id="lampiran" class="form-control" placeholder="Jumlah lampiran">
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="disposisi">Tujuan Disposisi</label>
                                        <select name="disposisi[]" id="disposisi" class="form-control" multiple>
                                            <option value="Bidang Pencatatan">Bidang Pencatatan</option>
                                            <option value="Bidang Hubungan Industrial">Bidang Hubungan Industrial</option>
                                        </select>
                                        <small class="form-text text-muted">* Tekan Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu</small>
                                    </div>
                                </div>

                                <!-- Isi dan Penutup Surat -->
                                <div class="form-section-title">Isi dan Penutup Surat</div>
                                <div class="form-group">
                                    <label for="isi_surat">Isi Surat</label>
                                    <textarea name="isi_surat" id="isi_surat" rows="5" class="form-control" placeholder="Masukkan isi surat..."></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="penutup">Penutup</label>
                                    <textarea name="penutup" id="penutup" rows="3" class="form-control" placeholder="Masukkan kalimat penutup..."></textarea>
                                </div>

                                <!-- Tombol Simpan -->
                                <div class="form-group text-right mt-4">
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="fa fa-save mr-1"></i> Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
            </div>

            <?php $this->load->view('partials/footer.php') ?>
        </div>
    </div>

    <?php $this->load->view('partials/js.php') ?>
    <script>
        // Untuk update label menjadi nama file yang dipilih
        $('.custom-file-input').on('change', function () {
            let fileNames = Array.from(this.files).map(f => f.name).join(', ');
            $(this).next('.custom-file-label').html(fileNames || 'Pilih file');
        });
    </script>
</body>

</html>