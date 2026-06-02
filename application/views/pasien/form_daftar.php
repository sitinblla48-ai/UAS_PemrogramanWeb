<?php $this->load->view('templates/header'); ?>

<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            <i class="fas fa-notes-medical mr-2 text-success"></i>Formulir Pendaftaran Berobat (Reservasi)
        </h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4" style="border-left: 5px solid #155724; border-radius: 10px;">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-success">Silakan Lengkapi Data Kunjungan Medis</h6>
                </div>
                <div class="card-body">
                    
                    <form method="POST" action="<?= site_url('pasien/simpan_berobat'); ?>">
                        
                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_pasien" value="<?= $this->session->userdata('nama'); ?>" placeholder="Masukkan nama pasien yang akan berobat..." required style="border-radius: 8px;">
                            <small class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle text-success mr-1"></i> Jika Anda mendaftarkan orang tua atau keluarga lain, silakan **hapus nama Anda** dan ketik nama pasien yang sakit.
                            </small>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Tanggal Lahir Pasien <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_lahir" required style="border-radius: 8px;">
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Nomor Telepon / WA yang Aktif <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_telp" placeholder="Contoh: 08123456789" required style="border-radius: 8px;">
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Alamat Tempat Tinggal <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="alamat" rows="2" placeholder="Tuliskan alamat lengkap rumah pasien saat ini..." required style="border-radius: 8px;"></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Keluhan Penyakit <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="keluhan" rows="4" placeholder="Ceritakan gejala atau keluhan penyakit yang dirasakan saat ini..." required style="border-radius: 8px;"></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Rencana Tanggal & Jam Kunjungan Berobat <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="tanggal_kunjungan" required style="border-radius: 8px;">
                        </div>

                        <hr class="my-4">
                        
                        <button type="submit" class="btn btn-success font-weight-bold px-4 py-2 shadow-sm" style="background-color: #155724; border: none; border-radius: 8px;">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Formulir Berobat
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>