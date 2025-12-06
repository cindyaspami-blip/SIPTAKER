<?php

use Dompdf\Dompdf;

class Penerimaan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Akses kontrol
        if ($this->session->login['role'] != 'petugas' && $this->session->login['role'] != 'admin') redirect();

        // Menu yang sedang aktif
        $this->data['aktif'] = 'penerimaan';

        // Load semua model yang dibutuhkan
        $this->load->model('M_penerimaan', 'm_penerimaan');
        $this->load->model('M_detail_terima', 'm_detail_terima');
        $this->load->model('M_detail_keluar', 'm_detail_keluar');

        // Tambahan: load model surat
        $this->load->model('M_surat', 'm_surat');
    }

    public function index()
    {
        $this->load->helper('text');

        $this->data['title'] = 'Surat Masuk';
        $this->data['semua_surat'] = $this->m_surat->get_all();
        $this->data['no'] = 1;

        $this->load->view('penerimaan/lihat', $this->data);
    }

    public function tambah()
    {
        // Set judul halaman
        $this->data['title'] = 'Tambah Surat Masuk';

        // Load view halaman tambah
        $this->load->view('penerimaan/tambah', $this->data);
    }

    public function proses_tambah_surat()
    {
       
        // Ambil data dari form
$nama_petugas    = $this->input->post('nama_petugas');
$no_surat        = $this->input->post('no_surat');
$perihal         = $this->input->post('perihal');
$tanggal_surat   = $this->input->post('tggl_surat');
$kategori        = $this->input->post('kategori');
$sifat           = $this->input->post('sifat');
$lokasi_tujuan   = $this->input->post('lokasi_tujuan');
$jmlh_lampiran   = $this->input->post('Lampiran');
$isi             = $this->input->post('isi_surat');
$penutup         = $this->input->post('penutup');

// Data penerima (kepada)
$kepada           = $this->input->post('kepada');

// Ambil data dari form (multiple select)
$disposisi_array = $this->input->post('disposisi');

// Ubah array jadi string, jika tidak dipilih isi dengan tanda strip '-'
$disposisi = !empty($disposisi_array) ? implode(',', $disposisi_array) : '-';


        // Upload multiple file dokumen
        $uploaded_files = [];
        if (!empty($_FILES['file_dokumen']['name'][0])) {
            $config['upload_path']   = './uploads/lampiran/';
            $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
            $config['max_size']      = 2048; // 2MB per file

            $this->load->library('upload');
            $files = $_FILES;
            $count = count($_FILES['file_dokumen']['name']);

            for ($i = 0; $i < $count; $i++) {
                $_FILES['file_dokumen']['name']     = $files['file_dokumen']['name'][$i];
                $_FILES['file_dokumen']['type']     = $files['file_dokumen']['type'][$i];
                $_FILES['file_dokumen']['tmp_name'] = $files['file_dokumen']['tmp_name'][$i];
                $_FILES['file_dokumen']['error']    = $files['file_dokumen']['error'][$i];
                $_FILES['file_dokumen']['size']     = $files['file_dokumen']['size'][$i];

                $this->upload->initialize($config);
                if ($this->upload->do_upload('file_dokumen')) {
                    $uploaded_data = $this->upload->data();
                    $uploaded_files[] = $uploaded_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('penerimaan');
                    return;
                }
            }
        }

        // Siapkan data surat untuk disimpan
        $data_surat = [
            'nama_petugas'       => $nama_petugas,
            'no_surat'           => $no_surat,
            'perihal'            => $perihal,
            'tgl_surat'          => date('Y-m-d', strtotime($tanggal_surat)),
            'kategori'           => $kategori,
            'sifat'              => $sifat,
            'lokasi_tujuan'      => $lokasi_tujuan,
            'jml_lampiran'       => $jmlh_lampiran,
            'disposisi'          => $disposisi,
            'isi'                => $isi,
            'penutup'            => $penutup,
            'kepada'             => $kepada,
            'foto_ttd'           => null,
            'status_persetujuan' => 'Menunggu',
            'status_revisi'      => 'Menunggu'
        ];

        

        // Simpan ke tabel surat dan ambil id_surat
        $this->db->insert('surat', $data_surat);
        $surat_id = $this->db->insert_id(); // ambil ID surat yang baru saja dibuat

        // Simpan lampiran ke tabel lampiran
        if (!empty($uploaded_files)) {
            foreach ($uploaded_files as $file_name) {
                $this->db->insert('lampiran', [
                    'surat_id'        => $surat_id,
                    'upload_lampiran' => $file_name
                ]);
            }
        }

        // Redirect kembali ke halaman daftar
        $this->session->set_flashdata('success', 'Data surat berhasil ditambahkan.');
        redirect('penerimaan');
    }

    public function detail($id_surat)
    {
        // Mengambil data dari model surat
        $data_surat = $this->m_surat->get_penerimaan_by_id($id_surat);

        // Mengambil lampiran-lampiran terkait surat
        $lampiran = $this->db->get_where('lampiran', ['surat_id' => $id_surat])->result_array();

        // Mengambil catatan revisi
    $this->db->select('revisi.*'); // Tidak ada join dengan pengguna
$this->db->from('revisi');
$this->db->where('surat_id', $id_surat);
$this->db->order_by('id', 'DESC'); // Urutkan berdasarkan ID karena tidak ada tanggal_revisi
$catatan = $this->db->get()->result_array();

        if ($data_surat) {
            $this->data['title']               = 'Detail Surat Masuk';
            $this->data['id_surat']            = $data_surat['id_surat'];
            $this->data['no_surat']            = $data_surat['no_surat'];
            $this->data['kepada']            = $data_surat['kepada'];
            $this->data['perihal']             = $data_surat['perihal'];
            $this->data['nama_petugas']        = $data_surat['nama_petugas'];
            $this->data['kategori']            = $data_surat['kategori'];
            $this->data['tgl_surat']           = $data_surat['tgl_surat'];
            $this->data['jml_lampiran']        = $data_surat['jml_lampiran'];
            $this->data['lokasi_tujuan']       = $data_surat['lokasi_tujuan'];
            $this->data['status_persetujuan']  = $data_surat['status_persetujuan'];
            $this->data['status_revisi']       = $data_surat['status_revisi'];
            $this->data['sifat']               = $data_surat['sifat'];
            $this->data['isi']                 = $data_surat['isi'];
            $this->data['penutup']             = $data_surat['penutup'];
            $this->data['lampiran']            = $lampiran;
            $this->data['catatan']             = $catatan;
            // Menampilkan view
            $this->load->view('penerimaan/detail', $this->data);
        } else {
            echo "Data tidak ditemukan!";
        }
    }

    public function hapus($id_surat)
    {
        if ($this->m_surat->hapus_bersama_lampiran($id_surat)) {
            $this->session->set_flashdata('success', 'Surat dan lampiran berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus surat!');
        }

        redirect('penerimaan');
    }

    public function export($id_surat)
    {
        // Ambil data surat
        $data_surat = $this->m_surat->get_penerimaan_by_id($id_surat);
        $lampiran = $this->db->get_where('lampiran', ['surat_id' => $id_surat])->result_array();

        if (!$data_surat) {
            show_404();
            return;
        }

        // Format tanggal ke Bahasa Indonesia
        $timestamp = strtotime($data_surat['tgl_surat']);

        $bulanIndo = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $tanggal = date('j', $timestamp);
        $bulan = $bulanIndo[(int)date('n', $timestamp)];
        $tahun = date('Y', $timestamp);

        $tgl_surat_indo = "$tanggal $bulan $tahun";

        // Tambahkan tanggal yang sudah diformat ke dalam array
        $data_surat['tgl_surat_indo'] = $tgl_surat_indo;

        // Load library mPDF
        $mpdf = new \Mpdf\Mpdf();

        // Siapkan HTML view untuk di-render ke PDF
        $data = [
            'surat' => $data_surat,
            'lampiran' => $lampiran
        ];

        // Load view untuk PDF
        $html = $this->load->view('penerimaan/pdf_surat', $data, TRUE);

        // Tulis konten ke PDF
        $mpdf->WriteHTML($html);

        // Nama file saat didownload
        $filename = 'surat-' . $data_surat['no_surat'] . '.pdf';

        // Output PDF ke browser
        $mpdf->Output($filename, 'I');
    }

    public function export_detail($no_surat)
    {
        $dompdf = new Dompdf();
        $this->data['penerimaan'] = $this->m_penerimaan->lihat_no_surat($no_surat);
        $this->data['barang_data'] = json_decode($this->data['penerimaan']->barang_data, true);
        $this->data['title'] = 'Laporan Detail Penerimaan';
        $this->data['no'] = 1;

        $dompdf->setPaper('A4', 'Landscape');
        $html = $this->load->view('penerimaan/detail_report', $this->data, true);
        $dompdf->load_html($html);
        $dompdf->render();
        $dompdf->stream('Laporan Detail Penerimaan Tanggal ' . date('d F Y'), array("Attachment" => false));
    }

    public function simpan_revisi($id_surat) {
    header('Content-Type: application/json');
    
    try {
        $data = [
            'no_surat' => $this->input->post('no_surat', true),
            'kepada' => $this->input->post('kepada', true),
            'perihal' => $this->input->post('perihal', true),
            'kategori' => $this->input->post('kategori', true),
            'jml_lampiran' => $this->input->post('jml_lampiran', true),
            'lokasi_tujuan' => $this->input->post('lokasi_tujuan', true),
            'isi' => $this->input->post('isi', true),
            'penutup' => $this->input->post('penutup', true),
            'tgl_surat' => date('Y-m-d H:i:s') // Pastikan kolom ini ada di tabel
        ];

        $this->db->where('id_surat', $id_surat);
        $success = $this->db->update('surat', $data);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Data berhasil diperbarui'
            ]);
        } else {
            throw new Exception('Gagal memperbarui data');
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error: '.$e->getMessage()
        ]);
    }
    exit;
}
}
