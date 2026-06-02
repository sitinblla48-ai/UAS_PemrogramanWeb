<ul class="navbar-nav bg-gradient-info sidebar sidebar-dark accordion" id="accordionsidebar">

<a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
    <div class="sidebar-brand-icon rotate-15">
        <i class="fas fa-hospital"></i>
    </div>
    <div class="sidebar-brand-text mx-3"> RS Online </div>
</a>

<hr class="sidebar-divider my-0">

<?php if ($this->session->userdata('role') == 'admin'): ?>
    
    <li class="nav-item <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= site_url('admin') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard Admin</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= ($this->uri->segment(2) == 'verifikasi') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= site_url('admin/verifikasi') ?>">
            <i class="fas fa-fw fa-check-circle"></i>
            <span>Verifikasi Berobat</span>
        </a>
    </li>

<?php else: ?>
    
    <li class="nav-item <?= ($this->uri->segment(1) == 'pasien' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= site_url('pasien') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard Pasien</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= ($this->uri->segment(2) == 'daftar') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= site_url('pasien/daftar') ?>">
            <i class="fas fa-fw fa-edit"></i>
            <span>Daftar Berobat Online</span>
        </a>
    </li>

<?php endif; ?>

<hr class="sidebar-divider d-none d-md-block">

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('auth/logout') ?>">
        <i class="fas fa-fw fa-sign-out-alt"></i>
        <span>Keluar (Logout)</span>
    </a>
</li>

</ul>