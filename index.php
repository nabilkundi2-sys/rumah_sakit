<?php

require_once "config/koneksi.php";

require_once "models/Pasien.php";
require_once "models/PasienBPJS.php";
require_once "models/PasienAsuransiSwasta.php";
require_once "models/PasienUmum.php";

$koneksi = new Koneksi();
$conn = $koneksi->conn;

/* Statistik */
$totalPasien =
mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pasien")
);

$totalRekam =
mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM rekam_medis")
);

$totalTindakan =
mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM tindakan")
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Sistem Rumah Sakit</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    background: #f4f7fc;
}

.header {
    background: linear-gradient(135deg, #0d6efd, #0dcaf0);
    color: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 20px;
}

.card-custom {
    border: none;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,.1);
}

/* Kartu statistik bisa diklik */
.card-stat {
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
    color: inherit;
    display: block;
}

.card-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(0,0,0,.15);
    color: inherit;
}

.card-stat:hover .stat-icon {
    opacity: 1;
}

.stat-icon {
    font-size: 1.8rem;
    opacity: .5;
    transition: opacity .15s;
}

/* Baris tabel pasien bisa diklik */
.row-pasien {
    cursor: pointer;
    transition: background .1s;
}

.row-pasien:hover {
    background: #e8f0ff !important;
}

.table { background: white; }

/* Badge jenis pasien */
.badge-bpjs      { background: #0d6efd; }
.badge-asuransi  { background: #198754; }
.badge-umum      { background: #6c757d; }

</style>

</head>

<body>

<div class="container mt-4">

    <div class="header">
        <h1>🏥 Sistem Rumah Sakit</h1>
        <p>Manajemen Pasien, Rekam Medis, Tindakan dan Biaya Rawat Inap</p>
    </div>

    <!-- KARTU STATISTIK (bisa diklik) -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <a href="#section-pasien" class="card card-custom card-stat">
                <div class="card-body text-center py-4">
                    <div class="stat-icon">👤</div>
                    <h5 class="mt-1 text-muted">Total Pasien</h5>
                    <h2 class="fw-bold text-primary"><?= $totalPasien ?></h2>
                    <small class="text-muted">Klik untuk lihat data →</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="#section-rekam" class="card card-custom card-stat">
                <div class="card-body text-center py-4">
                    <div class="stat-icon">📋</div>
                    <h5 class="mt-1 text-muted">Rekam Medis</h5>
                    <h2 class="fw-bold text-success"><?= $totalRekam ?></h2>
                    <small class="text-muted">Klik untuk lihat data →</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="#section-tindakan" class="card card-custom card-stat">
                <div class="card-body text-center py-4">
                    <div class="stat-icon">💉</div>
                    <h5 class="mt-1 text-muted">Tindakan</h5>
                    <h2 class="fw-bold text-warning"><?= $totalTindakan ?></h2>
                    <small class="text-muted">Klik untuk lihat data →</small>
                </div>
            </a>
        </div>

    </div>

    <!-- DATA PASIEN -->
    <div id="section-pasien" class="card card-custom mb-4">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span>Data Pasien</span>
            <small>Klik baris untuk melihat detail</small>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Usia</th>
                        <th>Jenis</th>
                        <th>Lama Rawat</th>
                        <th>Biaya Kamar</th>
                    </tr>
                </thead>

                <tbody>

                <?php

                $pasienResult = mysqli_query($conn, "SELECT * FROM pasien");

                while($row = mysqli_fetch_assoc($pasienResult))
                {
                    // Hitung total biaya OOP untuk modal
                    switch($row['jenis_pasien']) {
                        case 'BPJS':
                            $obj = new PasienBPJS(
                                $row['id_pasien'], $row['nama'], $row['usia'],
                                $row['lama_rawat'], $row['biaya_kamar_per_hari']
                            );
                            break;
                        case 'ASURANSI':
                            $obj = new PasienAsuransiSwasta(
                                $row['id_pasien'], $row['nama'], $row['usia'],
                                $row['lama_rawat'], $row['biaya_kamar_per_hari'],
                                '-', '-', $row['limit_cover']
                            );
                            break;
                        default:
                            $obj = new PasienUmum(
                                $row['id_pasien'], $row['nama'], $row['usia'],
                                $row['lama_rawat'], $row['biaya_kamar_per_hari']
                            );
                    }

                    $totalBiaya = number_format($obj->hitungTotalBiaya(), 0, ',', '.');
                    $biayaKamar = number_format($row['biaya_kamar_per_hari'], 0, ',', '.');

                    $badgeClass = match($row['jenis_pasien']) {
                        'BPJS'     => 'badge-bpjs',
                        'ASURANSI' => 'badge-asuransi',
                        default    => 'badge-umum',
                    };

                    // Data untuk modal di-encode ke data attribute
                    $modalData = htmlspecialchars(json_encode([
                        'id'          => $row['id_pasien'],
                        'nama'        => $row['nama'],
                        'usia'        => $row['usia'],
                        'jenis'       => $row['jenis_pasien'],
                        'lama_rawat'  => $row['lama_rawat'],
                        'biaya_kamar' => 'Rp ' . $biayaKamar,
                        'total_biaya' => 'Rp ' . $totalBiaya,
                    ]), ENT_QUOTES);
                ?>

                    <tr class="row-pasien"
                        data-bs-toggle="modal"
                        data-bs-target="#modalPasien"
                        data-pasien="<?= $modalData ?>">

                        <td><?= $row['id_pasien'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['usia'] ?></td>
                        <td>
                            <span class="badge <?= $badgeClass ?>">
                                <?= $row['jenis_pasien'] ?>
                            </span>
                        </td>
                        <td><?= $row['lama_rawat'] ?> hari</td>
                        <td>Rp <?= $biayaKamar ?></td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- REKAM MEDIS -->
    <div id="section-rekam" class="card card-custom mb-4">

        <div class="card-header bg-success text-white">
            Rekam Medis
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-light">
                    <tr>
                        <th>ID Rekam</th>
                        <th>ID Pasien</th>
                        <th>Diagnosa</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $rekam = mysqli_query($conn, "SELECT * FROM rekam_medis");
                while($row = mysqli_fetch_assoc($rekam)) {
                ?>
                    <tr>
                        <td><?= $row['id_rekam'] ?></td>
                        <td><?= $row['id_pasien'] ?></td>
                        <td><?= $row['diagnosa'] ?></td>
                        <td><?= $row['tanggal_periksa'] ?></td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>

    </div>

    <!-- TINDAKAN -->
    <div id="section-tindakan" class="card card-custom mb-4">

        <div class="card-header bg-warning">
            Data Tindakan
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>ID Pasien</th>
                        <th>Nama Tindakan</th>
                        <th>Jadwal</th>
                        <th>Biaya</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $tindakan = mysqli_query($conn, "SELECT * FROM tindakan");
                while($row = mysqli_fetch_assoc($tindakan)) {
                ?>
                    <tr>
                        <td><?= $row['id_tindakan'] ?></td>
                        <td><?= $row['id_pasien'] ?></td>
                        <td><?= $row['nama_tindakan'] ?></td>
                        <td><?= $row['jadwal_tindakan'] ?></td>
                        <td>Rp <?= number_format($row['biaya_tindakan'], 0, ',', '.') ?></td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>

    </div>

    <!-- LAPORAN BIAYA OOP -->
    <div class="card card-custom mb-4">

        <div class="card-header bg-danger text-white">
            Laporan Biaya Rawat Inap (OOP)
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Total Biaya</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $pasienOOP = mysqli_query($conn, "SELECT * FROM pasien");
                while($row = mysqli_fetch_assoc($pasienOOP)) {
                    switch($row['jenis_pasien']) {
                        case 'BPJS':
                            $obj = new PasienBPJS(
                                $row['id_pasien'], $row['nama'], $row['usia'],
                                $row['lama_rawat'], $row['biaya_kamar_per_hari']
                            );
                            break;
                        case 'ASURANSI':
                            $obj = new PasienAsuransiSwasta(
                                $row['id_pasien'], $row['nama'], $row['usia'],
                                $row['lama_rawat'], $row['biaya_kamar_per_hari'],
                                '-', '-', $row['limit_cover']
                            );
                            break;
                        default:
                            $obj = new PasienUmum(
                                $row['id_pasien'], $row['nama'], $row['usia'],
                                $row['lama_rawat'], $row['biaya_kamar_per_hari']
                            );
                    }
                ?>
                    <tr>
                        <td><?= $row['id_pasien'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['jenis_pasien'] ?></td>
                        <td>Rp <?= number_format($obj->hitungTotalBiaya(), 0, ',', '.') ?></td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>

    </div>

</div><!-- /container -->


<!-- =====================================================
     MODAL DETAIL PASIEN
     ===================================================== -->
<div class="modal fade" id="modalPasien" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">👤 Detail Pasien</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" width="40%">ID Pasien</td>
                        <td><strong id="m-id"></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama</td>
                        <td><strong id="m-nama"></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Usia</td>
                        <td><strong id="m-usia"></strong> tahun</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jenis Pasien</td>
                        <td><span id="m-jenis" class="badge"></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lama Rawat</td>
                        <td><strong id="m-lama"></strong> hari</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Biaya Kamar/Hari</td>
                        <td><strong id="m-kamar"></strong></td>
                    </tr>
                    <tr class="table-light">
                        <td class="text-muted fw-bold">Total Biaya</td>
                        <td><strong id="m-total" class="text-danger fs-5"></strong></td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Isi modal saat baris diklik
document.querySelectorAll('.row-pasien').forEach(function(row) {
    row.addEventListener('click', function() {
        const data = JSON.parse(this.dataset.pasien);

        document.getElementById('m-id').textContent    = data.id;
        document.getElementById('m-nama').textContent  = data.nama;
        document.getElementById('m-usia').textContent  = data.usia;
        document.getElementById('m-lama').textContent  = data.lama_rawat;
        document.getElementById('m-kamar').textContent = data.biaya_kamar;
        document.getElementById('m-total').textContent = data.total_biaya;

        // Badge warna sesuai jenis pasien
        const badge = document.getElementById('m-jenis');
        badge.textContent = data.jenis;
        badge.className = 'badge ' + {
            'BPJS'     : 'bg-primary',
            'ASURANSI' : 'bg-success',
        }[data.jenis] ?? 'bg-secondary';
    });
});

// Smooth scroll saat kartu statistik diklik
document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>

</body>
</html>
