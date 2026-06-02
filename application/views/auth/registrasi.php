<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title; ?></title>

    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">

    <style>
        body {
            background-color: #f0fdf4; /* Background hijau medis super soft */
        }
        .btn-medical {
            background-color: #0f766e;
            color: white;
            border-radius: 10px;
        }
        .btn-medical:hover {
            background-color: #115e59;
            color: white;
        }
        .card-register {
            border-radius: 15px;
            border: none;
        }
        .form-control-user {
            border-radius: 10px !important;
        }
    </style>
</head>

<body class="d-flex align-items-center" style="min-height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5 card-register">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center mb-4">
                                <h1 class="h4 text-gray-900 font-weight-bold">Buat Akun Pasien Baru</h1>
                                <p class="text-muted small">Silakan lengkapi data di bawah untuk integrasi pendaftaran rawat jalan online.</p>
                            </div>

                            <form class="user" method="POST" action="<?= site_url('auth/registrasi'); ?>">
                                
                                <div class="form-group">
                                    <label class="small font-weight-bold text-secondary">Nama Lengkap Pasien</label>
                                    <input type="text" class="form-control form-control-user" name="nama" placeholder="Masukkan nama lengkap Anda..." value="<?= set_value('nama'); ?>">
                                    <?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold text-secondary">Username (Untuk Login)</label>
                                    <input type="text" class="form-control form-control-user" name="username" placeholder="Buat username unik..." value="<?= set_value('username'); ?>">
                                    <?= form_error('username', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>

                                <div class="form-group">
                                    <label class="small font-weight-bold text-secondary">Password</label>
                                    <input type="password" class="form-control form-control-user" name="password" placeholder="Minimal 5 karakter...">
                                    <?= form_error('password', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>

                                <button type="submit" class="btn btn-medical btn-user btn-block font-weight-bold shadow-sm">
                                    <i class="fas fa-user-plus mr-1"></i> Daftar Sekarang
                                </button>
                            </form>

                            <hr>
                            <div class="text-center">
                                <a class="small font-weight-bold" style="color: #0f766e;" href="<?= site_url('auth'); ?>">
                                    <i class="fas fa-arrow-left mr-1"></i> Sudah punya akun? Silakan Login
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?= base_url('assets/js/sb-admin-2.min.js'); ?>"></script>

</body>
</html>