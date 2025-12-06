<?php

use Dompdf\Dompdf;

class Pengeluaran extends CI_Controller{
	public function __construct(){
		parent::__construct();
		date_default_timezone_set('Asia/Jakarta');
		$this->data['aktif'] = 'pengeluaran';
		$this->load->model('M_barang', 'm_barang');
		$this->load->model('M_customer', 'm_customer');
		$this->load->model('M_pengeluaran', 'm_pengeluaran');
		$this->load->model('M_detail_keluar', 'm_detail_keluar');

		$this->load->library('form_validation');
	}

	public function index(){
		$this->data['title'] = 'Surat Keluar';
		$this->data['all_pengeluaran'] = $this->m_pengeluaran->lihat();
		$this->data['no'] = 1;

		$this->load->view('pengeluaran/lihat', $this->data);
	}

	public function tambah(){
		$this->data['title'] = 'Tambah Surat Keluar';
		

		$this->load->view('pengeluaran/tambah', $this->data);
	}

	public function proses_tambah(){
		$config['upload_path'] = './uploads/dokumen/';
        $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
        $config['max_size'] = 5000;
    
        // Load library upload
        $this->load->library('upload', $config);
    
        // Validasi file upload
        if (!$this->upload->do_upload('file_dokumen')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('pengeluaran/tambah');
        } else {
            // Ambil data file yang berhasil diupload
            $upload_data = $this->upload->data();
            $file_path = './uploads/dokumen/' . $upload_data['file_name'];
    
            // Data penerimaan
            $data_keluar = [
				'nama_petugas' => $this->input->post('nama_petugas'),
                'no_surat' => $this->input->post('no_surat'),
                'kategori' => $this->input->post('kategori'),
				'perihal' => $this->input->post('perihal'),
                'disposisi' => $this->input->post('disposisi'),
                'tggl_surat' => date('Y-m-d', strtotime($this->input->post('tggl_surat'))),
                'tgl_terima' => date('Y-m-d', strtotime($this->input->post('tgl_terima'))),
                'Lampiran' => $this->input->post('Lampiran'),
                'sifat' => $this->input->post('sifat'),
                'upload' => $file_path, // Tambahkan path file ke dalam database
				
            ];
    
            // Simpan data penerimaan ke database
            if ($this->m_pengeluaran->tambah($data_keluar)) {
                $this->session->set_flashdata('success', 'Data Surat Masuk Berhasil Disimpan!');
                redirect('pengeluaran');
            } else {
                $this->session->set_flashdata('error', 'Data Surat Masuk Gagal Disimpan!');
                redirect('pengeluaran/tambah');
            }
        }
    }

	public function detail($no_surat){
		// Memuat model untuk mengambil data pengeluaran
		$this->load->model('M_pengeluaran');
		
		// Mengambil data pengeluaran berdasarkan no_surat
		$data_keluar = $this->M_pengeluaran->get_pengeluaran_by_no_surat($no_surat);
	
		// Mengecek apakah data ditemukan
		if ($data_keluar) {
			// Menyimpan data yang diambil ke dalam variabel data yang akan dikirim ke view
			$this->data['title'] = 'Detail Surat Keluar';
			$this->data['no_surat'] = $data_keluar['no_surat'];
			$this->data['perihal'] = $data_keluar['perihal'];
			$this->data['nama_petugas'] = $data_keluar['nama_petugas'];
			$this->data['kategori'] = $data_keluar['kategori'];
			$this->data['disposisi'] = $data_keluar['disposisi'];
			$this->data['tggl_surat'] = $data_keluar['tggl_surat'];
			$this->data['tgl_terima'] = $data_keluar['tgl_terima'];
			$this->data['Lampiran'] = $data_keluar['Lampiran'];
			$this->data['sifat'] = $data_keluar['sifat'];
			$this->data['tindak_lanjut'] = $data_keluar['tindak_lanjut'];
			$this->data['catatan'] = $data_keluar['catatan'];
			$this->data['file_dokumen'] = $data_keluar['upload'];
			
			// Tambahkan data lain sesuai kebutuhan
			
			// Menampilkan view dengan data
			$this->load->view('pengeluaran/detail', $this->data);
		} else {
			// Jika data tidak ditemukan, tampilkan pesan error atau redirect
			echo "Data tidak ditemukan!";
		}
	}

	public function update($no_surat)
{
    $config['upload_path'] = './uploads/dokumen/';
    $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
    $config['max_size'] = 5000;

    // Load library upload
    $this->load->library('upload', $config);

    // Validasi file upload
    if (!$this->upload->do_upload('file_dokumen')) {
        $error = $this->upload->display_errors();
        if (!empty($error)) {
            $this->session->set_flashdata('error', $error);
        }
        redirect('pengeluaran/detail/' . $no_surat);
    } else {
        // Ambil data file yang berhasil diupload
        $upload_data = $this->upload->data();
        $file_path = './uploads/dokumen/' . $upload_data['file_name'];

        // Validasi input data
        $this->form_validation->set_rules('nama_petugas', 'Nama Petugas', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('perihal', 'Perihal', 'required');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('error', validation_errors());
            // Hapus file yang sudah diupload karena validasi gagal
            unlink($file_path);
            redirect('pengeluaran/detail/' . $no_surat);
        } else {
            $data_update = [
                'nama_petugas' => $this->input->post('nama_petugas'),
                'kategori' => $this->input->post('kategori'),
                'perihal' => $this->input->post('perihal'),
                'disposisi' => $this->input->post('disposisi'),
                'tggl_surat' => date('Y-m-d', strtotime($this->input->post('tggl_surat'))),
                'tgl_terima' => date('Y-m-d', strtotime($this->input->post('tgl_terima'))),
                'Lampiran' => $this->input->post('Lampiran'),
                'sifat' => $this->input->post('sifat'),
                'tindak_lanjut' => $this->input->post('tindak_lanjut'),
                'catatan' => $this->input->post('catatan'),
                'upload' => isset($file_path) ? $file_path : null, // Hanya tambahkan jika ada file upload
            ];

            // Panggil model untuk update data
            if ($this->m_pengeluaran->update($no_surat, $data_update)) {
                $this->session->set_flashdata('success', 'Data berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Data gagal diperbarui.');
            }
            redirect('pengeluaran/detail/' . $no_surat);
        }
    }
}




	

	public function hapus($no_surat){
		if($this->m_pengeluaran->hapus($no_surat) && $this->m_detail_keluar->hapus($no_surat)){
			$this->session->set_flashdata('success', 'Invoice Pengeluaran <strong>Berhasil</strong> Dihapus!');
			redirect('pengeluaran');
		} else {
			$this->session->set_flashdata('error', 'Invoice Pengeluaran <strong>Gagal</strong> Dihapus!');
			redirect('pengeluaran');
		}
	}

	public function get_all_barang(){
		$data = $this->m_barang->lihat_nama_barang($_POST['nama_barang']);
		echo json_encode($data);
	}

	public function keranjang_barang(){
		$this->load->view('pengeluaran/keranjang');
	}

	public function export(){
		$dompdf = new Dompdf();
		// $this->data['perusahaan'] = $this->m_usaha->lihat();
		$this->data['all_pengeluaran'] = $this->m_pengeluaran->lihat();
		$this->data['title'] = 'Laporan Data Pengeluaran';
		$this->data['no'] = 1;

		$dompdf->setPaper('A4', 'Landscape');
		$html = $this->load->view('pengeluaran/report', $this->data, true);
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream('Laporan Data Pengeluaran Tanggal ' . date('d F Y'), array("Attachment" => false));
	}

	public function export_detail($no_keluar){
		$dompdf = new Dompdf();
		// $this->data['perusahaan'] = $this->m_usaha->lihat();
		$this->data['pengeluaran'] = $this->m_pengeluaran->lihat_no_keluar($no_keluar);
		$this->data['all_detail_keluar'] = $this->m_detail_keluar->lihat_no_keluar($no_keluar);
		$this->data['title'] = 'Laporan Detail Pengeluaran';
		$this->data['no'] = 1;

		$dompdf->setPaper('A4', 'Landscape');
		$html = $this->load->view('pengeluaran/detail_report', $this->data, true);
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream('Laporan Detail Pengeluaran Tanggal ' . date('d F Y'), array("Attachment" => false));
	}
}