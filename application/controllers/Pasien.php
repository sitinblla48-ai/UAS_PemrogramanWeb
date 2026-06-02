<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // PROTEKSI: Jika belum login atau loginnya bukan sebagai pasien, tendang ke halaman login
        if (!$this->session->userdata('login') || $this->session->userdata('role') !== 'pasien') {
            $this->session->set_flashdata('error', 'Akses ditolak! Silakan login sebagai Pasien.');
            redirect('auth');
        }
        // Memuat model pasien
        $this->load->model('Pasien_model');
    }

    // Tampilan Halaman Utama / Dashboard Pasien (Riwayat Pendaftaran)
    public function index()
    {
        $data['title'] = "Dashboard Pasien - RS Karya Bhakti Pratiwi";
        
        // Ambil data pendaftaran berobat khusus milik akun yang sedang login saja
        $id_user = $this->session->userdata('id_user');
        $this->db->where('id_user', $id_user);
        $data['riwayat_berobat'] = $this->db->get('pasien')->result();

        // Tampilkan halaman utama dashboard pasien
        $this->load->view('pasien/dashboard', $data); 
    }

    // Menampilkan Form Pendaftaran Online
    public function daftar() {
        // Ambil data dokter spesialis untuk pilihan dropdown di form
        $data['dokter'] = $this->Pasien_model->get_all_dokter();
        
        $this->load->view('pasien/form_daftar', $data);
    }

    // Proses Simpan Data dari Formulir Pendaftaran Online
    public function proses_daftar() {
        // Aturan Validasi Form (Sesuai perintah soal: harus divalidasi sebelum simpan)
        $this->form_validation->set_rules('keluhan', 'Keluhan Penyakit', 'required');
        $this->form_validation->set_rules('tanggal_kunjungan', 'Tanggal Kunjungan', 'required');
        $this->form_validation->set_rules('jam_kunjungan', 'Jam Kunjungan', 'required');
        $this->form_validation->set_rules('id_dokter', 'Dokter', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal (ada inputan kosong), balikkan ke halaman form
            $this->daftar();
        } else {
            $id_user = $this->session->userdata('id_user');
            
            // Ambil data profil id_pasien berdasarkan id_user dari session login
            $pasien = $this->Pasien_model->get_pasien_by_user($id_user);

            $data_pendaftaran = [
                'id_pasien'         => $pasien->id_pasien,
                'id_dokter'         => $this->input->post('id_dokter'),
                'keluhan'           => $this->input->post('keluhan'),
                'tanggal_kunjungan' => $this->input->post('tanggal_kunjungan'),
                'jam_kunjungan'     => $this->input->post('jam_kunjungan'),
                'status'            => 'Dalam Proses' // Status default awal sesuai soal
            ];

            // Simpan ke database melalui model
            $this->Pasien_model->simpan_pendaftaran($data_pendaftaran);

            $this->session->set_flashdata('sukses', 'Pendaftaran online berhasil dikirim! Silakan cek status berkala.');
            redirect('pasien');
        }
    }

    // 1. FUNGSI UNTUK MENAMPILKAN HALAMAN FORMULIR BEROBAT
    public function tambah_berobat()
    {
        $data['title'] = "Formulir Berobat - RS Karya Bhakti Pratiwi";
        
        // Memanggil file view pasien/form_berobat.php yang barusan kamu buat
        $this->load->view('pasien/form_berobat', $data);
    }

    // 2. FUNGSI UNTUK MEMPROSES PENYIMPANAN DATA FORMULIR KE DB
    public function simpan_berobat()
    {
        // 1. KITA PASANG ATURAN VALIDASI SESUAI PERINTAH SOAL
        $this->load->library('form_validation');

        $this->form_validation->set_rules('nama_pasien', 'Nama Pasien', 'required', ['required' => 'Nama pasien wajib diisi!']);
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required', ['required' => 'Tanggal lahir wajib diisi!']);
        $this->form_validation->set_rules('no_telp', 'Nomor Telepon', 'required|numeric', [
            'required' => 'Nomor telepon wajib diisi!',
            'numeric' => 'Nomor telepon harus berupa angka!'
        ]);
        $this->form_validation->set_rules('alamat', 'Alamat', 'required', ['required' => 'Alamat wajib diisi!']);
        $this->form_validation->set_rules('keluhan', 'Keluhan Penyakit', 'required', ['required' => 'Keluhan penyakit tidak boleh kosong!']);
        $this->form_validation->set_rules('tanggal_kunjungan', 'Tanggal Kunjungan', 'required', ['required' => 'Jadwal kunjungan wajib dipilih!']);

        // 2. JIKA VALIDASI GAGAL (ada data kosong atau no_telp bukan angka)
        if ($this->form_validation->run() == FALSE) {
            $data['title'] = "Formulir Berobat - RS Karya Bhakti Pratiwi";
            $this->load->view('pasien/form_berobat', $data); // Balikin ke form dan tampilin pesan error
        } else {
            // 3. JIKA LOLOS VALIDASI, BARU SIMPAN KE DATABASE
            $data_berobat = [
                'id_user'           => $this->session->userdata('id_user'),
                'nama_pasien'       => $this->input->post('nama_pasien'),   
                'tanggal_lahir'     => $this->input->post('tanggal_lahir'),
                'alamat'            => $this->input->post('alamat'),
                'no_telp'           => $this->input->post('no_telp'),
                'keluhan'           => $this->input->post('keluhan'),
                'tanggal_kunjungan' => $this->input->post('tanggal_kunjungan'),
                'status'            => 'Dalam Proses' // Kita set default status pendaftarannya!
            ];

            $this->db->insert('pasien', $data_berobat);

            $this->session->set_flashdata('message', '<div class="alert alert-success">Formulir berobat berhasil dikirim! Silakan tunggu konfirmasi admin.</div>');
            redirect('pasien');
        }
    }

    // FUNGSI UNTUK MENGHAPUS DATA PASIEN KELUARGA
    public function hapus_pasien($id_pasien)
    {
        // Hapus data dari tabel pasien berdasarkan id_pasien
        $this->db->where('id_pasien', $id_pasien);
        $this->db->delete('pasien');

        $this->session->set_flashdata('message', '<div class="alert alert-success">Data keluarga berhasil dihapus!</div>');
        redirect('pasien/kelola_pasien');
    }
}