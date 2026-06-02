<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // PROTEKSI: Cek apakah user sudah login. Kalau belum, tendang balik ke halaman login
        if (!$this->session->userdata('login')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu!');
            redirect('auth');
        }

        // PROTEKSI: Cek role akun. Kalau bukan admin (misal pasien nyasar), tendang juga!
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak! Halaman ini khusus Admin.');
            redirect('auth');
        }

        // Load Model Admin yang baru kamu bikin tadi
        $this->load->model('Admin_model');
    }

    // 1. HALAMAN UTAMA ADMIN (DASHBOARD STATISTIK)
    public function index() {
        // Ambil data hitungan rekam medis dari database lewat model
        $data['total_pasien']      = $this->Admin_model->count_pasien();
        $data['total_pendaftaran'] = $this->Admin_model->count_pendaftaran();
        $data['total_proses']      = $this->Admin_model->count_status('Dalam Proses');

        // Judul halaman yang bakal muncul di tag <title> header
        $data['title'] = "Dashboard Admin - RS Online";
        
        // Panggil komponen template secara berurutan
        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer', $data); // $data wajib dioper ke footer agar grafik Chart.js bisa baca angkanya
    }

    // 2. HALAMAN TABEL VERIFIKASI PENDAFTARAN PASIEN
    public function verifikasi() {
        // Ambil data semua pendaftaran berobat pasien (yang hasil JOIN)
        $data['pendaftaran'] = $this->Admin_model->get_all_pendaftaran();
        $data['title']       = "Verifikasi Pendaftaran Pasien";

        // Panggil template dan view verifikasi
        $this->load->view('templates/header', $data);
        $this->load->view('templates/topbar');
        $this->load->view('admin/verifikasi', $data);
        $this->load->view('templates/footer');
    }

    // 3. FUNGSI PROSES VERIFIKASI (AKSI TOMBOL SETUJUI / TOLAK)
    public function update_status($id_daftar, $status_baru) {
        // Validasi input status, pastikan hanya menerima 'Disetujui' atau 'Ditolak'
        $status = ($status_baru === 'Disetujui') ? 'Disetujui' : 'Ditolak';
        
        // Kirim perintah update data ke Model Admin
        $this->Admin_model->update_status_pendaftaran($id_daftar, $status);
        
        // Set pesan notifikasi sukses untuk ditampilkan di halaman verifikasi
        $this->session->set_flashdata('sukses', 'Pendaftaran berhasil diperbarui menjadi: <strong>' . $status . '</strong>');
        
        // Kembalikan admin ke halaman tabel verifikasi pendaftaran
        redirect('admin/verifikasi');
    }
}