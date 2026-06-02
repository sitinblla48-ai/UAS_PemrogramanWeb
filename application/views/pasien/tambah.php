<?php $this->load->view('templates/header'); ?>

<div class="container-fluid py-4">
    <h1 class="h3 mb-4 text-gray-800 font-weight-bold">
        <i class="fas fa-users mr-2 text-success"></i>Data Pasien
    </h1>

    <div class="card shadow" style="border-top: 4px solid #155724; border-radius: 10px;">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-success">Isi Formulir Identitas Anggota Keluarga</h6>
        </div>
        <div class="card-body">

            <form method="post" action="<?= site_url('pasien/simpan_pasien_baru'); ?>">

                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Nama Lengkap Pasien</label>
                    <input type="text" name="nama_pasien" class="form-control" placeholder="Masukkan nama pasien (misal: Nama Ibu/Adik)..." required style="border-radius: 8px;">
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required style="border-radius: 8px;">
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Nomor Telepon / WA yang Aktif</label>
                    <input type="text" name="no_telp" class="form-control" placeholder="Contoh: 08123456789" required style="border-radius: 8px;">
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark">Alamat Tempat Tinggal Sekarang</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Tuliskan alamat lengkap rumah tinggal pasien saat ini..." required style="border-radius: 8px;"></textarea>
                </div>

                <button type="submit" class="btn btn-success font-weight-bold px-4" style="background-color: #155724; border: none; border-radius: 8px;">
                    <i class="fas fa-save mr-1"></i> Simpan Data Keluarga
                </button>
                <a href="<?= site_url('pasien'); ?>" class="btn btn-secondary font-weight-bold px-4" style="border-radius: 8px;">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>