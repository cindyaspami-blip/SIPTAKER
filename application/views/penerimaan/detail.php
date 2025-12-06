<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('partials/head.php') ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .revisi-history {
            border-left: 3px solid #ffc107;
            padding-left: 15px;
            margin-bottom: 15px;
        }
        .revisi-item {
            background-color: #fff8e1;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .revisi-meta {
            font-size: 0.8rem;
            color: #6c757d;
        }
        .revisi-number {
            background-color: #ffc107;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }
        .editable-field {
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            width: 100%;
            border: 1px solid #ced4da;
            padding: 0.375rem 0.75rem;
        }
        .editable-field:not([readonly]) {
            background-color: #fff8e1 !important;
            border: 1px solid #ffc107 !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        }
        #cancel-edit {
            display: none;
        }
        .auto-expand {
            resize: none;
            overflow: hidden;
            min-height: 60px;
        }
        .edit-mode .editable-text {
            display: none;
        }
        .edit-mode .editable-field {
            display: block !important;
        }
        .editable-field {
            display: none;
        }
    </style>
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
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h1 class="h3 text-gray-800"><?= $title ?></h1>
                        <a href="<?= base_url('penerimaan') ?>" class="btn btn-sm btn-secondary">
                            <i class="fa fa-reply"></i> Kembali
                        </a>
                    </div>
                    <hr>

                    <!-- Detail Surat Card -->
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <strong>Detail Surat Masuk</strong>
                        </div>

                        <div class="card-body">
                            <div class="row mb-4">
                                <!-- Kolom Kiri -->
                                <div class="col-md-9">
                                    <div class="border rounded p-3 bg-light h-100">
                                        <h6 class="text-primary mb-2 font-weight-bold">Keterangan</h6>

                                        <!-- Informasi Pegawai -->
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small">Nama Pegawai</label>
                                                <input type="text" class="form-control form-control-sm bg-white"
                                                    value="<?= isset($nama_petugas) ? $nama_petugas : '-' ?>" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small">Sifat</label>
                                                <input type="text" class="form-control form-control-sm bg-white"
                                                    value="<?= isset($sifat) ? $sifat : '-' ?>" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small">Tanggal Dibuat</label>
                                                <input type="text" class="form-control form-control-sm bg-white"
                                                    value="<?= isset($tgl_surat) ? $tgl_surat : '-' ?>" readonly>
                                            </div>
                                        </div>

                                        <!-- Status -->
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small">Status Persetujuan</label>
                                                <?php
                                                $status = isset($status_persetujuan) ? $status_persetujuan : '-';
                                                switch ($status) {
                                                    case 'Disetujui':
                                                        $color = 'bg-success text-white';
                                                        $icon = 'fa-check-circle';
                                                        break;
                                                    case 'Menunggu':
                                                        $color = 'bg-warning text-dark';
                                                        $icon = 'fa-hourglass-half';
                                                        break;
                                                    default:
                                                        $color = 'bg-secondary text-white';
                                                        $icon = 'fa-question-circle';
                                                }
                                                ?>
                                                <div class="form-control form-control-sm d-flex align-items-center <?= $color ?>">
                                                    <i class="fa <?= $icon ?> mr-2"></i> <?= $status ?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label text-muted small">Status Revisi</label>
                                                <?php
                                                $status = isset($status_revisi) ? $status_revisi : '-';
                                                switch ($status) {
                                                    case 'Revisi':
                                                        $color = 'bg-danger text-white';
                                                        $icon = 'fa-times-circle';
                                                        break;
                                                    case 'Sudah Revisi':
                                                        $color = 'bg-info text-white';
                                                        $icon = 'fa-check';
                                                        break;
                                                    case 'Menunggu':
                                                        $color = 'bg-warning text-dark';
                                                        $icon = 'fa-hourglass-start';
                                                        break;
                                                    default:
                                                        $color = 'bg-secondary text-white';
                                                        $icon = 'fa-question-circle';
                                                }
                                                ?>
                                                <div class="form-control form-control-sm d-flex align-items-center <?= $color ?>">
                                                    <i class="fa <?= $icon ?> mr-2"></i> <?= $status ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Tombol Disposisi -->
                                <div class="col-md-3">
                                    <div class="border rounded p-3 bg-white h-100 d-flex flex-column justify-content-evenly">
                                        <div>
                                            <h6 class="text-secondary">Disposisi</h6>
                                            <p class="small text-muted mb-2">Pilih disposisi untuk surat ini jika diperlukan.</p>
                                        </div>
                                        <button class="btn btn-success btn-sm mt-auto">
                                            <i class="fa fa-paper-plane mr-1"></i> Pilih
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Lengkap & Tombol Aksi -->
                            <div class="border rounded px-3 pt-3 bg-white">
                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                    <h6 class="text-info font-weight-bold mb-0">Informasi Lengkap</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="<?= base_url('penerimaan/export/' . $id_surat) ?>" class="btn btn-outline-danger btn-sm mr-2">
                                            <i class="fa fa-file-pdf me-1"></i> Export PDF
                                        </a>
                                        <a href="#" class="btn btn-warning btn-sm mr-2" id="btn-revisi">
                                            <i class="fa fa-edit me-1"></i> Revisi
                                        </a>
                                        <a href="#" class="btn btn-secondary btn-sm mr-2" id="cancel-edit">
                                            <i class="fa fa-times me-1"></i> Batal
                                        </a>
                                        <a href="#" class="btn btn-success btn-sm" id="btn-simpan">
                                            <i class="fa fa-save me-1"></i> Simpan Perubahan
                                        </a>
                                    </div>
                                </div>

                                <!-- Tabel Informasi -->
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="25%">Nomor Surat</th>
                                        <td>
                                            <span class="editable-text"><?= isset($no_surat) ? $no_surat : '-' ?></span>
                                            <input type="text" class="editable-field form-control" name="no_surat" value="<?= isset($no_surat) ? $no_surat : '-' ?>" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Kepada</th>
                                        <td>
                                            <span class="editable-text"><?= isset($kepada) ? $kepada : '-' ?></span>
                                            <input type="text" class="editable-field form-control" name="kepada" value="<?= isset($kepada) ? $kepada : '-' ?>" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Perihal</th>
                                        <td>
                                            <span class="editable-text"><?= isset($perihal) ? $perihal : '-' ?></span>
                                            <input type="text" class="editable-field form-control" name="perihal" value="<?= isset($perihal) ? $perihal : '-' ?>" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Kategori</th>
                                        <td>
                                            <span class="editable-text"><?= isset($kategori) ? $kategori : '-' ?></span>
                                            <input type="text" class="editable-field form-control" name="kategori" value="<?= isset($kategori) ? $kategori : '-' ?>" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Lampiran</th>
                                        <td>
                                            <span class="editable-text"><?= isset($jml_lampiran) ? $jml_lampiran : '-' ?></span>
                                            <input type="text" class="editable-field form-control" name="jml_lampiran" value="<?= isset($jml_lampiran) ? $jml_lampiran : '-' ?>" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Lokasi Tujuan</th>
                                        <td>
                                            <span class="editable-text"><?= isset($lokasi_tujuan) ? $lokasi_tujuan : '-' ?></span>
                                            <input type="text" class="editable-field form-control" name="lokasi_tujuan" value="<?= isset($lokasi_tujuan) ? $lokasi_tujuan : '-' ?>" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Isi Surat</th>
                                        <td>
                                            <div class="editable-text"><?= isset($isi) ? nl2br(htmlspecialchars($isi)) : '-' ?></div>
                                            <textarea class="editable-field form-control auto-expand" name="isi" readonly><?= isset($isi) ? htmlspecialchars($isi) : '-' ?></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Penutup</th>
                                        <td>
                                            <div class="editable-text"><?= isset($penutup) ? nl2br(htmlspecialchars($penutup)) : '-' ?></div>
                                            <textarea class="editable-field form-control auto-expand" name="penutup" readonly><?= isset($penutup) ? htmlspecialchars($penutup) : '-' ?></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>File Lampiran</th>
                                        <td>
                                            <?php if (!empty($lampiran)) : ?>
                                                <?php foreach ($lampiran as $file) : ?>
                                                    <a href="<?= base_url('uploads/lampiran/' . $file['upload_lampiran']) ?>" target="_blank"
                                                        class="btn btn-sm btn-primary mb-1">
                                                        Preview <?= $file['upload_lampiran'] ?>
                                                    </a><br>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <span class="text-muted">Tidak ada file</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Bagian Catatan Revisi -->
                                <div class="mt-4">
                                    <h6 class="text-info font-weight-bold mb-3">Riwayat Revisi</h6>
                                    
                                    <?php 
                                    // Filter revisi hanya untuk surat yang sedang dilihat
                                    $revisi_surat = array_filter($catatan, function($item) use ($id_surat) {
                                        return $item['surat_id'] == $id_surat;
                                    });
                                    ?>
                                    
                                    <?php if (!empty($revisi_surat)): ?>
                                        <div class="revisi-history">
                                            <?php foreach ($revisi_surat as $item): ?>
                                                <div class="revisi-item mb-3">
                                                    <div class="d-flex align-items-start">
                                                        <span class="revisi-number"><?= $item['revisi_ke'] ?></span>
                                                        <div>
                                                            <div class="revisi-content">
                                                                <?= !empty($item['catatan']) ? htmlspecialchars($item['catatan']) : '<span class="text-muted">(Tidak ada catatan)</span>' ?>
                                                            </div>
                                                            <div class="revisi-meta mt-1">
                                                                <small class="text-muted">
                                                                    Revisi ke-<?= $item['revisi_ke'] ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-secondary">
                                            <i class="fas fa-info-circle"></i> Tidak ada catatan revisi untuk surat ini
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <?php $this->load->view('partials/footer.php') ?>
        </div>
    </div>

    <!-- JavaScript Files -->
    <?php $this->load->view('partials/js.php') ?>
    <script src="<?= base_url('sb-admin/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>

    <!-- Custom Scripts -->
    <script>
        $(document).ready(function () {
            // Inisialisasi auto-expand untuk textarea
            function initAutoExpand() {
                $('.auto-expand').each(function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
            }
            initAutoExpand();

            // Fungsi untuk mengaktifkan edit
            function enableEditing() {
                $('body').addClass('edit-mode');
                $('#btn-revisi')
                    .removeClass('btn-warning')
                    .addClass('btn-danger')
                    .html('<i class="fa fa-edit me-1"></i> Mode Edit Aktif');
                $('#cancel-edit').show();
                $('#btn-simpan').show();
                $('.editable-field').prop('readonly', false);
                
                // Focus ke field pertama
                $('.editable-field').first().focus();
                initAutoExpand();
            }
            
            // Fungsi untuk menonaktifkan edit
            function disableEditing() {
                $('body').removeClass('edit-mode');
                $('#btn-revisi')
                    .removeClass('btn-danger')
                    .addClass('btn-warning')
                    .html('<i class="fa fa-edit me-1"></i> Revisi');
                $('#cancel-edit').hide();
                $('.editable-field').prop('readonly', true);
            }
            
            // Tombol Revisi
            $('#btn-revisi').on('click', function(e) {
                e.preventDefault();
                enableEditing();
            });
            
            // Tombol Batal
            $('#cancel-edit').on('click', function(e) {
                e.preventDefault();
                disableEditing();
            });
            
            // Auto-expand textarea saat diketik
            $(document).on('input', '.auto-expand', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
            
          $('#btn-simpan').on('click', function(e) {
    e.preventDefault();
    
    if (confirm('Apakah Anda yakin ingin menyimpan perubahan?')) {
        var btn = $(this);
        btn.html('<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...')
           .prop('disabled', true);
        
        $.ajax({
            url: '<?= base_url('penerimaan/simpan_revisi/' . $id_surat) ?>',
            type: 'POST',
            data: {
                no_surat: $('[name="no_surat"]').val(),
                kepada: $('[name="kepada"]').val(),
                perihal: $('[name="perihal"]').val(),
                kategori: $('[name="kategori"]').val(),
                jml_lampiran: $('[name="jml_lampiran"]').val(),
                lokasi_tujuan: $('[name="lokasi_tujuan"]').val(),
                isi: $('[name="isi"]').val(),
                penutup: $('[name="penutup"]').val()
            },
            success: function(response) {
                if (response.success) {
                    alert('Perubahan berhasil disimpan!');
                    location.reload();
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                alert('Error: ' + xhr.responseText);
            },
            complete: function() {
                btn.html('<i class="fa fa-save me-1"></i> Simpan Perubahan')
                   .prop('disabled', false);
            }
        });
    }
});
        });
    </script>
</body>
</html>