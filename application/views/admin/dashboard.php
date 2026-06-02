<h1 class="h3 mb-4 text-gray-800">Dashboard Analisis Admin</h1>

<div class="row">

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pasien Terdaftar</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pasien; ?> Orang</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pendaftaran Berobat</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pendaftaran; ?> Data</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Verifikasi (Proses)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_proses; ?> Pasien</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Grafik Visualisasi Data Rumah Sakit</h6>
            </div>
            <div class="card-body">
                <div class="chart-bar" style="position: relative; height:320px;">
                    <canvas id="chartDashboard"></canvas>
                </div>
                <hr>
                <small class="text-muted">Grafik batang di atas otomatis membaca data jumlah rekam medis secara real-time langsung dari database MySQL.</small>
            </div>
        </div>
    </div>
</div>