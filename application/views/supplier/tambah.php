<!DOCTYPE html>
<html lang="en">
<head>
	<?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
	<div id="wrapper">
		<!-- load sidebar -->
		<?php $this->load->view('partials/sidebar.php') ?>

		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content" data-url="<?= base_url('supplier') ?>">
				<!-- load Topbar -->
				<?php $this->load->view('partials/topbar.php') ?>

				<div class="container-fluid">
				<div class="clearfix">
					<div class="float-left">
						<h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
					</div>
					<div class="float-right">
						<a href="<?= base_url('supplier') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
					</div>
				</div>
				<hr>
				<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-header">
                <strong>Tambah Laporan Surat Masuk</strong>
            </div>
            <div class="card-body">
			<form action="<?= base_url('supplier/proses_tambah') ?>" id="form-tambah" method="POST" enctype="multipart/form-data">
    <!-- Informasi Umum -->
    <h5>Informasi Umum</h5>
    <hr>
    <div class="form-row">
        <div class="form-group col-3">
            <label>Kode Pegawai</label>
            <input type="text" name="kode_petugas" value="<?= $this->session->login['kode'] ?>" readonly class="form-control">
        </div>
        <div class="form-group col-3">
            <label>Nama Pegawai</label>
            <input type="text" name="nama_petugas" value="<?= $this->session->login['nama'] ?>" readonly class="form-control">
        </div>

        <div class="form-group col-4">
            <label for="no-surat">No. Surat</label>
            <input type="text" name="no_surat" id="no-surat" class="form-control" placeholder="Masukkan Nomor Surat">
        </div>
        <div class="form-group col-4">
            <label for="perihal">perihal</label>
            <input type="text" name="perihal" id="perihal" class="form-control" placeholder="Masukkan Perihal">
        </div>
        <div class="form-group col-2">
            <label for="tggl_surat">Tanggal Surat</label>
            <input type="text" name="tgl_surat" value="<?= date('d-m-Y') ?>" readonly class="form-control">
        </div>

        <div class="form-group col-3">
            <label for="tgl_terima">Tanggal Pengiriman</label>
            <input type="date" name="tanggal_pengiriman" id="tgl_terima-tgl" class="form-control">
        </div>
        <div class="form-group col-4">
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
    </div>
    <div class="form-row">
        <div class="form-group col-6">
            <label>Tujuan Surat ke:</label>
            <select name="tujuan_surat" id="tujuan_surat" class="form-control"required>
                <option value="">~ Tujuan Surat ~</option>
                <option value="Bidang Penta">Bidang Penta</option>
                <option value="Bidang IPK">Bidang IPK</option>
                <option value="Bidang HI">Bidang HI</option>
                <option value="Bidang Lantas">Bidang Lantas</option>
            </select>
        </div>
    </div>
    
    <!-- Informasi Tambahan -->
    <h5>Informasi Tambahan</h5>
    <hr>
    <div class="form-row">
        <div class="form-group col-4">
            <label for="lampiran">Lampiran</label>
            <input type="text" name="lampiran" id="lampiran" class="form-control" placeholder="Lampiran">
        </div>
        <div class="form-group col-4">
            <label for="sifat">Sifat</label>
            <select name="sifat" id="sifat" class="form-control">
                <option value="">~ Pilih Sifat ~</option>
                <option value="Rahasia">Rahasia</option>
                <option value="Umum">Umum</option>
            </select>
        </div>
        <div class="form-group col-4">
            <label for="upload-file">Unggah File</label>
            <input type="file" name="file_dokumen" id="upload-file" class="form-control">
        </div>
    </div>

    <!-- Tombol -->
    <div class="form-row mt-4">
        <div class="col text-right">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
        </div>
    </div>
</form>

            </div>
        </div>
    </div>
</div>
				</div>
			</div>
			<!-- load footer -->
			<?php $this->load->view('partials/footer.php') ?>
		</div>
	</div>
	<?php $this->load->view('partials/js.php') ?>
</body>
</html>