<?php

use Dompdf\Dompdf;

class Petugas extends CI_Controller{
	public function __construct(){
		parent::__construct();
		if($this->session->login['role'] != 'petugas' && $this->session->login['role'] != 'admin') redirect();
		$this->data['aktif'] = 'surat_masuk';
		$this->load->model('M_Surat_masuk', 'm_surat_masuk');
	}

	public function index(){
		$this->data['title'] = 'Data Surat Masuk';
		$this->data['all_surat_masuk'] = $this->m_surat_masuk->lihat();
		$this->data['no'] = 1;

		$this->load->view('surat_masuk/lihat', $this->data);
	}

	public function tambah(){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Tambah Surat';
		
		$this->load->view('surat_masuk/tambah', $this->data);
		
	}

	public function proses_tambah(){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$data_terima = [
			'no_surat' => $this->input->post('no_surat'),
			'no_agenda' => $this->input->post('no_agenda'),
			'tggl_surat' => $this->input->post('tggl_surat'),
			'tgl_terima' => $this->input->post('tgl_terima'),
			'kategori' => $this->input->post('kategori'),
			'disposisi' => $this->input->post('disposisi'),
			'lampiran' => $this->input->post('lampiran'),
			'sifat' => $this->input->post('sifat'),
			'upload' => $file_path,

		];
		if($this->m_surat_masuk->tambah($data)){
			$this->session->set_flashdata('success', 'Data Pegawai <strong>Berhasil</strong> Ditambahkan!');
			redirect('surat_masuk');
		} else {
			$this->session->set_flashdata('error', 'Data Pegawai <strong>Gagal</strong> Ditambahkan!');
			redirect('surat_masuk');
		}
	}

	public function ubah($id){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Ubah Pegawai';
		$this->data['petugas'] = $this->m_petugas->lihat_id($id);

		$this->load->view('petugas/ubah', $this->data);
	}

	public function proses_ubah($id){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$data = [
			'kode' => $this->input->post('kode'),
			'nama' => $this->input->post('nama'),
			'bagian' => $this->input->post('bagian'),
			'jabatan' => $this->input->post('jabatan'),
			'username' => $this->input->post('username'),
			'password' => $this->input->post('password'),
		];

		if($this->m_surat_masuk->ubah($data, $id)){
			$this->session->set_flashdata('success', 'Data Pegawai <strong>Berhasil</strong> Diubah!');
			redirect('surat_masuk');
		} else {
			$this->session->set_flashdata('error', 'Data Pegawai <strong>Gagal</strong> Diubah!');
			redirect('surat_masuk');
		}
	}

	public function hapus($id){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Hapus data hanya untuk admin!');
			redirect('dashboard');
		}

		if($this->m_petugas->hapus($id)){
			$this->session->set_flashdata('success', 'Data Petugas <strong>Berhasil</strong> Dihapus!');
			redirect('petugas');
		} else {
			$this->session->set_flashdata('error', 'Data Petugas <strong>Gagal</strong> Dihapus!');
			redirect('petugas');
		}
	}

	public function export(){
		$dompdf = new Dompdf();
		// $this->data['perusahaan'] = $this->m_usaha->lihat();
		$this->data['all_petugas'] = $this->m_petugas->lihat();
		$this->data['title'] = 'Laporan Data Pegawai';
		$this->data['no'] = 1;

		$dompdf->setPaper('A4', 'Landscape');
		$html = $this->load->view('petugas/report', $this->data, true);
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream('Laporan Data Petugas Tanggal ' . date('d F Y'), array("Attachment" => false));
	}
}