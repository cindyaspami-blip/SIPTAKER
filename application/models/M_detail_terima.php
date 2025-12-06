<?php

class M_detail_terima extends CI_Model {
	protected $_table = 'detail_terima';

	public function tambah($data){
		return $this->db->insert_batch($this->_table, $data);
	}

	public function lihat_no_surat($no_surat) {
        return $this->db->get_where('detail_terima', ['no_surat' => $no_surat])->result();
    }

	public function hapus($no_surat){
		return $this->db->delete($this->_table, ['no_surat' => $no_surat]);
	}
}