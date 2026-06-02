<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title><?= isset($title) ? $title : 'Rumah Sakit - CI3 SB Admin'; ?></title>

    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <link href="<?= base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet">

    <style>
        /* Mengubah warna sidebar menjadi Teal / Toska Medis yang Teduh */
        .bg-medical {
            background: linear-gradient(180deg, #1488CC 0%, #2B32B2 100%);  /* Gradasi Biru Navy Medis */
            background: linear-gradient(180deg, #0f766e 0%, #115e59 100%);  /* Gradasi Deep Teal / Toska */
        }
        
        /* Membuat sudut card dan tombol lebih soft & modern */
        .card {
            border-radius: 10px !important;
            border: none !important;
        }
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            background-color: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }
        .btn {
            border-radius: 8px !important;
        }
        
        /* Warna teks aksen toska untuk judul-judul utama */
        .text-medical {
            color: #0f766e !important;
        }
        .badge-medical {
            background-color: #ccfbf1 !important;
            color: #14532d !important;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">

        <ul class="navbar-nav bg-medical sidebar sidebar-dark accordion" id="accordionsidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-15">
                    <i class="fas fa-heartbeat text-white"></i>
                </div>
                <div class="sidebar-brand-text mx-3" style="letter-spacing: 1px; font-weight: 700;"> 
                    HEALOS <span style="font-weight: 300; font-size: 11px;">HOSPITAL</span>
                </div>
            </a>

            <hr class="sidebar-divider my-0" style="opacity: 0.15;">

            <?php if ($this->session->userdata('role') == 'admin'): ?>
                
                <li class="nav-item <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?= site_url('admin') ?>">
                        <i class="fas fa-fw fa-chart-pie"></i>
                        <span>Analisis Dashboard</span>
                    </a>
                </li>

                <hr class="sidebar-divider my-0" style="opacity: 0.15;">

                <li class="nav-item <?= ($this->uri->segment(2) == 'verifikasi') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?= site_url('admin/verifikasi') ?>">
                        <i class="fas fa-fw fa-user-check"></i>
                        <span>Verifikasi Pasien</span>
                    </a>
                </li>

            <?php else: ?>
                
                <li class="nav-item <?= ($this->uri->segment(1) == 'pasien' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?= site_url('pasien') ?>">
                        <i class="fas fa-fw fa-th-large"></i>
                        <span>Dashboard Pasien</span>
                    </a>
                </li>

                <hr class="sidebar-divider my-0" style="opacity: 0.15;">

                <li class="nav-item <?= ($this->uri->segment(2) == 'daftar') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?= site_url('pasien/daftar') ?>">
                        <i class="fas fa-fw fa-notes-medical"></i>
                        <span>Daftar Berobat</span>
                    </a>
                </li>

            <?php endif; ?>

            <hr class="sidebar-divider d-none d-md-block" style="opacity: 0.15;">

            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('auth/logout') ?>">
                    <i class="fas fa-fw fa-power-off" style="color: #fda4af;"></i>
                    <span style="color: #fda4af;">Keluar Sistem</span>
                </a>
            </li>

        </ul>
        <div id="content-wrapper" class="d-flex flex-column" style="background-color: #f8fafc;">
            <div id="content">