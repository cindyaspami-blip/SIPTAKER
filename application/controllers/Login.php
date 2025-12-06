<?php

class Login extends CI_Controller{
    public function __construct(){
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        if($this->session->login) redirect('dashboard');
        $this->load->model('M_petugas', 'm_petugas');
        $this->load->model('M_pengguna', 'm_pengguna');
    }

    public function index(){
        $this->load->view('login');
    }

    public function proses_login(){
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Check in petugas table
        $get_petugas = $this->m_petugas->lihat_username($username);
        if ($get_petugas) {
            $this->_proses_login($get_petugas, $password, 'petugas');
            return;
        }

        // Check in admin table
        $get_pengguna = $this->m_pengguna->lihat_username($username);
        if ($get_pengguna) {
            $this->_proses_login($get_pengguna, $password, 'admin');
            return;
        }

        // If no user found
        $this->session->set_flashdata('error', 'Username atau Password Salah!');
        redirect('login');
    }

    protected function _proses_login($user_data, $password, $role){
        if ($user_data->password == $password) {
            $session = [
                'kode' => $user_data->kode,
                'nama' => $user_data->nama,
                'username' => $user_data->username,
                'password' => $user_data->password,
                'role' => $role,
                'jam_masuk' => date('H:i:s')
            ];

            $this->session->set_userdata('login', $session);
            $this->session->set_flashdata('success', '<strong>Login</strong> Berhasil!');
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Password Salah!');
            redirect('login');
        }
    }
}
