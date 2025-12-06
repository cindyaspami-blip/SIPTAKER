<?php

use Dompdf\Dompdf;

class Supplier extends CI_Controller{
	public function __construct(){
		parent::__construct();
		if($this->session->login['role'] != 'petugas' && $this->session->login['role'] != 'admin') redirect();
		$this->load->model('M_supplier', 'm_supplier');
		$this->data['aktif'] = 'supplier';
	}

	public function index(){
		$this->data['title'] = 'Laporan Surat Keluar';
		$this->data['all_supplier'] = $this->m_supplier->lihat();
		$this->data['no'] = 1;

		$this->load->view('supplier/lihat', $this->data);
	}

	public function tambah(){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Tambah Laporan Surat Keluar';

		$this->load->view('supplier/tambah', $this->data);
	}

	public function proses_tambah(){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$config['upload_path'] = './uploads/dokumen/';
        $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
        $config['max_size'] = 5000;

		$this->load->library('upload', $config);
    
        // Validasi file upload
        if (!$this->upload->do_upload('file_dokumen')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('supplier/tambah');
        } else {
            // Ambil data file yang berhasil diupload
            $upload_data = $this->upload->data();
            $file_path = './uploads/dokumen/' . $upload_data['file_name'];
    
            // Data penerimaan
            $data = [
                'no_surat' => $this->input->post('no_surat'),
                'perihal' => $this->input->post('perihal'),
                'kategori' => $this->input->post('kategori'),
                'tujuan_surat' => $this->input->post('tujuan_surat'),
                'tgl_surat' => date('Y-m-d', strtotime($this->input->post('tgl_surat'))),
                'tanggal_pengiriman' => date('Y-m-d', strtotime($this->input->post('tanggal_pengiriman'))),
                'lampiran' => $this->input->post('lampiran'),
                'sifat' => $this->input->post('sifat'),
                'upload' => $file_path, // Tambahkan path file ke dalam database
            ];
    
            // Simpan data penerimaan ke database
            if ($this->m_supplier->tambah($data)) {
                $this->session->set_flashdata('success', 'Data Laporan Surat Masuk Berhasil Disimpan!');
                redirect('supplier');
            } else {
                $this->session->set_flashdata('error', 'Data Laporan Surat Masuk Gagal Disimpan!');
                redirect('supplier/tambah');
            }
        }
    }

	public function ubah($no_surat){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Ubah Laporan Surat Keluar';
		$this->data['supplier'] = $this->m_supplier->lihat_id($no_surat);

		$this->load->view('supplier/ubah', $this->data);
	}

	public function proses_ubah($kode){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$data = [
			'kode' => $this->input->post('kode'),
			'nama' => $this->input->post('nama'),
			'email' => $this->input->post('email'),
			'telepon' => $this->input->post('telepon'),
			'alamat' => $this->input->post('alamat'),
		];

		if($this->m_supplier->ubah($data, $kode)){
			$this->session->set_flashdata('success', 'Laporan Surat Keluar <strong>Berhasil</strong> Diubah!');
			redirect('supplier');
		} else {
			$this->session->set_flashdata('error', 'Laporan Surat Keluar <strong>Gagal</strong> Diubah!');
			redirect('supplier');
		}
	}

	public function hapus($no_surat){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Hapus data hanya untuk admin!');
			redirect('dashboard');
		}
		
		if($this->m_supplier->hapus($no_surat)){
			$this->session->set_flashdata('success', 'Laporan Surat Keluar <strong>Berhasil</strong> Dihapus!');
			redirect('supplier');
		} else {
			$this->session->set_flashdata('error', 'Laporan Surat Keluar<strong>Gagal</strong> Dihapus!');
			redirect('supplier');
		}
	}

	public function export(){
		$dompdf = new Dompdf();
		$this->data['all_supplier'] = $this->m_supplier->lihat();
		$this->data['title'] = 'Laporan Laporan Surat Keluar';
		$this->data['no'] = 1;

		$dompdf->setPaper('A4', 'Landscape');
		$html = $this->load->view('supplier/report', $this->data, true);
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream('Laporan Data Supplier Tanggal ' . date('d F Y'), array("Attachment" => false));
	}
}