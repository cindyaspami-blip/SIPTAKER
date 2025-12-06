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
					<div class="clearfix mb-3">
						<div class="float-left">
							<h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
						</div>
						<div class="float-right">
							<?php if ($this->session->login['role'] == 'admin'): ?>
								<a href="<?= base_url('petugas/export') ?>" class="btn btn-danger btn-sm">
									<i class="fa fa-file-pdf"></i>&nbsp;&nbsp;Export
								</a>
								<a href="<?= base_url('petugas/tambah') ?>" class="btn btn-primary btn-sm">
									<i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah
								</a>
							<?php endif ?>
						</div>
					</div>

					<!-- Alert Messages -->
					<?php if ($this->session->flashdata('success')) : ?>
						<div class="alert alert-success alert-dismissible fade show" role="alert">
							<?= $this->session->flashdata('success') ?>
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					<?php elseif($this->session->flashdata('error')) : ?>
						<div class="alert alert-danger alert-dismissible fade show" role="alert">
							<?= $this->session->flashdata('error') ?>
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					<?php endif ?>

					<!-- Data Table Card -->
					<div class="card shadow">
						<div class="card-header">
							<strong>Daftar Pegawai</strong>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
									<thead class="thead-light">
										<tr>
											<th>No</th>
											<th>Kode</th>
											<th>Nama</th>
											<th>Bagian</th>
											<th>Jabatan</th>
											<th>Username</th>
											<?php if ($this->session->login['role'] == 'admin'): ?>
												<th>Password</th>
												<th>Aksi</th>
											<?php endif ?>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($all_petugas as $petugas): ?>
											<tr>
												<td><?= $no++ ?></td>
												<td><?= $petugas->kode ?></td>
												<td><?= $petugas->nama ?></td>
												<td><?= $petugas->bagian ?></td>
												<td><?= $petugas->jabatan ?></td>
												<td><?= $petugas->username ?></td>
												<?php if ($this->session->login['role'] == 'admin'): ?>
													<td><?= $petugas->password ?></td>
													<td>
														<a href="<?= base_url('petugas/ubah/' . $petugas->id) ?>" class="btn btn-success btn-sm">
															<i class="fa fa-pen"></i>
														</a>
														<a href="<?= base_url('petugas/hapus/' . $petugas->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin?')">
															<i class="fa fa-trash"></i>
														</a>
													</td>
												<?php endif ?>
											</tr>
										<?php endforeach ?>
									</tbody>
								</table>
							</div>
						</div>				
					</div>

				</div>
				<!-- End Container -->

			</div>
			<!-- End Content -->

			<!-- Footer -->
			<?php $this->load->view('partials/footer.php') ?>

		</div>
		<!-- End Content Wrapper -->

	</div>
	<!-- End Wrapper -->

	<!-- JavaScript -->
	<?php $this->load->view('partials/js.php') ?>
	<script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>
	<script src="<?= base_url('sb-admin/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
	<script src="<?= base_url('sb-admin/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

</body>
</html>
