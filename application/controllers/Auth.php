<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        // Load model autentikasi
        $this->load->model('Auth_model');
    }

    // 1. HALAMAN UTAMA LOGIN
    public function index()
    {
        // Jika user sudah terlanjur login, langsung lempar ke dashboard masing-masing 
        if ($this->session->userdata('login')) {
            if ($this->session->userdata('role') == 'admin') {
                redirect('admin');
            } else {
                redirect('pasien');
            }
        }
        // Menampilkan view login di folder views/auth/login.php
        $this->load->view('auth/login');
    }

    // 2. PROSES AKSI LOGIN
    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Memanggil fungsi cek_login di model Auth_model
        $user = $this->Auth_model->cek_login($username, $password);

        if ($user){
            // Set data session user yang berhasil login
            $data = [
                'id_user'  => $user->id_user, 
                'username' => $user->username,
                'nama'     => $user->nama, // Agar nama asli muncul di topbar custom medis
                'role'     => $user->role,
                'login'    => TRUE
            ];

            $this->session->set_userdata($data);

            // Alihkan halaman sesuai role/hak akses di database
            if ($user->role == 'admin') {
                redirect('admin'); 
            } else {
                redirect('pasien'); 
            }
        } else {
            // Jika gagal, kirim pesan error dan kembalikan ke halaman login
            $this->session->set_flashdata('error', 'Username atau Password salah');
            redirect('auth');
        }
    }

    // 3. HALAMAN & PROSES REGISTRASI PASIEN BARU
    public function registrasi()
    {
        $this->load->library('form_validation');
        
        // Validasi input form (Nama tabel diset 'users' sesuai databasemu)
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]', [
            'required' => 'Username tidak boleh kosong!',
            'is_unique' => 'Username ini sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]', [
            'required' => 'Password tidak boleh kosong!',
            'min_length' => 'Password minimal 5 karakter!'
        ]);
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required', [
            'required' => 'Nama lengkap wajib diisi!'
        ]);

        if ($this->form_validation->run() == FALSE) {
            // Jika data belum diisi / salah, tampilkan form registrasi
            $data['title'] = "Pendaftaran Akun Pasien Baru";
            $this->load->view('auth/registrasi', $data);
        } else {
            // Jika validasi sukses, siapkan data untuk disimpan
            $data_pasien = [
                'username' => $this->input->post('username'),
                'password' => md5($this->input->post('password')), // Enkripsi MD5
                'nama'     => $this->input->post('nama'),
                'role'     => 'pasien' // Default role otomatis sebagai pasien
            ];
            
            // Simpan ke tabel 'users'
            $this->db->insert('users', $data_pasien); 
            
            // Sekaligus masukkan ke tabel 'pasien' agar relasi data pasien aman
            $this->db->insert('pasien', [
                'nama_pasien' => $this->input->post('nama')
            ]);

            // Beri notifikasi sukses dan kembalikan ke halaman login
            $this->session->set_flashdata('error', 'Akun berhasil dibuat! Silakan login.');
            redirect('auth');
        }
    }

    // 4. PROSES LOGOUT
    public function logout()
    {
        // Hancurkan semua data session login
        $this->session->sess_destroy();
        redirect('auth');
    }
}