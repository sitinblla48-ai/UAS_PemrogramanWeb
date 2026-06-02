<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ... (Komentar bawaan CodeIgniter biarkan saja tidak apa-apa)

// 1. ATUR HALAMAN UTAMA KE CONTROLLER WELCOME (Landing Page KBP)
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// 2. RUTE MANUAL BIAR URL KAMU TETEP RAPI & AMAN
$route['login'] = 'auth';
$route['login/proses'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['registrasi'] = 'auth/registrasi';