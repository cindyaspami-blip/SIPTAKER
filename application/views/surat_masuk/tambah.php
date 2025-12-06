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
			<div id="content" data-url="<?= base_url('surat_masuk') ?>">
				<!-- load Topbar -->
				<?php $this->load->view('partials/topbar.php') ?>

				<div class="container-fluid">
				<div class="clearfix">
					<div class="float-left">
						<h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
					</div>
					<div class="float-right">
						<a href="<?= base_url('surat_masuk') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
					</div>
				</div>
				<hr>
				<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-header">
                <strong>Tambah Surat Masuk</strong>
            </div>
            <div class="card-body">
			<form action="<?= base_url('surat_masuk/proses_tambah') ?>" id="form-tambah" method="POST" enctype="multipart/form-data">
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
            <label for="no-agenda">No. Agenda</label>
            <input type="text" name="no_agenda" id="no-agenda" class="form-control" placeholder="Masukkan Nomor Agenda">
        </div>
        <div class="form-group col-2">
            <label>Tanggal Surat</label>
            <input type="text" name="tgl_terima" value="<?= date('d/m/Y') ?>" readonly class="form-control">
        </div>

        <div class="form-group col-3">
            <label for="diterima-tgl">Diterima Tanggal</label>
            <input type="date" name="diterima_tgl" id="diterima-tgl" class="form-control">
        </div>
        <div class="form-group col-4">
            <label for="kategori">Kategori Surat</label>
            <select name="kategori" id="kategori" class="form-control">
                <option value="">~ Pilih Kategori Surat ~</option>
                <option value="Rahasia">Edaran</option>
                <option value="resmi">Tugas</option>
                <option value="Umum">Perintah</option>
                <option value="resmi">Undangan</option>
                <option value="niaga">Permohonan</option>
                <option value="resmi">Perjalanan Dinas</option>
            </select>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-6">
            <label>Disposisi ke:</label>
            <select name="disposisi" id="disposisi" class="form-control"required>
                <option value="">~ Pilih Disposisi ~</option>
                <option value="Rahasia">Edaran</option>
                <option value="resmi">Tugas</option>
                <option value="Umum">Perintah</option>
                <option value="resmi">Undangan</option>
                <option value="niaga">Permohonan</option>
                <option value="resmi">Perjalanan Dinas</option>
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
	<script>
		$(document).ready(function(){
			$('tfoot').hide()

			$(document).keypress(function(event){
		    	if (event.which == '13') {
		      		event.preventDefault();
			   	}
			})

			$('#nama_supplier').on('change', function(){
				$(this).prop('disabled', true)
				$('#reset').prop('disabled', false)
				$('input[name="nama_supplier"]').val($(this).val())
			})

			$(document).on('click', '#reset', function(){
				$('#nama_supplier').val('')
				$('#nama_supplier').prop('disabled', false)
				$(this).prop('disabled', true)
				$('input[name="nama_supplier"]').val('')
			})

			$('#nama_barang').on('change', function(){

				if($(this).val() == '') reset()
				else {
					const url_get_all_barang = $('#content').data('url') + '/get_all_barang'
					$.ajax({
						url: url_get_all_barang,
						type: 'POST',
						dataType: 'json',
						data: {nama_barang: $(this).val()},
						success: function(data){
							$('input[name="kode_barang"]').val(data.kode_barang)
							$('input[name="harga_barang"]').val(data.harga_jual)
							$('input[name="jumlah"]').val(1)
							$('input[name="satuan"]').val(data.satuan)
							$('input[name="max_hidden"]').val(data.stok)
							$('input[name="jumlah"]').prop('readonly', false)
							$('button#tambah').prop('disabled', false)

							$('input[name="sub_total"]').val($('input[name="jumlah"]').val() * $('input[name="harga_barang"]').val())
							
							$('input[name="jumlah"]').on('keydown keyup change blur', function(){
								$('input[name="sub_total"]').val($('input[name="jumlah"]').val() * $('input[name="harga_barang"]').val())
							})
						}
					})
				}
			})

			$(document).on('click', '#tambah', function(e){
				const url_keranjang_barang = $('#content').data('url') + '/keranjang_barang'
				const data_keranjang = {
					nama_barang: $('select[name="nama_barang"]').val(),
					kode_barang: $('input[name="kode_barang"]').val(),
					jumlah: $('input[name="jumlah"]').val(),
					satuan: $('input[name="satuan"]').val(),
				}

				$.ajax({
					url: url_keranjang_barang,
					type: 'POST',
					data: data_keranjang,
					success: function(data){
						if($('select[name="nama_barang"]').val() == data_keranjang.nama_barang) $('option[value="' + data_keranjang.nama_barang + '"]').hide()
						reset()

						$('table#keranjang tbody').append(data)
						$('tfoot').show()

						$('#total').html('<strong>' + hitung_total() + '</strong>')
						$('input[name="total_hidden"]').val(hitung_total())
					}
				})
			})


			$(document).on('click', '#tombol-hapus', function(){
				$(this).closest('.row-keranjang').remove()

				$('option[value="' + $(this).data('nama-barang') + '"]').show()

				if($('tbody').children().length == 0) $('tfoot').hide()
			})

			$('button[type="submit"]').on('click', function(){
				$('input[name="kode_barang"]').prop('disabled', true)
				$('select[name="nama_barang"]').prop('disabled', true)
				$('input[name="satuan"]').prop('disabled', true)
				$('input[name="jumlah"]').prop('disabled', true)
			})

			function hitung_total(){
				let total = 0;
				$('.sub_total').each(function(){
					total += parseInt($(this).text())
				})

				return total;
			}

			function reset(){
				$('#nama_barang').val('')
				$('input[name="kode_barang"]').val('')
				$('input[name="jumlah"]').val('')
				$('input[name="jumlah"]').prop('readonly', true)
				$('button#tambah').prop('disabled', true)
			}
		})
	</script>
</body>
</html>