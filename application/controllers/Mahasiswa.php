
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Cek apakah pengguna sudah login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }

        // Memanggil model mahasiswa
        $this->load->model('Mahasiswa_model');
    }

    // Menampilkan halaman data mahasiswa
    public function index() {
        $this->load->view('mahasiswa/index');
    }

    // Mengambil satu data mahasiswa berdasarkan ID
    public function get_mahasiswa($id = null) {
        $data = null;

        if (ctype_digit((string) $id)) {
            $data = $this->Mahasiswa_model->get_by_id($id);
        }

        if (!$data) {
            $data = array(
                'error' => 'Data tidak ditemukan'
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    // Memperbarui data mahasiswa
    public function update() {
        $id = $this->input->post('id');
        $nim = $this->input->post('nim');
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');

        if (!ctype_digit((string) $id) || !$nim || !$nama || !$email) {
            $status = array(
                'status' => false,
                'pesan' => 'Data tidak valid'
            );
        } else {
            $ok = $this->Mahasiswa_model->update_data($id, array(
                'nim' => $nim,
                'nama' => $nama,
                'email' => $email
            ));

            $status = array(
                'status' => (bool) $ok,
                'pesan' => $ok
                    ? 'Data berhasil diperbarui'
                    : 'Gagal memperbarui data'
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($status));
    }

    // Menambahkan data mahasiswa
    public function tambah() {
        $nim = $this->input->post('nim');
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');

        if (!$nim || !$nama || !$email) {
            $status = array(
                'status' => false,
                'pesan' => 'Semua data wajib diisi'
            );
        } else {
            $ok = $this->Mahasiswa_model->insert_data(array(
                'nim' => $nim,
                'nama' => $nama,
                'email' => $email
            ));

            $status = array(
                'status' => (bool) $ok,
                'pesan' => $ok
                    ? 'Data mahasiswa berhasil ditambahkan'
                    : 'Gagal menambahkan data mahasiswa'
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($status));
    }

    // Menghapus data mahasiswa
    public function hapus() {
        $id = $this->input->post('id');

        if (!ctype_digit((string) $id)) {
            $status = array(
                'status' => false,
                'pesan' => 'ID mahasiswa tidak valid'
            );
        } else {
            $ok = $this->Mahasiswa_model->delete_data($id);

            $status = array(
                'status' => (bool) $ok,
                'pesan' => $ok
                    ? 'Data mahasiswa berhasil dihapus'
                    : 'Gagal menghapus data mahasiswa'
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($status));
    }

    // Mengambil seluruh daftar mahasiswa dalam format JSON
    public function daftar() {
        $data = $this->Mahasiswa_model->get_all();

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

}
