<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {

    // 1. Menghitung total semua pasien di tabel 'pasien'
    public function count_pasien() {
        return $this->db->count_all('pasien');
    }

    // 2. Menghitung total semua pendaftaran di tabel 'pendaftaran'
    public function count_pendaftaran() {
        return $this->db->count_all('pendaftaran');
    }

    // 3. Menghitung pendaftaran yang statusnya tertentu (Misal: 'Dalam Proses')
    public function count_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('pendaftaran');
    }

    // 4. Mengambil semua data pendaftaran pasien untuk tabel verifikasi admin (JOIN)
    public function get_all_pendaftaran() {
        // Kita gabungkan (JOIN) tabel pendaftaran dengan pasien dan dokter agar infonya lengkap
        $this->db->select('pendaftaran.*, pasien.nama_pasien, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter');
        $this->db->order_by('pendaftaran.id_daftar', 'DESC'); // Data terbaru muncul di paling atas
        return $this->db->get()->result();
    }

    // 5. Mengubah status pendaftaran (Disetujui / Ditolak) berdasarkan tombol yang diklik admin
    public function update_status_pendaftaran($id_daftar, $status) {
        $this->db->where('id_daftar', $id_daftar);
        return $this->db->update('pendaftaran', ['status' => $status]);
    }
}