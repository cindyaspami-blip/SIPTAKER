<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_surat extends CI_Model
{
    private $table = 'surat';

    public function __construct()
    {
        parent::__construct();
    }

    // Ambil semua data surat
    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    // Ambil satu data berdasarkan ID
    public function get_penerimaan_by_id($id_surat)
    {
        // Menggunakan tabel yang benar (pengeluaran)
        $this->db->where('id_surat', $id_surat);
        $query = $this->db->get($this->table); // Gunakan $this->_table untuk tabel yang konsisten

        // Memeriksa apakah data ditemukan
        if ($query->num_rows() > 0) {
            return $query->row_array(); // Mengembalikan data sebagai array
        } else {
            return null; // Jika tidak ada data ditemukan
        }
    }

    // Tambah data surat
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Update data surat
    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    // Hapus data surat
    public function hapus_bersama_lampiran($id_surat)
    {
        // Hapus lampiran terkait terlebih dahulu
        $this->db->where('surat_id', $id_surat);
        $this->db->delete('lampiran');

        // Lalu hapus surat-nya
        return $this->db->delete('surat', ['id_surat' => $id_surat]);
    }

    // Contoh: ambil semua surat yang status persetujuan "menunggu"
    public function get_surat_menunggu()
    {
        return $this->db->get_where($this->table, ['status_persetujuan' => 'menunggu'])->result();
    }
}
