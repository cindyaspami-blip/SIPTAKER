<?php

class M_penerimaan extends CI_Model {
	protected $_table = 'penerimaan';

	public function lihat(){
		return $this->db->get($this->_table)->result();
	} 

	public function jumlah(){
		$query = $this->db->get($this->_table);
		return $query->num_rows();
	}

	public function lihat_no_surat($no_surat){
		return $this->db->get_where($this->_table, ['no_surat' => $no_surat])->row();
	}

	public function tambah($data){
		return $this->db->insert($this->_table, $data);
	}

	public function hapus($no_surat){
		return $this->db->delete($this->_table, ['no_surat' => $no_surat]);
	}

	 // Mengambil data pengeluaran berdasarkan no_surat
	 public function get_penerimaan_by_no_surat($no_surat) {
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
