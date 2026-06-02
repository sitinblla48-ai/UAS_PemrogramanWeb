<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm" style="border-bottom: 1px solid #e2e8f0;">

    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" style="color: #0f766e;">
        <i class="fa fa-bars"></i>
    </button>

    <div class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 font-weight-bold text-secondary" style="font-size: 14px;">
        <i class="far fa-clock text-muted mr-1"></i> Layanan Integrasi Pendaftaran Rawat Jalan Online
    </div>

    <ul class="navbar-nav ml-auto">

        <div class="topbar-divider d-none d-sm-block" style="border-right: 1px solid #e2e8f0;"></div>

        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-3 d-none d-lg-inline text-gray-600 small">
                    Halo, <strong class="text-dark"><?= $this->session->userdata('nama') ?? $this->session->userdata('username'); ?></strong>
                </span>
                <div class="img-profile rounded-circle d-flex align-items-center justify-content-center bg-light text-secondary font-weight-bold" style="width: 35px; height: 35px; border: 1px solid #cbd5e1; font-size: 12px;">
                    <?= strtoupper(substr($this->session->userdata('username'), 0, 2)); ?>
                </div>
            </a>
            
            <div class="dropdown-menu dropdown-menu-right shadow-sm animated--grow-in" aria-labelledby="userDropdown" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                <div class="dropdown-header text-xs text-uppercase font-weight-bold" style="color: #0f766e;">Hak Akses: <?= $this->session->userdata('role'); ?></div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?= site_url('auth/logout') ?>">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Keluar Aplikasi
                </a>
            </div>
        </li>

    </ul>

</nav>
<div class="container-fluid">