<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Rumah Sakit Karya Bhakti Pratiwi (Simulasi)</title>
    
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">

    <style>
        /* Menggunakan warna hijau khas rumah sakit sesuai referensi gambar */
        .text-kbp { color: #155724 !important; }
        .bg-kbp { background-color: #155724 !important; }
        
        .navbar {
            border-bottom: 2px solid #e2e8f0;
        }
        .nav-link-custom {
            color: #4a5568 !important;
            font-weight: 600;
            font-size: 14px;
            margin-right: 15px;
        }
        .nav-link-custom:hover {
            color: #155724 !important;
        }
        .btn-reservasi {
            border: 2px solid #155724;
            color: #155724;
            font-weight: bold;
            border-radius: 5px;
            padding: 5px 15px;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-reservasi:hover {
            background-color: #155724;
            color: white !important;
            text-decoration: none;
        }
        
        /* Hero Section dengan Efek Fade / Transparansi Samping */
        .hero-section {
            background: rgb(255,255,255);
            background: linear-gradient(90deg, rgba(255,255,255,1) 0%, rgba(240,253,244,1) 60%, rgba(220,252,231,1) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-title {
            font-size: 48px;
            font-weight: 800;
            color: #155724;
            line-height: 1.2;
        }
        
        /* Gaya 3 Kotak Menu Pintasan di bagian bawah Hero */
        .shortcut-card {
            border: none !important;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.3s;
            background: white;
            min-height: 180px;
        }
        .shortcut-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(21,87,36,0.1);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 50px;
            background-color: #f0fdf4;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            border: 1px solid #bbf7d0;
        }
        .icon-box i {
            font-size: 24px;
            color: #155724;
        }
    </style>
</head>
<body>

    <div class="bg-light py-2 border-bottom d-none d-lg-block">
        <div class="container d-flex justify-content-between small text-secondary">
            <div><i class="fas fa-phone mr-2"></i> (0251) 8626 868</div>
            <div>
                <i class="fab fa-facebook mr-3"></i>
                <i class="fab fa-instagram mr-3"></i>
                <i class="fab fa-youtube"></i>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-white bg-white py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold text-kbp d-flex align-items-center" href="#" style="font-size: 20px; letter-spacing: 0.5px;">
                Karya Bhakti Pratiwi <span class="badge bg-kbp text-white ml-2" style="font-size: 10px; padding: 5px;">KBP</span>
            </a>
            
            <button class="navbar-toggler" type="text" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"><i class="fas fa-bars text-kbp"></i></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ml-auto align-items-center">
                    <a class="nav-link nav-link-custom" href="#">Beranda</a>
                    <a class="nav-link nav-link-custom" href="#">Tentang Kami <i class="fas fa-chevron-down style-xs" style="font-size: 10px;"></i></a>
                    <a class="nav-link nav-link-custom" href="#">Layanan</a>
                    <a class="nav-link nav-link-custom" href="#">Informasi <i class="fas fa-chevron-down" style="font-size: 10px;"></i></a>
                    <a class="nav-link nav-link-custom" href="#">Mutu</a>
                    <a class="nav-link nav-link-custom" href="#">Hubungi Kami</a>
                    <a href="<?= site_url('auth'); ?>" class="btn-reservasi ml-2">Reservasi</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 2;">
                    <h1 class="hero-title mb-4">
                        Rumah Sakit<br>Karya Bhakti Pratiwi
                    </h1>
                    <p class="text-secondary lead mb-4" style="font-size: 16px;">
                        Memberikan pelayanan kesehatan yang bermutu, profesional, dan mengutamakan keselamatan pasien demi kesehatan masyarakat yang optimal.
                    </p>
                </div>
                
                <div class="col-lg-6 text-center position-relative">
                    <i class="fas fa-clinic-medical text-kbp" style="font-size: 280px; opacity: 0.15; position: absolute; right: 10%; top: -140px;"></i>
                    <i class="fas fa-hospital text-kbp" style="font-size: 200px; opacity: 0.85;"></i>
                </div>
                
            </div>
        </div>
    </header>

    <section class="position-relative" style="margin-top: -60px; z-index: 5;">
        <div class="container">
            <div class="row justify-content-center">
                
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card shortcut-card text-center p-4">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="icon-box">
                                <i class="far fa-clock"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-0" style="font-size: 16px;">Jam Pelayanan</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card shortcut-card text-center p-4">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="icon-box" style="background-color: #fef2f2; border-color: #fee2e2;">
                                <i class="fas fa-heartbeat text-danger"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-0" style="font-size: 16px;">Gawat Darurat</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6 mb-4">
                    <a href="<?= site_url('auth/registrasi'); ?>" class="text-decoration-none">
                        <div class="card shortcut-card text-center p-4" style="border-bottom: 4px solid #155724 !important;">
                            <div class="card-body d-flex flex-column justify-content-center">
                                <div class="icon-box">
                                    <i class="fas fa-pen-nib"></i>
                                </div>
                                <h5 class="font-weight-bold text-kbp mb-0" style="font-size: 16px;">Buat Reservasi ➔</h5>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <footer class="py-4 text-center mt-5" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
        <small class="text-muted">&copy; 2026 Rumah Sakit Karya Bhakti Pratiwi (Simulasi Terintegrasi).</small>
    </footer>

    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
</body>
</html>