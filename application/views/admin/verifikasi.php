<h1 class="h3 mb-4 text-gray-800">Verifikasi Pendaftaran Berobat</h1>

<?php if($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success text-center shadow-sm">
        <?= $this->session->flashdata('sukses'); ?>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-info">Daftar Pengajuan Pasien Online</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Pasien</th>
                        <th>Dokter Tujuan</th>
                        <th>Keluhan Penyakit</th>
                        <th>Jadwal Kunjungan</th>
                        <th>Status</th>
                        <th class="text-center" width="20%">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($pendaftaran as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= $row->nama_pasien; ?></strong></td>
                            <td>
                                <?= $row->nama_dokter; ?> 
                                <br><small class="text-muted">(Spesialis <?= $row->spesialis; ?>)</small>
                            </td>
                            <td>➔ <em>"<?= $row->keluhan; ?>"</em></td>
                            <td>
                                <i class="fas fa-calendar-alt text-gray-400"></i> <?= date('d-m-Y', strtotime($row->tanggal_kunjungan)); ?>
                                <br><small><i class="fas fa-clock text-gray-400"></i> <?= $row->jam_kunjungan; ?> WIB</small>
                            </td>
                            <td>
                                <?php if($row->status == 'Dalam Proses'): ?>
                                    <span class="badge badge-warning p-2">Dalam Proses</span>
                                <?php elseif($row->status == 'Disetujui'): ?>
                                    <span class="badge badge-success p-2">Disetujui</span>
                                <?php else: ?>
                                    <span class="badge badge-danger p-2">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($row->status == 'Dalam Proses'): ?>
                                    <a href="<?= site_url('admin/update_status/'.$row->id_daftar.'/Disetujui'); ?>" class="btn btn-success btn-sm btn-icon-split mb-1">
                                        <span class="icon text-white-50"><i class="fas fa-check"></i></span>
                                        <span class="text">Setujui</span>
                                    </a>
                                    
                                    <a href="<?= site_url('admin/update_status/'.$row->id_daftar.'/Ditolak'); ?>" class="btn btn-danger btn-sm btn-icon-split mb-1" onclick="return confirm('Apakah Anda yakin ingin MENOLAK pendaftaran pasien ini?')">
                                        <span class="icon text-white-50"><i class="fas fa-times"></i></span>
                                        <span class="text">Tolak</span>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small"><i class="fas fa-lock"></i> Selesai Diproses</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
        </div>
    </div>
</div>