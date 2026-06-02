<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard Pasien - RS Online</title>
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css');?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css');?>" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-hospital"></i></div>
                <div class="sidebar-brand-text mx-3">Portal Pasien</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-item active nav-link" href="<?= site_url('pasien');?>"><i class="fas fa-fw fa-tachometer-alt"></i> <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('pasien/daftar');?>"><i class="fas fa-fw fa-edit"></i> <span>Daftar Berobat</span></a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('auth/logout');?>"><i class="fas fa-fw fa-sign-out-alt"></i> <span>Logout</span></a>
            </li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <ul class="navbar-nav ml-auto">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small">Selamat Datang, <strong><?= $this->session->userdata('nama'); ?></strong></span>
                    </ul>
                </nav>

                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Riwayat & Status Pendaftaran</h1>

                    <?php if($this->session->flashdata('sukses')): ?>
                        <div class="alert alert-success"><?= $this->session->flashdata('sukses'); ?></div>
                    <?php endif; ?>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Data Pendaftaran Anda</h6>
                            <a href="<?= site_url('pasien/daftar');?>" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Pendaftaran Baru</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Dokter / Spesialis</th>
                                            <th>Keluhan</th>
                                            <th>Tanggal Kunjungan</th>
                                            <th>Jam</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($riwayat)): ?>
                                            <tr><td colspan="6" class="text-center">Belum ada riwayat pendaftaran berobat.</td></tr>
                                        <?php else: $no=1; foreach($riwayat as $row): ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $row->nama_dokter; ?> <br><small class="text-muted">(Spesialis <?= $row->spesialis; ?>)</small></td>
                                                <td><?= $row->keluhan; ?></td>
                                                <td><?= date('d-m-Y', strtotime($row->tanggal_kunjungan)); ?></td>
                                                <td><?= $row->jam_kunjungan; ?> WIB</td>
                                                <td>
                                                    <?php if($row->status == 'Dalam Proses'): ?>
                                                        <span class="badge badge-warning">Dalam Proses</span>
                                                    <?php elseif($row->status == 'Disetujui'): ?>
                                                        <span class="badge badge-success">Disetujui</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">Ditolak</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
    <script src="<?= base_url('assets/js/sb-admin-2.min.js');?>"></script>
</body>
</html>