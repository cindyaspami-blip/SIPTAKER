<?php

use Dompdf\Dompdf;

class Barang extends CI_Controller{
	public function __construct(){
		parent::__construct();
		if($this->session->login['role'] != 'petugas' && $this->session->login['role'] != 'admin') redirect();
		$this->data['aktif'] = 'barang';
		$this->load->model('M_barang', 'm_barang');
	}

	public function index(){
		$this->data['title'] = 'Data Barang';
		$this->data['all_barang'] = $this->m_barang->lihat();
		$this->data['no'] = 1;

		$this->load->view('barang/lihat', $this->data);
	}

	public function tambah(){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Tambah Barang';

		$this->load->view('barang/tambah', $this->data);
	}
	public function proses_tambah() {
		// Mendapatkan input lainnya
		$nama_barang_hidden = $this->input->post('nama_barang_hidden');
		if (!is_array($nama_barang_hidden)) {
			$nama_barang_hidden = [];
		}
		$jumlah_barang_diterima = count($nama_barang_hidden);
	
		// Mendapatkan tanggal input
		$tggl_surat = $this->input->post('tggl_surat');
		$tgl_terima = $this->input->post('tgl_terima');
		if (empty($tggl_surat) || empty($tgl_terima)) {
			$this->session->set_flashdata('error', 'Tanggal surat dan tanggal terima tidak boleh kosong!');
			redirect('penerimaan/tambah');
		}
	
		// Format tanggal ke Y-m-d
		$tggl_surat = date('Y-m-d', strtotime($tggl_surat));
		$tgl_terima = date('Y-m-d', strtotime($tgl_terima));
	
		// Konfigurasi upload file
		$config['upload_path'] = './uploads/';
		$config['allowed_types'] = 'pdf|doc|docx|jpg|png|jpeg';
		$config['max_size'] = 2048; // Maksimal 2MB
		$this->load->library('upload', $config);
	
		// Cek apakah file diupload
		$upload_data = '';
		if ($_FILES['upload']['name']) {
			if (!$this->upload->do_upload('upload')) {
				// Jika gagal upload
				$this->session->set_flashdata('error', $this->upload->display_errors());
				redirect('penerimaan/tambah');
			} else {
				// Jika berhasil upload
				$upload_data = $this->upload->data();
				$file_path = 'uploads/' . $upload_data['file_name']; // Path file yang disimpan
			}
		}
	
		// Data penerimaan
		$data_terima = [
			'no_surat' => $this->input->post('no_surat'),
			'no_agenda' => $this->input->post('no_agenda'),
			'tggl_surat' => $tggl_surat,
			'tgl_terima' => $tgl_terima,
			'kategori' => $this->input->post('kategori'),
			'disposisi' => $this->input->post('disposisi'),
			'lampiran' => $this->input->post('lampiran'),
			'sifat' => $this->input->post('sifat'),
			'upload' => $file_path, // Menyimpan path file yang diupload
			
			
	
		// Menyimpan data penerimaan dan detail
		$data_detail_terima = [];
		for ($i = 0; $i < $jumlah_barang_diterima; $i++) {
			array_push($data_detail_terima, [
				'no_surat' => $this->input->post('no_surat'),
				'nama_barang' => $this->input->post('nama_barang_hidden')[$i],
				'jumlah' => $this->input->post('jumlah_hidden')[$i],
				'satuan' => $this->input->post('satuan_hidden')[$i],
			]);
		}
	
		// Simpan penerimaan dan detail
		if ($this->m_penerimaan->tambah($data_terima) && $this->m_detail_terima->tambah($data_detail_terima)) {
			for ($i = 0; $i < $jumlah_barang_diterima; $i++) {
				$this->m_barang->plus_stok($data_detail_terima[$i]['jumlah'], $data_detail_terima[$i]['nama_barang']) or die('Gagal menambah stok');
			}
			$this->session->set_flashdata('success', 'Invoice <strong>Penerimaan</strong> Berhasil Dibuat!');
			redirect('penerimaan');
		} else {
			$this->session->set_flashdata('error', 'Invoice <strong>Penerimaan</strong> Gagal Dibuat!');
			redirect('penerimaan/tambah');
		}
	}
	

	public function ubah($kode_barang){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Ubah Barang';
		$this->data['barang'] = $this->m_barang->lihat_id($kode_barang);

		$this->load->view('barang/ubah', $this->data);
	}

	public function proses_ubah($kode_barang){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$data = [
			'kode_barang' => $this->input->post('kode_barang'),
			'nama_barang' => $this->input->post('nama_barang'),
			'stok' => $this->input->post('stok'),
			'satuan' => $this->input->post('satuan'),
		];

		if($this->m_barang->ubah($data, $kode_barang)){
			$this->session->set_flashdata('success', 'Data Barang <strong>Berhasil</strong> Diubah!');
			redirect('barang');
		} else {
			$this->session->set_flashdata('error', 'Data Barang <strong>Gagal</strong> Diubah!');
			redirect('barang');
		}
	}

	public function hapus($kode_barang){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Hapus data hanya untuk admin!');
			redirect('dashboard');
		}
		
		if($this->m_barang->hapus($kode_barang)){
			$this->session->set_flashdata('success', 'Data Barang <strong>Berhasil</strong> Dihapus!');
			redirect('barang');
		} else {
			$this->session->set_flashdata('error', 'Data Barang <strong>Gagal</strong> Dihapus!');
			redirect('barang');
		}
	}

	public function export(){
		$dompdf = new Dompdf();
		$this->data['all_barang'] = $this->m_barang->lihat();
		$this->data['title'] = 'Laporan Data Barang';
		$this->data['no'] = 1;

		$dompdf->setPaper('A4', 'Landscape');
		$html = $this->load->view('barang/report', $this->data, true);
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream('Laporan Data Barang Tanggal ' . date('d F Y'), array("Attachment" => false));
	}
}