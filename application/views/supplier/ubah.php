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
	                <strong>Ubah Laporan Surat Keluar</strong>
	            </div>
	            <div class="card-body">
	           
	                <!-- Kiri: Nomor Agenda -->
	              
	            <!-- Informasi Detail -->
	            <div class="row">
	                <div class="col-md-12">
	                    <div class="border mb-2" style="background-color: #e6effa;">
	                        <strong class="p-2 d-inline-block">Informasi Detail</strong>
	                    </div>
	                    <table class="table table-bordered">
	                        <tr>
	                            <td>No Surat</td>
	                            <td><?= isset($no_surat) ? $no_surat : '-' ?></td>
	                        </tr>
	                        <tr>
	                            <td>Perihal</td>
	                            <td><?= isset($perihal) ? $perihal : '-' ?></td>
	                        </tr>
	                        <tr>
	                            <td>Kategori</td>
	                            <td><?= isset($kategori) ? $kategori : '-' ?></td>
	                        </tr>
	                        <tr>
	                            <td>TGL. Surat</td>
	                            <td><?= isset($tgl_surat) ? $tgl_surat : date('d-m-Y') ?></td>
	                        </tr>
	                        <tr>
	                            <td>Lampiran</td>
	                            <td><?= isset($lampiran) ? $lampiran : '-' ?></td>
	                        </tr>
	                        <tr>
	                            <td>
	                                File: 
	                                <?php if (isset($file_dokumen)) : ?>
	                                    <a href="<?= base_url('uploads/' . $file_dokumen) ?>" target="_blank" class="btn btn-sm btn-primary">Preview</a>
	                                    <a href="<?= base_url('uploads/' . $file_dokumen) ?>" download class="btn btn-sm btn-primary">Download</a>
	                                <?php else : ?>
	                                    <span>Tidak ada file</span>
	                                <?php endif; ?>
	                            </td>
	                        </tr>
	                    </table>
	                </div>
	            </div>

	            <!-- Tindakan Selanjutnya dan Catatan -->
	            <div class="row">
	                <div class="col-md-6">
	                    <div class="border p-2">
	                       <label for="sifat">Tindakan Selanjutnya</label>
           				<select name="sifat" id="sifat" class="form-control">
                			<option value="">~ Tindakan Selanjutnya ~</option>
                			<option value="Rahasia">Revisi</option>
               				<option value="Umum">selesai</option>
            			</select>
	                    </div>
	                </div>
	                <div class="col-md-6">
	                    <div class="border p-2">
						<label for="lampiran">Lampiran</label>
						<input type="text" name="lampiran" id="lampiran" class="form-control" placeholder="Lampiran">
	                    </div>
	                </div>
	            </div>

	            <!-- Tombol Update dan Tutup -->
	            <div class="row mt-3">
	                <div class="col-md-12 text-end">
	                    <button class="btn btn-sm btn-primary">Update Data</button>
	                    <button class="btn btn-sm btn-danger">Tutup</button>
	                </div>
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
