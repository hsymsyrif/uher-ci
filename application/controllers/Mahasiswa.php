<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Mahasiswa
 *
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property Model_mahasiswa $Model_mahasiswa
 */
class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_mahasiswa');
    }

    // Halaman form input
    public function index()
    {
        $this->load->view('form_mahasiswa');
    }

    // Proses simpan data
    public function simpan()
    {
        // Validasi input
        $this->form_validation->set_rules('nim', 'NIM', 'required|trim|is_unique[mhs_17220033.nim]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required|trim');
        $this->form_validation->set_rules('program_studi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('form_mahasiswa');
        } else {
            $data = [
                'nim' => $this->input->post('nim'),
                'nama' => $this->input->post('nama'),
                'kelas' => $this->input->post('kelas'),
                'program_studi' => $this->input->post('program_studi'),
                'email' => $this->input->post('email'),
            ];

            if ($this->Model_mahasiswa->insert($data)) {
                $this->session->set_flashdata('sukses', 'Data berhasil disimpan.');
            } else {
                $this->session->set_flashdata('gagal', 'Gagal menyimpan data.');
            }
            redirect('mahasiswa');
        }
    }

    // Menampilkan daftar mahasiswa
    public function tampil()
    {
        $data['list'] = $this->Model_mahasiswa->get_all();
        $this->load->view('tampil_mahasiswa', $data);
    }

    // Hapus data berdasarkan NIM
    public function hapus($nim = null)
    {
        if ($nim !== null) {
            $this->Model_mahasiswa->delete_by_nim($nim);
        }
        redirect('mahasiswa/tampil');
    }
}
