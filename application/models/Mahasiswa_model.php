
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    // Mengambil data mahasiswa berdasarkan ID
    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('mahasiswa')->row();
    }

    // Mengambil semua data mahasiswa
    public function get_all() {
        $this->db->order_by('id', 'ASC');
        return $this->db->get('mahasiswa')->result();
    }

    // Memperbarui data mahasiswa
    public function update_data($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('mahasiswa', $data);
    }

    // Menambahkan data mahasiswa
    public function insert_data($data) {
        return $this->db->insert('mahasiswa', $data);
    }

    // Menghapus data mahasiswa berdasarkan ID
    public function delete_data($id) {
        $this->db->where('id', $id);
        return $this->db->delete('mahasiswa');
    }

}
