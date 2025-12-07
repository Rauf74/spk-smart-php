<!-- Cek Sesi Login -->
<?php
require_once '../components/auth-session.php';
?>
<!-- End Cek Sesi Login -->

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Perhitungan - Siswa</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/smk3.png" />
    <link rel="stylesheet" href="../assets/css/styles.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <spk-sidebar></spk-sidebar>
        <!-- Sidebar End -->

        <!-- Main wrapper -->
        <div class="body-wrapper">
            <!-- Header Start -->
            <spk-header></spk-header>
            <!-- Header End -->

            <div class="container-fluid">
                <!-- Row 1 -->
                <div class="container-fluid">
                    <h1 class="mb-4">Data Perhitungan Saya</h1>
                    <p class="fs-6 mb-4">Memperlihatkan proses kalkulasi nilai Anda secara transparan, agar Anda dapat
                        memahami dasar dari hasil rekomendasi.
                    </p>
                    <p class="fs-4 mb-4 form-label">Selamat datang,
                        <strong><?php echo htmlspecialchars($_SESSION['nama_user'] ?? 'Pengguna'); ?></strong> (NIS:
                        <?php echo htmlspecialchars($_SESSION['nis'] ?? 'N/A'); ?>)
                    </p>

                    <!-- Info Summary -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="card-title text-white">Total Kriteria</h4>
                                            <h2 class="text-white" id="totalKriteria">0</h2>
                                        </div>
                                        <div>
                                            <i class="ti ti-clipboard-list fs-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="card-title text-white">Total Alternatif</h4>
                                            <h2 class="text-white" id="totalAlternatif">0</h2>
                                        </div>
                                        <div>
                                            <i class="ti ti-list-check fs-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="card-title text-white">Total Bobot</h4>
                                            <h2 class="text-white" id="totalBobotDisplay">0</h2>
                                        </div>
                                        <div>
                                            <i class="ti ti-scale fs-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="card-title text-white">Total Normalisasi</h4>
                                            <h2 class="text-white" id="totalNormalisasiDisplay">0</h2>
                                        </div>
                                        <div>
                                            <i class="ti ti-calculator fs-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Kriteria, Bobot, dan Normalisasi -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Kriteria, Bobot, dan Normalisasi</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="myTableCombinedKriteria" class="display" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Kriteria</th>
                                            <th>Nama Kriteria</th>
                                            <th>Jenis</th>
                                            <th>Bobot (wj)</th>
                                            <th>Normalisasi (wj/∑wj)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data will be populated by DataTables -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Nilai Kriteria untuk Setiap Alternatif -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Nilai Kriteria untuk Setiap Alternatif</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="myTableNilaiKriteria" class="display" style="width:100%">
                                    <thead>
                                        <!-- Header akan dibuat dinamis oleh JavaScript -->
                                    </thead>
                                    <tbody>
                                        <!-- Data will be populated by DataTables -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Nilai Utility untuk Setiap Alternatif -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Nilai Utility untuk Setiap Alternatif</h5>
                            <p class="card-subtitle text-muted mt-2">
                                Perhitungan utility menggunakan metode SMART:<br>
                                <strong>Benefit:</strong> U(x) = (x - min) / (max - min)<br>
                                <strong>Cost:</strong> U(x) = (max - x) / (max - min)
                            </p>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="myTableNilaiUtility" class="display" style="width:100%">
                                    <thead>
                                        <!-- Header akan dibuat dinamis oleh JavaScript -->
                                    </thead>
                                    <tbody>
                                        <!-- Data will be populated by DataTables -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Nilai Akhir untuk Setiap Alternatif -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Nilai Akhir untuk Setiap Alternatif</h5>
                            <p class="card-subtitle text-muted mt-2">
                                Perhitungan nilai akhir menggunakan metode SMART: <strong>Σ(ui × wi)</strong><br>
                                Dimana <strong>ui</strong> = nilai utility dan <strong>wi</strong> = normalisasi bobot
                                kriteria
                            </p>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="myTableNilaiAkhir" class="display" style="width:100%">
                                    <thead>
                                        <!-- Header akan dibuat dinamis oleh JavaScript -->
                                    </thead>
                                    <tbody>
                                        <!-- Data will be populated by DataTables -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Row 1 End -->

                <!-- Row 2 -->
                <div class="py-6 px-6 text-center">
                    <p class="mb-0 fs-4">Design and Developed by RAUF</p>
                </div>
            </div>
        </div>
        <div class="sidebar-overlay"></div>
    </div>

    <!-- Core JS Files -->
    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../components/sidebarmenu.js"></script>
    <script src="../components/app.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Element -->
    <script type="module" src="../components/index-component.js"></script>

    <!-- Paling terakhir: JS buatan sendiri -->
    <script src="../scripts/perhitungan_siswa.js"></script>
    <script>
        window.id_user = <?php echo json_encode($_SESSION['user_id'] ?? null); ?>;
    </script>

    <!-- Sidebar Space -->
    <script src="../components/sidebar-space.js"></script>
</body>

</html>