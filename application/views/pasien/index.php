<!-- Header Bawaan Aplikasi Pasien Kamu -->
<?php $this->load->view('templates/header'); ?>

<div class="container-fluid">

    <!-- Judul Halaman Sesuai Template Buku -->
    <h2 class="h3 mb-4 text-gray-800">Pendaftaran Pasien / Keluarga</h2>

    <!-- Tombol Tambah mengarah ke Pasien -->
    <a href="<?= site_url('pasien/tambah'); ?>" class="btn btn-primary mb-3">Tambah</a>

    <!-- Flash Data untuk Notifikasi Sukses/Edit/Hapus -->
    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">

                <!-- Menggunakan id="dataTable" agar fitur search & shorting bawaan template aktif -->
                <table class="table table-bordered" width="100%" cellspacing="0" id="dataTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pasien</th>
                            <th>Tanggal Lahir</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php $no=1; foreach($daftar_pasien as $p): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $p->nama_pasien; ?></td>
                        <td><?= date('d-m-Y', strtotime($p->tanggal_lahir)); ?></td>
                        <td><?= $p->no_telp; ?></td>
                        <td><?= $p->alamat; ?></td>

                        <td>
                            <!-- Tombol Edit Pasien -->
                            <a href="<?= site_url('pasien/edit/'.$p->id_pasien); ?>" class="btn btn-warning btn-sm">Edit</a>

                            <!-- Tombol Hapus Pasien dengan Konfirmasi Yakin -->
                            <a href="<?= site_url('pasien/hapus/'.$p->id_pasien); ?>" 
                               onclick="return confirm('Yakin ingin menghapus data keluarga ini?')" 
                               class="btn btn-danger btn-sm">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

<!-- Footer Bawaan Aplikasi Pasien Kamu -->
<?php $this->load->view('templates/footer'); ?>