<?php

class M_pengeluaran extends CI_Model {
    // Tentukan nama tabel
    protected $_table = 'pengeluaran';

    // Mengambil semua data dari tabel pengeluaran
    public function lihat() {
        return $this->db->get($this->_table)->result();
    }

    // Menghitung jumlah data dalam tabel pengeluaran
    public function jumlah() {
        $query = $this->db->get($this->_table);
        return $query->num_rows();
    }

    // Mengambil data berdasarkan no_surat
    public function lihat_no_keluar($no_surat) {
        return $this->db->get_where($this->_table, ['no_surat' => $no_surat])->row();
    }

    // Menambah data pengeluaran
    public function tambah($data) {
        return $this->db->insert($this->_table, $data);
    }

    public function update($no_surat, $data){
    $this->db->where('no_surat', $no_surat);
    return $this->db->update('pengeluaran', $data);
    }


    // Menghapus data berdasarkan no_surat
    public function hapus($no_surat) {
        return $this->db->delete($this->_table, ['no_surat' => $no_surat]);
    }

    // Mengambil data pengeluaran berdasarkan no_surat
    public function get_pengeluaran_by_no_surat($no_surat) {
        // Menggunakan tabel yang benar (pengeluaran)
        $this->db->where('no_surat', $no_surat);
        $query = $this->db->get($this->_table); // Gunakan $this->_table untuk tabel yang konsisten
        
        // Memeriksa apakah data ditemukan
        if ($query->num_rows() > 0) {
            return $query->row_array(); // Mengembalikan data sebagai array
        } else {
            return null; // Jika tidak ada data ditemukan
        }
    }
}
