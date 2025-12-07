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
  <title>Data Perangkingan</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/smk3.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <!-- Font Awesome untuk ikon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body data-nama-sekolah="SMK Muhammadiyah 3 Tangerang Selatan" data-logo-path="../assets/images/smk3.png">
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
          <h1 class="mb-4">Hasil Perangkingan</h1>
          <p class="fs-6 mb-4">Menyajikan peringkat rekomendasi program studi untuk semua siswa, dilengkapi fitur filter
            untuk melihat hasil per individu.
          </p>

          <!-- Tombol Aksi -->
          <div class="mb-3">
            <button type="button" class="btn btn-success m-1" id="refreshData">
              <i class="fas fa-sync-alt"></i> Refresh Data
            </button>
            <button type="button" class="btn btn-info m-1" id="eksporData">
              <i class="fas fa-download"></i> Ekspor Data
            </button>
          </div>

          <!-- Dropdown Pilih Siswa -->
          <div class="mb-4">
            <label for="pilihSiswa" class="form-label">Pilih Siswa:</label>
            <select id="pilihSiswa" class="form-select" style="width: 300px;">
              <option value="" selected disabled>Pilih Siswa</option>
              <!-- Opsi siswa akan dimuat oleh JavaScript -->
            </select>
          </div>

          <!-- Card Statistik Perangkingan -->
          <div class="row mb-4">
            <div class="col-md-3">
              <div class="card bg-primary text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between">
                    <div>
                      <h4 class="card-title text-white">Total Alternatif</h4>
                      <h2 id="totalAlternatif" class="text-white">-</h2>
                    </div>
                    <div class="align-self-center">
                      <i class="fas fa-list-ol fa-2x"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card bg-success text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between">
                    <div>
                      <h4 class="card-title text-white">Nilai Tertinggi</h4>
                      <h2 id="nilaiTertinggi" class="text-white">-</h2>
                    </div>
                    <div class="align-self-center">
                      <i class="fas fa-arrow-up fa-2x"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card bg-warning text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between">
                    <div>
                      <h4 class="card-title text-white">Nilai Terendah</h4>
                      <h2 id="nilaiTerendah" class="text-white">-</h2>
                    </div>
                    <div class="align-self-center">
                      <i class="fas fa-arrow-down fa-2x"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card bg-info text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between">
                    <div>
                      <h4 class="card-title text-white">Rata-rata</h4>
                      <h2 id="rataRata" class="text-white">-</h2>
                    </div>
                    <div class="align-self-center">
                      <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card Alternatif Terbaik -->
          <div class="row mb-4">
            <div class="col-12">
              <div id="alternatifTerbaik">
                <!-- Data alternatif terbaik akan dimuat di sini -->
              </div>
            </div>
          </div>

          <!-- Pesan jika tidak ada data -->
          <div id="noDataMessage" class="alert alert-warning text-center" style="display: none;">
            <h4><i class="fas fa-exclamation-triangle"></i> Tidak Ada Data Perangkingan</h4>
            <p>Belum ada data perangkingan yang tersedia. Pastikan data kriteria, alternatif, dan penilaian sudah
              lengkap, kemudian lakukan perhitungan terlebih dahulu.</p>
            <a href="perhitungan.php" class="btn btn-primary">
              <i class="fas fa-calculator"></i> Ke Halaman Perhitungan
            </a>
          </div>

          <!-- Container Tabel -->
          <div id="tableContainer">
            <div class="py-6 px-6 text-center">
              <table id="myTablePerangkingan" class="display" style="width:100%">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Kode Alternatif</th>
                    <th>Nama Alternatif</th>
                    <th>Nilai Akhir</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Data will be populated by DataTables -->
                </tbody>
              </table>
            </div>
          </div>

          <!-- Informasi Tambahan -->
          <div class="row mt-4">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Informasi Perangkingan
                  </h5>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <h6><i class="fas fa-medal text-warning"></i> Keterangan Ranking:</h6>
                      <ul class="list-unstyled">
                        <li><span class="badge bg-success">Rank 1</span> - Alternatif Terbaik</li>
                        <li><span class="badge bg-warning">Rank 2</span> - Alternatif Kedua Terbaik</li>
                        <li><span class="badge bg-info">Rank 3</span> - Alternatif Ketiga Terbaik</li>
                        <li><span class="badge bg-secondary">Rank 4+</span> - Alternatif Lainnya</li>
                      </ul>
                    </div>
                    <div class="col-md-6">
                      <h6><i class="fas fa-calculator text-primary"></i> Metode Perhitungan:</h6>
                      <p class="mb-0">
                        Ranking ditentukan berdasarkan metode SMART (Simple Multi Attribute Rating Technique)
                        dengan mengurutkan nilai akhir dari yang tertinggi ke terendah.
                      </p>
                    </div>
                  </div>
                </div>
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
  <!-- jsPDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/3.0.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/5.0.2/jspdf.plugin.autotable.min.js"></script>

  <!-- Custom Element -->
  <script type="module" src="../components/index-component.js" defer></script>

  <!-- Paling terakhir: JS buatan sendiri -->
  <script src="../scripts/perangkingan.js"></script>

  <!-- Sidebar Space -->
  <script src="../components/sidebar-space.js"></script>

</body>

</html>