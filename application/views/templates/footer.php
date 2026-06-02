</div> 
</div>
<footer class="sticky-footer bg-white">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Aplikasi Pendaftaran RS Online <?= date('Y'); ?></span>
        </div>
    </div>
</footer>
</div>
</div>
<script src="<?= base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>
<script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js');?>"></script>

<script src="<?= base_url('assets/vendor/datatables/jquery.dataTables.min.js');?>"></script>
<script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js');?>"></script>
<script src="<?= base_url('assets/vendor/chart.js/Chart.min.js');?>"></script>

<script src="<?= base_url('assets/js/sb-admin-2.min.js');?>"></script>

<script>
    $(document).ready(function(){
        // Ini otomatis mengaktifkan fitur search & paging pada tabel yang punya id="dataTable"
        $('#dataTable').DataTable({
            "language": {
                "search": "Cari data:",
                "lengthMenu": "Tampilkan _MENU_ data", // Perbaikan typo 'lengtMenu' -> 'lengthMenu'
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "paginate":{
                    "previous": "Sebelumnya",
                    "next": "Berikutnya"
                }
            }
        });
    });
</script>

<script>
    var ctx = document.getElementById("chartDashboard");
    if (ctx) { // Kita beri kondisi 'if' supaya tidak error saat chart dipanggil di halaman yang tidak ada grafik
        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                // Diubah dari Kategori/Buku menjadi data Rumah Sakit sesuai soal UAS
                labels: ['Total Pasien', 'Total Pendaftaran', 'Dalam Proses'],
                datasets: [{
                    label: 'Jumlah Data', // Perbaikan dari 'labels' -> 'label' (tunggal) agar legenda chart muncul rapi
                    data: [
                        <?= $total_pasien ?? 0; ?>,
                        <?= $total_pendaftaran ?? 0; ?>,
                        <?= $total_proses ?? 0; ?>
                    ],
                    backgroundColor: [
                        '#4e73df', // Biru
                        '#1cc88a', // Hijau
                        '#f6c23e'  // Kuning (melambangkan proses)
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false }, // Menyembunyikan kotak label atas karena sudah ada warna masing-masing
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            stepSize: 1 // Agar skala grafik naik per 1 angka (bagus untuk data awal yang masih sedikit)
                        }
                    }]
                }
            }
        });
    }
</script>
</body>
</html>