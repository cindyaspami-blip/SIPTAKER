<!DOCTYPE html>
<html lang="en">
<head>
	<?php $this->load->view('partials/head.php') ?>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Include jQuery -->
	
</head>

<body id="page-top">
	<div id="wrapper">
		<!-- load sidebar -->
		<?php $this->load->view('partials/sidebar.php') ?>

		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content" data-url="<?= base_url('pengeluaran') ?>">
				<!-- load Topbar -->
				<?php $this->load->view('partials/topbar.php') ?>

				<div class="container-fluid">
				<div class="clearfix">
					<div class="float-left">
						<h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
					</div>
					<div class="float-right">
						<a href="<?= base_url('pengeluaran') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
					</div>
				</div>
				<hr>
				<div class="row">
	    <div class="col">
	        <div class="card shadow">
	            <div class="card-header">
	                <strong>Detail Surat Keluar</strong>
	            </div>
	            <div class="card-body">
	            <div class="row mb-3">
	                <!-- Kiri: Nomor Agenda -->
	                <div class="col-md-6">
	                    <div class="border p-2" style="background-color:rgb(212, 216, 231);">
	                        <table class="table table-bordered">
	                            <tr>
	                                <td><strong>Keterangan</strong></td>
	                            </tr>
	                            <tr>
								<td>perihal</td>
	                                <td id="perihal"><?= isset($perihal) ? $perihal : '-' ?></td>
	                            </tr>
	                            <tr>
								<td>Sifat</td>
	                                <td id="sifat"><?= isset($sifat) ? $sifat : '-' ?></td>
	                            </tr>
								<tr>
								<td>Tanggal Surat</td>
	                                <td id="tggl_surat"><?= isset($tggl_surat) ? $tggl_surat : '-' ?></td>
	                            </tr>
	                            
	                        </table>
	                    </div>
	                </div>
	                
	                <!-- Kanan: Keterangan -->
	                <div class="col-md-6">
	                    <div class="border p-2" style="background-color:rgb(202, 220, 214);">
	                        <table class="table table-bordered" >
	                            <tr>
	                                <td><strong>Tujuan</strong></td>
	                            </tr>
	                            <tr>
								<td>Disposisi</td>
	                            <td id="disposisi"><?= isset($disposisi) ? $disposisi : '-' ?></td>
	                            </tr>
	                            <tr>
									<td>Tanggal Diterima</td>
	                                <td id="tgl_terima"><?= isset($tgl_terima) ? $tgl_terima : '-' ?></td>
	                            </tr>
	                        </table>
	                    </div>
	                </div>
	            </div>

	            <!-- Informasi Detail -->
	            <div class="row">
	                <div class="col-md-12">
	                    <div class="border mb-2" style="background-color: #e6effa;">
	                        <strong class="p-2 d-inline-block">Informasi Detail</strong>
	                    </div>
	                    <table class="table table-bordered">
	                        <tr>
	                            <td>No Surat</td>
	                            <td id="no_surat"><?= isset($no_surat) ? $no_surat : '-' ?></td>
	                        </tr>
	                        <tr>
	                            <td>Pengirim</td>
	                            <td id="nama_petugas"><?= isset($nama_petugas) ? $nama_petugas : '-' ?></td>
	                        </tr>
	                        <tr>
	                            <td>Kategori Surat</td>
	                            <td id="kategori"><?= isset($kategori) ? $kategori : '-' ?></td>
	                        </tr>
							<tr>
	                            <td>Lampiran</td>
								<td id="Lampiran"><?= isset($Lampiran) ? $Lampiran : '-' ?></td>
	                        </tr>
	                        <tr>
	                            <td>TGL. Surat</td>
	                            <td id="tgl_surat_detail"><?= isset($tgl_surat) ? $tgl_surat : date('d-m-Y') ?></td>
	                        </tr>
	                        
							<tr>
	                            <td>
	                                File: 
	                               
	                            </td>
								<td>
   									 <?php if (!empty($file_dokumen)) : ?>
       									 <a href="<?= base_url($file_dokumen) ?>" target="_blank" class="btn btn-sm btn-primary">Preview</a>
       									 <a href="<?= base_url($file_dokumen) ?>" download class="btn btn-sm btn-success">Download</a>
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
            <label for="tindak_lanjut">Tindakan Selanjutnya</label>
            <select name="tindak_lanjut" id="tindak_lanjut" class="form-control">
                <option value="">~ Tindakan Selanjutnya ~</option>
                <option value="Revisi">Revisi</option>
                <option value="Selesai">Selesai</option>
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="border p-2">
            <label for="catatan">Catatan</label>
            <input type="text" name="catatan" id="catatan" class="form-control" placeholder="Catatan">
        </div>
    </div>
</div>


	            <!-- Tombol Update dan Tutup -->
	            <div class="row mt-3">
	                <div class="col-md-12 text-end">
					<form method="post" action="<?= base_url('pengeluaran/update/' . $no_surat); ?>">
    					<button type="submit" class="btn btn-sm btn-primary">Update Data</button>
						<button class="btn btn-sm btn-danger">Tutup</button>
					</form>

	                  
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
	<script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>
	<script src="<?= base_url('sb-admin') ?>/vendor/datatables/jquery.dataTables.min.js"></script>
	<script src="<?= base_url('sb-admin') ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script>
	

</body>
</html>
