<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien_model extends CI_Model {

    // Mencari data profil pasien berdasarkan id akun loginnya
    public function get_pasien_by_user($id_user) {
        return $this->db->get_where('pasien', ['id_user' => $id_user])->row();
    }

    // Mengambil semua dokter spesialis untuk dropdown form
    public function get_all_dokter() {
        return $this->db->get('dokter')->result();
    }

    // Memasukkan data pendaftaran baru ke MySQL
    public function simpan_pendaftaran($data) {
        return $this->db->insert('pendaftaran', $data);
    }

    // Mengambil riwayat berobat pasien + digabungkan (JOIN) dengan info dokter
    public function get_riwayat_pendaftaran($id_user) {
        $pasien = $this->get_pasien_by_user($id_user);
        if(!$pasien) return array(); // Antisipasi jika profile belum ada

        $this->db->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter');
        $this->db->where('pendaftaran.id_pasien', $pasien->id_pasien);
        $this->db->order_by('pendaftaran.id_daftar', 'DESC'); // Yang terbaru di atas
        return $this->db->get()->result();
    }
}