<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Perbaikan: Nama class diawali huruf kapital
class Auth_model extends CI_Model {

    public function cek_login($username, $password)
    {
        // Tetap menggunakan MD5 sesuai pilihan kita
        return $this->db->get_where('users', [
            'username' => $username,
            'password' => md5($password)
        ])->row();
    }

    // Fungsi update_last_login dinonaktifkan/dihapus agar fokus pada perintah soal
    /*
    public function update_last_login($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->update('users', [
            'last_login' => date('Y-m-d H:i:s')
        ]);
    }
    */
}